<?php

namespace Simo\JemlaSitemap\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Jemla En Ligne dynamic XML sitemap.
 *
 * Bagisto core only serves a pre-generated public/storage/sitemap.xml
 * file from its shop route; that file was never generated on this store,
 * so /sitemap.xml returned 404 while robots.txt pointed crawlers at it.
 * This package generates the sitemap dynamically instead (index + pages
 * + chunked product files, hreflang fr/ar/en, cached gzipped).
 *
 * Registration follows the Marketplace/JemlaChat precedent: the PSR-4
 * prefix is registered at runtime in bootstrap/app.php (composer.json is
 * left alone because the live host carries a locally-modified one), and
 * this provider is listed in bootstrap/providers.php AFTER the Webkul
 * Shop provider: Laravel overwrites a route registered for the same
 * method+URI, so booting last makes /sitemap.xml here replace the core
 * route. No core files are touched.
 */
class JemlaSitemapServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../Config/jemla-sitemap.php',
            'jemla-sitemap'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /*
         * No web/shop middleware: crawlers need no session, locale or
         * theme handling, and skipping them keeps generation cheap.
         */
        Route::group([], function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/shop-routes.php');
        });
    }
}
