<?php

namespace Simo\JemlaSeo\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Simo\JemlaSeo\Console\ApplyJemlaSeo;
use Webkul\Theme\ViewRenderEventManager;

/**
 * Jemla En Ligne SEO for "jemla / جملة" keywords (ar/fr/en).
 *
 * Injects Organization + WebSite JSON-LD into every shop page head,
 * FAQPage schema on the brand/wholesale CMS pages, and a subtle
 * internal-links row above the footer. Meta titles/descriptions and
 * the CMS pages themselves are written by the idempotent
 * `jemla-seo:apply` command (admin-editable afterwards).
 *
 * Registration follows the JemlaChat precedent: runtime PSR-4 in
 * bootstrap/app.php (live composer.json is locally modified) and the
 * provider listed in bootstrap/providers.php. No core files touched.
 */
class JemlaSeoServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'jemla-seo');

        if ($this->app->runningInConsole()) {
            $this->commands([ApplyJemlaSeo::class]);
        }

        Event::listen('bagisto.shop.layout.head.after', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('jemla-seo::schema');
        });

        Event::listen('bagisto.shop.layout.footer.before', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('jemla-seo::footer-links');
        });
    }
}
