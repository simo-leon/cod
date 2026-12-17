<?php

use Illuminate\Support\Facades\Route;
use Simo\JemlaMerchantFeed\Http\Controllers\MerchantFeedController;

/*
 * Google Merchant Center product feed for free listings.
 * Submit this URL in Merchant Center as a scheduled fetch.
 */
Route::get('google-merchant-feed.xml', [MerchantFeedController::class, 'feed'])
    ->name('jemla.merchant-feed');
