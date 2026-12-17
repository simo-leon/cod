<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Cache TTL (seconds)
    |--------------------------------------------------------------------------
    |
    | The generated feed is cached gzipped so a Merchant Center fetch
    | never regenerates it. 6 hours keeps prices/stock reasonably fresh
    | while the file-cache footprint stays tiny (host inode quota).
    |
    */

    'cache_ttl' => 21600,

    /*
    |--------------------------------------------------------------------------
    | Safety cap
    |--------------------------------------------------------------------------
    |
    | Hard upper bound on feed items. The catalogue is a few thousand
    | products; this only guards against runaway growth making the
    | feed fetch time out.
    |
    */

    'max_items' => 20000,

    /*
    |--------------------------------------------------------------------------
    | Currency
    |--------------------------------------------------------------------------
    |
    | Store prices are in Moroccan dirhams. Google requires the
    | ISO 4217 code after the amount, e.g. "399.00 MAD".
    |
    */

    'currency' => 'MAD',
];
