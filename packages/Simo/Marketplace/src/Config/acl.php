<?php

/*
|--------------------------------------------------------------------------
| Plan 3 — ACL keys for the flat sidebar (one key per item)
|--------------------------------------------------------------------------
|
| One key per sidebar item (least privilege). The menu builder
| hides an item when the admin's role lacks its key, and each new
| page controller aborts with 403 on the same key. The old dotted
| COD keys (cod.orders, cod.confirmation, ...) are NOT removed:
| the COD controllers still guard on them, so roles keep both keys
| where a page needs them — see CodRolesSeeder.
|
| Keys for the reused pages (products, coupons, reports, settings)
| are new as well: the core pages themselves do not check a
| permission, so the menu key is their only gate — exactly how
| Bagisto core already works for its own pages.
|
*/

return [
    [
        'key' => 'cod-orders',
        'name' => 'simo-marketplace::app.acl.cod-orders',
        'route' => 'admin.simo.crm.index',
        'sort' => 2,
    ], [
        'key' => 'cod-dispatch',
        'name' => 'simo-marketplace::app.acl.cod-dispatch',
        'route' => 'admin.simo.dispatch.index',
        'sort' => 3,
    ], [
        'key' => 'cod-companies',
        'name' => 'simo-marketplace::app.acl.cod-companies',
        'route' => 'admin.simo.companies.index',
        'sort' => 4,
    ], [
        'key' => 'cod-cash',
        'name' => 'simo-marketplace::app.acl.cod-cash',
        'route' => 'admin.simo.cash.index',
        'sort' => 5,
    ], [
        'key' => 'pos',
        'name' => 'simo-marketplace::app.acl.pos',
        'route' => 'admin.simo.pos.index',
        'sort' => 6,
    ], [
        'key' => 'sellers',
        'name' => 'simo-marketplace::app.acl.sellers',
        'route' => 'admin.simo.sellers.index',
        'sort' => 7,
    ], [
        'key' => 'products',
        'name' => 'simo-marketplace::app.acl.products',
        'route' => 'admin.catalog.products.index',
        'sort' => 8,
    ], [
        'key' => 'payouts',
        'name' => 'simo-marketplace::app.acl.payouts',
        'route' => 'admin.simo.payouts.index',
        'sort' => 9,
    ], [
        'key' => 'coupons',
        'name' => 'simo-marketplace::app.acl.coupons',
        'route' => 'admin.marketing.promotions.cart_rules.index',
        'sort' => 10,
    ], [
        'key' => 'customers-loyalty',
        'name' => 'simo-marketplace::app.acl.customers-loyalty',
        'route' => 'admin.simo.loyalty.index',
        'sort' => 11,
    ], [
        'key' => 'sections',
        'name' => 'simo-marketplace::app.acl.sections',
        'route' => 'admin.simo.sections.index',
        'sort' => 12,
    ], [
        'key' => 'shops',
        'name' => 'simo-marketplace::app.acl.shops',
        'route' => 'admin.simo.shops.index',
        'sort' => 13,
    ], [
        'key' => 'reports',
        'name' => 'simo-marketplace::app.acl.reports',
        'route' => 'admin.reporting.sales.index',
        'sort' => 14,
    ], [
        'key' => 'settings',
        'name' => 'simo-marketplace::app.acl.settings',
        'route' => 'admin.configuration.index',
        'sort' => 15,
    ],
];
