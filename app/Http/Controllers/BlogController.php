<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Support\Article;
use App\Support\Draft;
use App\Support\Like;
use App\Support\Schema;
use App\Support\Seo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class BlogController extends Controller
{
    private const PER_PAGE = 9;

    public function index(Request $request): View
    {
        $q = str((string) $request->query('q'))->squish()->limit(100, '')->toString();

        $found = Post::published()->when($q !== '', fn (Builder $query) => $query->where(function (Builder $any) use ($q) {
            foreach (['title', 'short_title', 'standfirst', 'excerpt'] as $column) {
                $any->orWhere($column, 'like', Like::contains($q));
            }
        }));

        // Search result pages are thin, near-infinite duplicates.
        return $this->list($found, Seo::page('blog.index', ['noindex' => $q !== '']), q: $q);
    }

    public function category(Category $category): View
    {
        $url = route('blog.category', $category);

        return $this->list($category->posts()->published()->getQuery(), [
            'key' => $category->seoKey(),
            'title' => $category->name.', Journal',
            'description' => $category->description ?: "Plain guides about {$category->name}: what these systems do, what to look for and where to begin. From the Voidlayer team.",
            'image' => asset(config('seo.pages')['blog.index']['image']),
            'canonical' => $url,
            // An empty topic is a thin page: reachable, but out of the index until it has a post.
            'noindex' => ! $category->isLive(),
            'breadcrumbs' => [['Home', route('home')], ['Journal', route('blog.index')], [$category->name, $url]],
        ], $category);
    }

    public function show(Request $request, Post $post): View
    {
        abort_unless(Draft::visible($post->isLive()), 404);

        // Count a view at most once per session per post.
        $seen = $request->session()->get('viewed_posts', []);
        if ($post->isLive() && ! in_array($post->id, $seen, true)) {
            Post::withoutTimestamps(fn () => $post->increment('views'));
            $request->session()->put('viewed_posts', [...$seen, $post->id]);
        }

        $post->load(['category', 'author']);
        $url = route('blog.show', $post);
        $image = url($post->coverUrl());

        return view('pages.blog.show', [
            'post' => $post,
            'article' => Article::read($post->content),
            // Same topic first, then the newest.
            'related' => Post::published()->whereKeyNot($post->id)
                ->orderByRaw('category_id = ? desc', [$post->category_id ?? 0])
                ->latest('published_at')->take(3)->get(),
            'seo' => [
                'key' => $post->seoKey(),
                'title' => $post->metaTitle(),
                'description' => $post->metaDescription(),
                'image' => $image,
                'type' => 'article',
                'published_time' => $post->published_at?->toIso8601String(),
                'modified_time' => $post->updated_at?->toIso8601String(),
                'breadcrumbs' => array_values(array_filter([
                    ['Home', route('home')],
                    ['Journal', route('blog.index')],
                    $post->category ? [$post->category->name, route('blog.category', $post->category)] : null,
                    [$post->heading(), $url],
                ])),
                'jsonld' => Schema::clean([
                    '@type' => 'BlogPosting',
                    'headline' => $post->title,
                    'description' => $post->metaDescription(),
                    'image' => $image,
                    'datePublished' => $post->published_at?->toIso8601String(),
                    'dateModified' => $post->updated_at?->toIso8601String(),
                    'articleSection' => $post->category?->name,
                    'wordCount' => str_word_count(strip_tags((string) $post->content)),
                    'inLanguage' => 'en-IN',
                    'author' => $post->author ? ['@type' => 'Person', 'name' => $post->author->name, 'url' => route('about')] : ['@id' => Schema::businessId()],
                    'publisher' => ['@id' => Schema::businessId()],
                    'mainEntityOfPage' => $url,
                ]),
            ],
        ]);
    }

    /** New posts for feed readers. */
    public function feed(): Response
    {
        return response()
            ->view('feed', ['posts' => Post::published()->with('category')->latest('published_at')->take(20)->get()])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    private function list(Builder $found, array $seo, ?Category $topic = null, string $q = ''): View
    {
        $posts = $found->latest('published_at')->paginate(self::PER_PAGE)->withQueryString();

        // "?page=99" past the end is a 404, not an empty page that gets indexed.
        abort_if($posts->currentPage() > max(1, $posts->lastPage()), 404);

        // Page 2 and later are pages of their own: pointing them at page 1 would
        // drop every post that is only listed there.
        if ($posts->currentPage() > 1) {
            $seo['canonical'] .= '?page='.$posts->currentPage();
            $seo['title'] .= ', page '.$posts->currentPage();
        }

        return view('pages.blog.index', [
            'posts' => $posts,
            'topics' => Category::whereHas('posts', fn ($query) => $query->published())->orderBy('id')->get(),
            'topic' => $topic,
            'q' => $q,
            'seo' => $seo,
        ]);
    }
}
