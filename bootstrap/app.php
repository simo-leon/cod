<?php

use App\Http\Middleware\EncryptCookies;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Cookie\Middleware\EncryptCookies as BaseEncryptCookies;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;
use Webkul\Core\Http\Middleware\SecureHeaders;
use Webkul\Installer\Http\Middleware\CanInstall;

/*
 * Plan 3 — Simo Marketplace package autoload.
 *
 * The package is deliberately NOT registered in composer.json: the live
 * host carries a locally-modified composer.json, so any upstream change
 * to that file blocks `git pull` there. Instead the PSR-4 prefix is
 * registered here at runtime, before the application (and its service
 * providers) boot, so MarketplaceServiceProvider resolves without ever
 * needing `composer dump-autoload` on the host.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Simo\\Marketplace\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__.'/../packages/Simo/Marketplace/src/'.$relative.'.php';

    if (is_file($file)) {
        require $file;
    }
});

/*
 * JemlaChat package autoload — same reason as Marketplace above:
 * the live host carries a locally-modified composer.json, so the
 * package is not registered there. Runtime registration keeps
 * `git pull` on the host unblocked.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Simo\\JemlaChat\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__.'/../packages/Simo/JemlaChat/src/'.$relative.'.php';

    if (is_file($file)) {
        require $file;
    }
});

/*
 * JemlaSitemap package autoload — same reason as Marketplace above:
 * the live host carries a locally-modified composer.json, so the
 * package is not registered there. Runtime registration keeps
 * `git pull` on the host unblocked.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Simo\\JemlaSitemap\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__.'/../packages/Simo/JemlaSitemap/src/'.$relative.'.php';

    if (is_file($file)) {
        require $file;
    }
});

/*
 * JemlaMerchantFeed package autoload — same reason as Marketplace
 * above: the live host carries a locally-modified composer.json, so
 * the package is not registered there. Runtime registration keeps
 * `git pull` on the host unblocked.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Simo\\JemlaMerchantFeed\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__.'/../packages/Simo/JemlaMerchantFeed/src/'.$relative.'.php';

    if (is_file($file)) {
        require $file;
    }
});

/*
 * JemlaSeo package autoload — same reason as Marketplace above.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Simo\\JemlaSeo\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__.'/../packages/Simo/JemlaSeo/src/'.$relative.'.php';

    if (is_file($file)) {
        require $file;
    }
});

/*
 * JemlaNeon package autoload — same reason as Marketplace above.
 */
spl_autoload_register(function (string $class): void {
    $prefix = 'Simo\\JemlaNeon\\';

    if (! str_starts_with($class, $prefix)) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = __DIR__.'/../packages/Simo/JemlaNeon/src/'.$relative.'.php';

    if (is_file($file)) {
        require $file;
    }
});

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        /**
         * Remove the default Laravel middleware that prevents requests during maintenance mode. There are three
         * middlewares in the shop that need to be loaded before this middleware. Therefore, we need to remove this
         * middleware from the list and add the overridden middleware at the end of the list.
         *
         * As of now, this has been added in the Admin and Shop providers. I will look for a better approach in Laravel 11 for this.
         */
        $middleware->remove(PreventRequestsDuringMaintenance::class);

        /**
         * Remove the default Laravel middleware that converts empty strings to null. First, handle all nullable cases,
         * then remove this line.
         */
        $middleware->remove(ConvertEmptyStringsToNull::class);

        $middleware->append(SecureHeaders::class);
        $middleware->append(CanInstall::class);

        /**
         * Add the overridden middleware at the end of the list.
         */
        $middleware->replaceInGroup('web', BaseEncryptCookies::class, EncryptCookies::class);

        $middleware->validateCsrfTokens(except: [
            'stripe/*',
        ]);

        $middleware->trustProxies(at: '*');
    })
    ->withSchedule(function (Schedule $schedule) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
