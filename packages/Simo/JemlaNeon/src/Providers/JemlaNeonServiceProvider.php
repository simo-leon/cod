<?php

namespace Simo\JemlaNeon\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Webkul\Theme\ViewRenderEventManager;

/**
 * Jemla En Ligne black + neon theme (Simo, 2026-12-18).
 *
 * Same visual direction as next.casajemla.com / Squidlux: flat black
 * (#0a0a0a), panels #141414/#1c1c1c, borders #2a2a2a, volt #ccff00
 * for buy buttons/prices/key headings/glow, cyan #00e5ff small
 * accents only, white/grey text, NO gradients. Injected as override
 * CSS in <head> (after the theme + admin custom CSS) plus a small
 * vanilla-JS hologram hero / scroll-reveal at the end of the body.
 * No core files touched; removing this provider restores the old look.
 *
 * Registration follows the JemlaChat precedent: runtime PSR-4 in
 * bootstrap/app.php (live composer.json is locally modified) and the
 * provider listed in bootstrap/providers.php.
 */
class JemlaNeonServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'jemla-neon');

        Event::listen('bagisto.shop.layout.head.after', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('jemla-neon::css');
        });

        Event::listen('bagisto.shop.layout.footer.after', static function (ViewRenderEventManager $viewRenderEventManager) {
            $viewRenderEventManager->addTemplate('jemla-neon::js');
        });
    }
}
