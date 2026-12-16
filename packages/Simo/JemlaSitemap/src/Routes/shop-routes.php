<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaSitemap\Http\Controllers\SitemapController;

/*
 * Dynamic sitemap endpoints for search engine crawlers.
 * Registered by JemlaSitemapServiceProvider after the Webkul Shop
 * provider, so /sitemap.xml here overwrites the core route that serves
 * a (missing) generated file and 404s.
 */
Route::get('sitemap.xml', [SitemapController::class, 'index'])
    ->name('jemla.sitemap.index');

Route::get('sitemap-pages.xml', [SitemapController::class, 'pages'])
    ->name('jemla.sitemap.pages');

Route::get('sitemap-products-{page}.xml', [SitemapController::class, 'products'])
    ->whereNumber('page')
    ->name('jemla.sitemap.products');
