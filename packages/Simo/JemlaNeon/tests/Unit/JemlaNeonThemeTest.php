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
