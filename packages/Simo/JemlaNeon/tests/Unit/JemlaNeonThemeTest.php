<?php

it('uses the strict black + volt palette with no gradients', function () {
    $css = file_get_contents(__DIR__.'/../../src/Resources/views/css.blade.php');

    foreach (['#0a0a0a', '#141414', '#1c1c1c', '#2a2a2a', '#ccff00', '#00e5ff', '#ffffff', '#a3a3a3'] as $color) {
        expect($css)->toContain($color);
    }

    expect(strtolower($css))->not->toContain('gradient');
});

it('keeps form inputs and text readable on black', function () {
    $css = file_get_contents(__DIR__.'/../../src/Resources/views/css.blade.php');

    expect($css)
        ->toContain('input,select,textarea')
        ->toContain('.primary-button')
        ->toContain('v-product-card');
});

it('builds the hologram from real hero products only', function () {
    $js = file_get_contents(__DIR__.'/../../src/Resources/views/js.blade.php');

    expect($js)
        ->toContain('.jemla-hero-grid')
        ->toContain('.jemla-hero-card')
        ->toContain('jn-cyl')
        ->not->toContain('299')
        ->not->toContain('499');
});

it('covers all page types and the Squidlux-style split hero', function () {
    $css = file_get_contents(__DIR__.'/../../src/Resources/views/css.blade.php');
    $js = file_get_contents(__DIR__.'/../../src/Resources/views/js.blade.php');

    expect($css)
        ->toContain('ALL PAGES v3')
        ->toContain('--jn-container:1400px')
        ->toContain('.jn-hero-split')
        ->toContain('#jemla-chat-panel')
        ->toContain('aside>div')
        ->toContain('[role="tab"]');

    expect($js)
        ->toContain('jn-hero-split')
        ->toContain('jn-cta-primary')
        ->toContain('wa.me/');
});

it('fixes screenshot issues: volt whatsapp, dark grid cards, counter-rotating rings', function () {
    $css = file_get_contents(__DIR__.'/../../src/Resources/views/css.blade.php');

    expect($css)
        ->toContain('v4 screenshot fixes')
        ->toContain('v5 full-site tour')
        ->toContain('jn-ring-counter')
        ->toContain('.wa-products-grid-container>div')
        ->toContain('a[href*="api.whatsapp.com"]')
        ->toContain('padding-inline-start:46px');
});

it('hides promo thresholds in ar/fr/en wording', function () {
    foreach (['ar', 'fr', 'en'] as $locale) {
        $lang = require __DIR__."/../../../../Webkul/Shop/src/Resources/lang/{$locale}/promotions.php";

        foreach (['free_delivery_remaining', 'gift_remaining', 'next_tier', 'coupon_next', 'coupon_remaining'] as $key) {
            expect($lang[$key])->not->toContain(':amount');
        }
    }
});

it('never leaves sections invisible and darkens rgb-serialised light blocks', function () {
    $css = file_get_contents(__DIR__.'/../../src/Resources/views/css.blade.php');
    $js = file_get_contents(__DIR__.'/../../src/Resources/views/js.blade.php');

    expect($css)
        ->toContain('v7 invisible sections')
        ->toContain('.jn-reveal:not(.jn-in){opacity:1!important')
        ->toContain('rgb(248, 250, 252)')
        ->not->toContain('.jn-reveal{opacity:0');

    expect($js)
        ->toContain('threshold:0')
        ->toContain('setTimeout(revealAll, 1500)')
        ->toContain("img.loading = 'lazy'");
});

it('softens neon like Squidlux soft version', function () {
    $css = file_get_contents(__DIR__.'/../../src/Resources/views/css.blade.php');

    expect($css)
        ->toContain('v8 soft neon')
        ->toContain('.jn-cta-primary{box-shadow:0 0 12px rgba(204,255,0,.22)}')
        ->toContain('.jemla-hero-ticker{background:var(--jn-panel)!important')
        ->toContain('animation-duration:45s!important')
        ->toContain('.jn-ring{border-width:1px!important');
});
