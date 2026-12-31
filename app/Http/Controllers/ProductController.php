<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Copy;
use App\Support\Draft;
use App\Support\Schema;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    /** With one product on sale there is nothing to choose from, so visitors go straight to it. */
    public function index(): View|RedirectResponse
    {
        $products = Product::published()->with('images')->ordered()->get();

        if ($products->count() === 1) {
            return redirect()->route('products.show', $products[0], 302);
        }

        return view('pages.products.index', [
            'products' => $products,
            'seo' => Seo::page('products.index', ['noindex' => $products->isEmpty()]),
        ]);
    }

    /**
     * A product with its own designed page (pages/products/custom/{slug}) gets
     * that; every other product uses the general one.
     */
    public function show(Product $product, Copy $copy): View
    {
        abort_unless(Draft::visible($product->is_published), 404);

        $product->load('images');
        $picture = config("seo.covers.{$product->slug}");
        $image = $picture ? asset($picture) : ($product->coverUrl() ? url($product->coverUrl()) : null);
        $several = Product::published()->count() > 1;

        return view()->first(["pages.products.custom.{$product->slug}", 'pages.products.show'], [
            'product' => $product,
            'more' => Product::published()->with('images')->whereKeyNot($product->id)->ordered()->take(3)->get(),
            'seo' => [
                'key' => $product->seoKey(),
                'title' => $product->metaTitle(),
                'description' => $product->metaDescription(),
                'image' => $image,
                'breadcrumbs' => array_values(array_filter([
                    ['Home', route('home')],
                    $several ? ['Products', route('products.index')] : null,
                    [$product->name, route('products.show', $product)],
                ])),
                'jsonld' => array_values(array_filter([
                    Schema::clean([
                        '@type' => 'SoftwareApplication',
                        'name' => $product->name,
                        'description' => $product->metaDescription(),
                        'applicationCategory' => 'BusinessApplication',
                        'operatingSystem' => 'Web, Android',
                        'image' => $image,
                        'url' => $product->product_url ?: route('products.show', $product),
                        'featureList' => $product->featureList(),
                        'publisher' => ['@id' => Schema::businessId()],
                    ]),
                    $product->slug === 'solaros' ? Schema::faq($copy->pairs('solaros_faq')) : null,
                ])),
            ],
        ]);
    }
}
