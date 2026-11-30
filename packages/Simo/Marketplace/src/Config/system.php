<?php

/*
|--------------------------------------------------------------------------
| Plan 3 — settings cards (one card per module)
|--------------------------------------------------------------------------
|
| Merged into the `core` config (same mechanism as the Admin
| package). Values are read with core()->getConfigData() and edited
| from Settings → Configuration → General.
|
| Defaults that Simo DECIDED: seller payouts are CASH at settlement
| (decision 4 of plan 3). Defaults that are still UNCONFIRMED
| assumptions from the plan document (10% commission, 1 point per
| 10 DH, 100 points = 10 DH): they are only the initial values of
| admin-editable fields, never hard-coded business rules — Simo
| can change them here with no code.
|
*/

return [
    [
        'key' => 'general.marketplace',
        'name' => 'simo-marketplace::app.configuration.marketplace.title',
        'info' => 'simo-marketplace::app.configuration.marketplace.info',
        'icon' => 'settings/store.svg',
        'sort' => 10,
    ], [
        'key' => 'general.marketplace.settings',
        'name' => 'simo-marketplace::app.configuration.marketplace.settings.title',
        'info' => 'simo-marketplace::app.configuration.marketplace.settings.title-info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'default_commission',
                'title' => 'simo-marketplace::app.configuration.marketplace.settings.default-commission',
                'info' => 'simo-marketplace::app.configuration.marketplace.settings.default-commission-info',
                'type' => 'number',
                'default' => 10,
                'channel_based' => true,
            ], [
                'name' => 'seller_registration',
                'title' => 'simo-marketplace::app.configuration.marketplace.settings.seller-registration',
                'info' => 'simo-marketplace::app.configuration.marketplace.settings.seller-registration-info',
                'type' => 'boolean',
                'default' => false,
                'channel_based' => true,
            ], [
                'name' => 'product_approval',
                'title' => 'simo-marketplace::app.configuration.marketplace.settings.product-approval',
                'info' => 'simo-marketplace::app.configuration.marketplace.settings.product-approval-info',
                'type' => 'boolean',
                'default' => true,
                'channel_based' => true,
            ],
        ],
    ], [

        /**
         * Seller payouts — Simo's decision 4: CASH at settlement.
         */
        'key' => 'general.marketplace.payouts',
        'name' => 'simo-marketplace::app.configuration.payouts.title',
        'info' => 'simo-marketplace::app.configuration.payouts.info',
        'icon' => 'settings/payment-method.svg',
        'sort' => 2,
        'fields' => [
            [
                'name' => 'payout_method',
                'title' => 'simo-marketplace::app.configuration.payouts.method',
                'info' => 'simo-marketplace::app.configuration.payouts.method-info',
                'type' => 'select',
                'default' => 'cash',
                'options' => [
                    [
                        'title' => 'simo-marketplace::app.configuration.payouts.method-cash',
                        'value' => 'cash',
                    ], [
                        'title' => 'simo-marketplace::app.configuration.payouts.method-bank-transfer',
                        'value' => 'bank_transfer',
                    ],
                ],
                'channel_based' => true,
            ], [
                'name' => 'payout_timing',
                'title' => 'simo-marketplace::app.configuration.payouts.timing',
                'info' => 'simo-marketplace::app.configuration.payouts.timing-info',
                'type' => 'select',
                'default' => 'at_settlement',
                'options' => [
                    [
                        'title' => 'simo-marketplace::app.configuration.payouts.timing-at-settlement',
                        'value' => 'at_settlement',
                    ], [
                        'title' => 'simo-marketplace::app.configuration.payouts.timing-weekly',
                        'value' => 'weekly',
                    ], [
                        'title' => 'simo-marketplace::app.configuration.payouts.timing-monthly',
                        'value' => 'monthly',
                    ],
                ],
                'channel_based' => true,
            ],
        ],
    ], [

        /**
         * Loyalty points — earn/redeem rates are UNCONFIRMED plan
         * assumptions (1 point per 10 DH, 100 points = 10 DH), kept
         * only as editable defaults here.
         */
        'key' => 'general.marketplace.loyalty',
        'name' => 'simo-marketplace::app.configuration.loyalty.title',
        'info' => 'simo-marketplace::app.configuration.loyalty.info',
        'icon' => 'settings/product.svg',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'earn_rate_dh',
                'title' => 'simo-marketplace::app.configuration.loyalty.earn-rate-dh',
                'info' => 'simo-marketplace::app.configuration.loyalty.earn-rate-dh-info',
                'type' => 'number',
                'default' => 10,
                'channel_based' => true,
            ], [
                'name' => 'redeem_points',
                'title' => 'simo-marketplace::app.configuration.loyalty.redeem-points',
                'info' => 'simo-marketplace::app.configuration.loyalty.redeem-points-info',
                'type' => 'number',
                'default' => 100,
                'channel_based' => true,
            ], [
                'name' => 'redeem_value_dh',
                'title' => 'simo-marketplace::app.configuration.loyalty.redeem-value-dh',
                'info' => 'simo-marketplace::app.configuration.loyalty.redeem-value-dh-info',
                'type' => 'number',
                'default' => 10,
                'channel_based' => true,
            ],
        ],
    ], [

        /**
         * POS — cashier discount limit (percent of the sale).
         * Default 0: no discount unless the admin allows one.
         */
        'key' => 'general.marketplace.pos',
        'name' => 'simo-marketplace::app.configuration.pos.title',
        'info' => 'simo-marketplace::app.configuration.pos.info',
        'icon' => 'settings/invoice.svg',
        'sort' => 4,
        'fields' => [
            [
                'name' => 'cashier_discount_limit',
                'title' => 'simo-marketplace::app.configuration.pos.cashier-discount-limit',
                'info' => 'simo-marketplace::app.configuration.pos.cashier-discount-limit-info',
                'type' => 'number',
                'default' => 0,
                'channel_based' => true,
            ],
        ],
    ], [

        /**
         * Cash settlement — whether a cash handover needs approval
         * before it counts as settled.
         */
        'key' => 'general.cod_system.cash',
        'name' => 'simo-marketplace::app.configuration.cash.title',
        'info' => 'simo-marketplace::app.configuration.cash.info',
        'icon' => 'settings/order.svg',
        'sort' => 5,
        'fields' => [
            [
                'name' => 'handover_approval',
                'title' => 'simo-marketplace::app.configuration.cash.handover-approval',
                'info' => 'simo-marketplace::app.configuration.cash.handover-approval-info',
                'type' => 'boolean',
                'default' => true,
                'channel_based' => true,
            ],
        ],
    ],
];
