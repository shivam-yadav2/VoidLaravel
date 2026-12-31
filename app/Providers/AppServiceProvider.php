<?php

namespace App\Providers;

use App\Models\Page;
use App\Support\Copy;
use App\Support\Menu;
use App\Support\SiteConfig;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(SiteConfig::class);
        $this->app->singleton(Copy::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Only in production, so local http:// development is unaffected —
        // forcing https:// there would break every generated link.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // `$date->displayTz()` — a copy converted from the UTC storage
        // timezone into the business's local one (config app.display_timezone).
        Carbon::macro('displayTz', function () {
            return $this->copy()->setTimezone(config('app.display_timezone'));
        });

        // Admin-managed contact details, socials and copy, available to every
        // view as `$site` so partials never have to be passed them explicitly.
        View::share('site', $this->app->make(SiteConfig::class));

        // The pages' own words, edited at /admin/text.
        View::share('copy', $this->app->make(Copy::class));

        // Footer policy links. Cached and busted by the Page model on write, so
        // rendering the footer costs no query.
        View::composer('partials.footer', fn ($view) => $view->with('footerPages', Page::footerLinks()));

        View::composer(['partials.header', 'partials.footer', 'errors.public'], fn ($view) => $view->with('menu', Menu::links()));
    }
}
