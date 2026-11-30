<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Webkul\User\Models\Admin;
use Webkul\User\Models\Role;

/**
 * COD System roles and test admins (phase 1, assignment in phase 3).
 *
 * Roles (permission_type "custom", permissions are Bagisto ACL keys):
 * - Confirmation Supervisor (مشرف تأكيد): every COD module except settings,
 *   plus `cod.assignment` to manage the distribution rules (phase 3).
 * - Confirmer (مؤكِّد): COD dashboard, orders and confirmation only,
 *   plus `cod.analytics` — but only their own numbers: the analytics
 *   page filters every figure to the orders assigned to them (phase 7
 *   fix), so the permission grants the page, not the whole team's data.
 * - Delivery Manager (مسؤول توصيل): COD dashboard, orders and delivery only,
 *   plus `sales.orders.view` so they can open the store order page and
 *   test the delivery provider connection (P-A1, round 2) — they still
 *   cannot edit orders or send parcels (`sales.orders.edit` stays
 *   with the super admin / supervisors).
 * - Souk Buyer (مشتري السوق): COD dashboard and the souk board only —
 *   claims tasks, records the price paid in the souk, and records
 *   that the goods entered the warehouse. Cannot verify goods or
 *   record payments.
 * - Warehouse Controller (مراقب المخزن): COD dashboard, orders and
 *   the souk board — verifies received goods (accept / refuse with a
 *   reason), records payments to buyers, and cancels tasks.
 *
 * The `cod` key guards the COD dashboard page (route admin.cod.index);
 * the module keys (cod.orders, cod.confirmation, cod.analytics)
 * guard real pages; the dead keys cod.delivery and cod.settings were
 * removed (M27) — they pointed at routes that never existed.
 * cod.conversations is granted to the supervisor only: confirmers
 * work from their own orders and my-tasks, and the inbox shows every
 * customer's messages, so it is not a confirmer page.
 *
 * Test admins use the same password pattern as the default admin
 * (admin@example.com / admin123). These are local test accounts only.
 *
 * Plan 3 (flat sidebar, 2026-11-30) added one flat ACL key per
 * sidebar item: cod-orders, cod-dispatch, cod-companies, cod-cash,
 * pos, sellers, products, payouts, coupons, customers-loyalty,
 * sections, shops, reports, settings. The menu shows an item only
 * when the role has its flat key; the page itself is guarded by the
 * same key. The old dotted keys (cod.orders, cod.confirmation, ...)
 * stay: the COD controllers still guard on them, so roles keep both
 * keys where a page needs them. New roles: Accountant (cash +
 * payouts only) and Cashier (POS + cash handovers only).
 *
 * The souk board has no sidebar item in the flat 15: it is reached
 * from the dispatch page (a card links to it when pending souk
 * tasks exist) and from the orders page, so the Souk Buyer and
 * Warehouse Controller keep their `cod.souk` permission.
 *
 * Idempotent: safe to run repeatedly, never touches the existing
 * administrator role or the admin@example.com account.
 */
class CodRolesSeeder extends Seeder
{
    /**
     * Test password for the COD test admins (same pattern as admin123).
     */
    public const TEST_PASSWORD = 'admin123';

    /**
     * Seed the COD roles and test admins.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Confirmation Supervisor',
                'description' => 'مشرف تأكيد — supervises order confirmation for the COD System.',
                'permissions' => [
                    'dashboard',
                    'cod',
                    'cod.orders',
                    'cod.confirmation',
                    'cod.assignment',
                    'cod.analytics',
                    'cod.conversations',
                    'cod.souk',
                    'cod-orders',
                    'cod-dispatch',
                    'cod-companies',
                    'cod-cash',
                    'pos',
                    'sellers',
                    'products',
                    'payouts',
                    'coupons',
                    'customers-loyalty',
                    'sections',
                    'shops',
                    'reports',
                    'settings',
                ],
                'admins' => [
                    [
                        'name' => 'Confirmation Supervisor',
                        'email' => 'confirmation-supervisor@example.com',
                    ],
                ],
            ],
            [
                'name' => 'Confirmer',
                'description' => 'مؤكِّد — confirms cash-on-delivery orders.',
                'permissions' => [
                    'dashboard',
                    'cod',
                    'cod.orders',
                    'cod.confirmation',
                    'cod.analytics',
                    'cod-orders',
                ],
                'admins' => [
                    [
                        'name' => 'Confirmer',
                        'email' => 'confirmer@example.com',
                    ],
                ],
            ],
            [
                'name' => 'Delivery Manager',
                'description' => 'مسؤول توصيل — manages delivery of confirmed orders.',
                'permissions' => [
                    'dashboard',
                    'cod',
                    'cod.orders',
                    'sales.orders.view',
                    'cod-orders',
                    'cod-dispatch',
                    'cod-companies',
                ],
                'admins' => [
                    [
                        'name' => 'Delivery Manager',
                        'email' => 'delivery-manager@example.com',
                    ],
                ],
            ],
            [
                'name' => 'Souk Buyer',
                'description' => 'مشتري السوق — buys products in the souk for the COD System.',
                'permissions' => [
                    'dashboard',
                    'cod',
                    'cod.souk',
                ],
                'admins' => [
                    [
                        'name' => 'Souk Buyer',
                        'email' => 'souk-buyer@example.com',
                    ],
                ],
            ],
            [
                'name' => 'Warehouse Controller',
                'description' => 'مراقب المخزن — verifies souk goods and records buyer payments.',
                'permissions' => [
                    'dashboard',
                    'cod',
                    'cod.orders',
                    'cod.souk',
                    'cod-orders',
                ],
                'admins' => [
                    [
                        'name' => 'Warehouse Controller',
                        'email' => 'warehouse-controller@example.com',
                    ],
                ],
            ],
            [
                'name' => 'Accountant',
                'description' => 'محاسب — cash settlement and seller payouts only.',
                'permissions' => [
                    'dashboard',
                    'cod-cash',
                    'payouts',
                    'reports',
                ],
                'admins' => [
                    [
                        'name' => 'Accountant',
                        'email' => 'accountant@example.com',
                    ],
                ],
            ],
            [
                'name' => 'Cashier',
                'description' => 'كاشير — POS sales and cash handovers only.',
                'permissions' => [
                    'dashboard',
                    'pos',
                    'cod-cash',
                ],
                'admins' => [
                    [
                        'name' => 'Cashier',
                        'email' => 'cashier@example.com',
                    ],
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $admins = $roleData['admins'];
            unset($roleData['admins']);

            $role = Role::updateOrCreate(
                ['name' => $roleData['name']],
                [
                    'description' => $roleData['description'],
                    'permission_type' => 'custom',
                    'permissions' => $roleData['permissions'],
                ]
            );

            foreach ($admins as $adminData) {
                Admin::updateOrCreate(
                    ['email' => $adminData['email']],
                    [
                        'name' => $adminData['name'],
                        'password' => Hash::make(self::TEST_PASSWORD),
                        'api_token' => Str::random(80),
                        'status' => 1,
                        'role_id' => $role->id,
                    ]
                );
            }
        }
    }
}
