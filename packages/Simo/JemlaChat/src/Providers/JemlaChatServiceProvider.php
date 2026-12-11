<?php

namespace Simo\JemlaChat\Providers;

use App\Http\Middleware\ForceJsonResponse;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Webkul\Theme\ViewRenderEventManager;

/**
 * Jemla customer chatbot (Darija) for the shop.
 *
 * Bagisto core files are NOT touched. The endpoint lives in this
 * package, the widget is injected through the shop layout render
 * event `bagisto.shop.layout.body.after`, and the Gemini key comes
 * only from the GEMINI_API_KEY env var (see Config/jemla-chat.php).
 *
 * Registration follows the Marketplace precedent: the PSR-4 prefix
 * is registered at runtime in bootstrap/app.php (composer.json is
 * left alone because the live host carries a locally-modified one),
 * and this provider is listed in bootstrap/providers.php.
 */
class JemlaChatServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../Config/jemla-chat.php',
            'jemla-chat'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if (! (bool) config('jemla-chat.enabled', true)) {
            return;
        }

        Route::group([
            'middleware' => ['api', ForceJsonResponse::class],
            'prefix' => 'api',
        ], function () {
            $this->loadRoutesFrom(__DIR__.'/../Routes/api-routes.php');
        });

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'jemla-chat');

        /*
         * Inject the floating widget at the end of every shop page,
         * through the layout event — no core blade file is edited.
         * The WhatsApp button sits bottom:24px on the locale's end
         * side (RTL: left); the chat button sits on the opposite
         * side, so the two never overlap, including the mobile
         * checkout lift of the WhatsApp button.
         */
        Event::listen('bagisto.shop.layout.body.after', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('jemla-chat::widget');
        });
    }
}
