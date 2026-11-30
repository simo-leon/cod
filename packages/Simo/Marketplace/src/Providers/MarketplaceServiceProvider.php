<?php

namespace Simo\Marketplace\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Core\Http\Middleware\NoCacheMiddleware;

/**
 * Simo Marketplace package (plan 3 — flat admin sidebar).
 *
 * Registers the flat 15-item admin menu, the new ACL keys, the
 * Marketplace settings cards, the module routes/views/translations
 * and the module migrations. Bagisto core files are NOT touched:
 * the sidebar is replaced at runtime (see boot()), the menu/ACL/
 * settings configs are only merged in, and every new page lives in
 * this package.
 */
class MarketplaceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../Config/acl.php',
            'acl'
        );

        $this->mergeConfigFrom(
            __DIR__.'/../Config/system.php',
            'core'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /*
         * The `web` group is essential here, not just `admin`: `admin`
         * is only an alias for the Bouncer middleware (it checks the
         * admin guard). The session, CSRF and error sharing that the
         * admin layout needs (StartSession, ShareErrorsFromSession —
         * without it every `<x-admin::form>` blows up on the missing
         * $errors variable) come from `web`. The COD routes get `web`
         * for free because they live in routes/web.php; these package
         * routes are loaded from this provider, so `web` must be
         * listed explicitly. Same order as the Admin package itself
         * (['web', PreventRequestsDuringMaintenance]).
         */
        Route::group(['middleware' => ['web', 'admin', NoCacheMiddleware::class], 'prefix' => config('app.admin_url')], function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/admin-routes.php');
        });

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'simo-marketplace');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'simo-marketplace');

        /*
         * NOTE: the package migrations live in database/migrations/ (the
         * app default path, same as every other COD migration in this
         * repo) — NOT in this package. They used to be registered here
         * via loadMigrationsFrom(), but that depends on this provider
         * booting before the migrator runs; on the squidlux deploy a
         * plain `php artisan migrate` silently skipped them. The default
         * path is always scanned by plain migrate, so it cannot be
         * skipped again.
         */

        /*
         * Plan 3, flat sidebar: the whole admin menu becomes the 15
         * top-level items from Config/menu.php — no groups, no
         * "Marketplace" wrapper (that group does not exist in this
         * repo; it only exists on the live host). This runs in a
         * booted() callback so it replaces the menu AFTER every
         * package registered (merged) its own menu config. Core
         * files are untouched; the replacement lives only in memory
         * for the current request, and config:cache does not stop it.
         */
        $this->app->booted(function () {
            config(['menu.admin' => require __DIR__.'/../Config/menu.php']);
        });
    }
}
