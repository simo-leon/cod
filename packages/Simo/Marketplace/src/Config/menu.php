<?php

/*
|--------------------------------------------------------------------------
| Plan 3 — flat admin sidebar (15 items, one click each)
|--------------------------------------------------------------------------
|
| Every item is top-level: keys carry NO dots, so Bagisto's menu
| builder (Arr::undot) cannot nest them under a group. The old
| "Marketplace" group is gone — it does not exist in this repo
| (it only exists on the live host). Each item is filtered by its
| own ACL key (Menu::getItems checks bouncer()->hasPermission on
| the key), so a confirmer sees only the CRM item, an accountant
| only cash + payouts, and so on (least privilege).
|
| Items that reuse an existing page point at its route. Items 3-7,
| 9, 11-13 open the new module pages built in this package
| (admin.simo.*). The reused pages are guarded by their own
| controllers where they have one (e.g. COD orders checks
| `cod.orders`); the new pages check their own key.
|
*/

return [
    [
        'key' => 'dashboard',
        'name' => 'simo-marketplace::app.sidebar.dashboard',
        'route' => 'admin.dashboard.index',
        'sort' => 1,
        'icon' => 'icon-dashboard',
    ], [
        'key' => 'cod-orders',
        'name' => 'simo-marketplace::app.sidebar.cod-orders',
        'route' => 'admin.simo.crm.index',
        'sort' => 2,
        'icon' => 'icon-phone',
    ], [
        'key' => 'cod-dispatch',
        'name' => 'simo-marketplace::app.sidebar.cod-dispatch',
        'route' => 'admin.simo.dispatch.index',
        'sort' => 3,
        'icon' => 'icon-ship',
    ], [
        'key' => 'cod-companies',
        'name' => 'simo-marketplace::app.sidebar.cod-companies',
        'route' => 'admin.simo.companies.index',
        'sort' => 4,
        'icon' => 'icon-location',
    ], [
        'key' => 'cod-cash',
        'name' => 'simo-marketplace::app.sidebar.cod-cash',
        'route' => 'admin.simo.cash.index',
        'sort' => 5,
        'icon' => 'icon-refund',
    ], [
        'key' => 'pos',
        'name' => 'simo-marketplace::app.sidebar.pos',
        'route' => 'admin.simo.pos.index',
        'sort' => 6,
        'icon' => 'icon-printer',
    ], [
        'key' => 'sellers',
        'name' => 'simo-marketplace::app.sidebar.sellers',
        'route' => 'admin.simo.sellers.index',
        'sort' => 7,
        'icon' => 'icon-customer',
    ], [
        'key' => 'products',
        'name' => 'simo-marketplace::app.sidebar.products',
        'route' => 'admin.catalog.products.index',
        'sort' => 8,
        'icon' => 'icon-product',
    ], [
        'key' => 'payouts',
        'name' => 'simo-marketplace::app.sidebar.payouts',
        'route' => 'admin.simo.payouts.index',
        'sort' => 9,
        'icon' => 'icon-sales',
    ], [
        'key' => 'coupons',
        'name' => 'simo-marketplace::app.sidebar.coupons',
        'route' => 'admin.marketing.promotions.cart_rules.index',
        'sort' => 10,
        'icon' => 'icon-promotion',
    ], [
        'key' => 'customers-loyalty',
        'name' => 'simo-marketplace::app.sidebar.customers-loyalty',
        'route' => 'admin.simo.loyalty.index',
        'sort' => 11,
        'icon' => 'icon-customer-2',
    ], [
        'key' => 'sections',
        'name' => 'simo-marketplace::app.sidebar.sections',
        'route' => 'admin.simo.sections.index',
        'sort' => 12,
        'icon' => 'icon-cms',
    ], [
        'key' => 'shops',
        'name' => 'simo-marketplace::app.sidebar.shops',
        'route' => 'admin.simo.shops.index',
        'sort' => 13,
        'icon' => 'icon-store',
    ], [
        'key' => 'reports',
        'name' => 'simo-marketplace::app.sidebar.reports',
        'route' => 'admin.reporting.sales.index',
        'sort' => 14,
        'icon' => 'icon-report',
    ], [
        'key' => 'settings',
        'name' => 'simo-marketplace::app.sidebar.settings',
        'route' => 'admin.configuration.index',
        'sort' => 15,
        'icon' => 'icon-configuration',
    ],
];
