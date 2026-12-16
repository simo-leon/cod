<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Products per sitemap file
    |--------------------------------------------------------------------------
    |
    | Each product is emitted once per channel locale (fr/ar/en) with
    | hreflang alternates, so one file holds per_file * locales <url>
    | entries. 2,000 products => 6,000 entries, far below the 50,000 URL
    | / 50 MB sitemap limits.
    |
    */

    'per_file' => 2000,

    /*
    |--------------------------------------------------------------------------
    | Cache TTL (seconds)
    |--------------------------------------------------------------------------
    |
    | Generated XML is cached gzipped (a few hundred KB per file) so a
    | crawler hit never regenerates it and the file-cache footprint stays
    | tiny — the host disk quota was exhausted by cache regrowth on
    | 2026-12-16, so this must stay small and TTL-bound.
    |
    */

    'cache_ttl' => 86400,
];
