<?php

namespace Simo\JemlaMerchantFeed\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

/**
 * Jemla En Ligne Google Merchant Center product feed.
 *
 * Registration follows the Marketplace/JemlaChat/JemlaSitemap
 * precedent: the PSR-4 prefix is registered at runtime in
 * bootstrap/app.php (composer.json is left alone because the live
 * host carries a locally-modified one), and this provider is listed
 * in bootstrap/providers.php. No core files are touched.
 */
class JemlaMerchantFeedServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../Config/jemla-merchant-feed.php',
            'jemla-merchant-feed'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /*
         * No web/shop middleware: Google's fetcher needs no session,
         * locale or theme handling, and skipping them keeps the feed
         * cheap to serve.
         */
        Route::group([], function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/shop-routes.php');
        });
    }
}
