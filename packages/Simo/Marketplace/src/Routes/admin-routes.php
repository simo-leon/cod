<?php

use Illuminate\Support\Facades\Route;
use Simo\Marketplace\Http\Controllers\Admin\CashSettlementController;
use Simo\Marketplace\Http\Controllers\Admin\CrmController;
use Simo\Marketplace\Http\Controllers\Admin\DeliveryCompaniesController;
use Simo\Marketplace\Http\Controllers\Admin\DispatchController;
use Simo\Marketplace\Http\Controllers\Admin\HomepageSectionsController;
use Simo\Marketplace\Http\Controllers\Admin\LoyaltyController;
use Simo\Marketplace\Http\Controllers\Admin\PayoutController;
use Simo\Marketplace\Http\Controllers\Admin\PosController;
use Simo\Marketplace\Http\Controllers\Admin\SellerController;
use Simo\Marketplace\Http\Controllers\Admin\ShopController;

/*
|--------------------------------------------------------------------------
| Simo Marketplace admin routes (plan 3)
|--------------------------------------------------------------------------
|
| Loaded by MarketplaceServiceProvider under the admin middleware +
| admin URL prefix (same as the COD routes in routes/web.php).
| Every page controller aborts with 403 on its own ACL key.
|
| Route names use the admin.simo.* prefix so they never collide
| with Bagisto core routes.
|
*/

/** CRM entry point: confirmers land on their task list, the rest on the orders list. */
Route::get('simo/crm', [CrmController::class, 'index'])->name('admin.simo.crm.index');

/** Delivery & dispatch: confirmed orders ready to ship + parcels in transit. */
Route::get('simo/dispatch', [DispatchController::class, 'index'])->name('admin.simo.dispatch.index');

/** Delivery companies & drivers: configured providers, parcels per provider. */
Route::get('simo/companies', [DeliveryCompaniesController::class, 'index'])->name('admin.simo.companies.index');

/** Cash settlement: cash collected, souk payments, handover requests. */
Route::get('simo/cash', [CashSettlementController::class, 'index'])->name('admin.simo.cash.index');
Route::post('simo/cash/handovers', [CashSettlementController::class, 'storeHandover'])->name('admin.simo.cash.handovers.store');
Route::post('simo/cash/handovers/{handover}/accept', [CashSettlementController::class, 'acceptHandover'])->name('admin.simo.cash.handovers.accept');
Route::post('simo/cash/handovers/{handover}/reject', [CashSettlementController::class, 'rejectHandover'])->name('admin.simo.cash.handovers.reject');

/** POS: registers, record a cash sale, receipt. */
Route::get('simo/pos', [PosController::class, 'index'])->name('admin.simo.pos.index');
Route::post('simo/pos/registers', [PosController::class, 'storeRegister'])->name('admin.simo.pos.registers.store');
Route::post('simo/pos/registers/{register}/close', [PosController::class, 'closeRegister'])->name('admin.simo.pos.registers.close');
Route::post('simo/pos/sales', [PosController::class, 'storeSale'])->name('admin.simo.pos.sales.store');

/** Sellers: list, create, approve/reject, trusted badge. */
Route::get('simo/sellers', [SellerController::class, 'index'])->name('admin.simo.sellers.index');
Route::get('simo/sellers/create', [SellerController::class, 'create'])->name('admin.simo.sellers.create');
Route::post('simo/sellers', [SellerController::class, 'store'])->name('admin.simo.sellers.store');
Route::get('simo/sellers/{seller}/edit', [SellerController::class, 'edit'])->name('admin.simo.sellers.edit');
Route::put('simo/sellers/{seller}', [SellerController::class, 'update'])->name('admin.simo.sellers.update');
Route::post('simo/sellers/{seller}/approve', [SellerController::class, 'approve'])->name('admin.simo.sellers.approve');
Route::post('simo/sellers/{seller}/reject', [SellerController::class, 'reject'])->name('admin.simo.sellers.reject');

/** Payouts: request, approve, mark paid (cash at settlement), CSV export. */
Route::get('simo/payouts', [PayoutController::class, 'index'])->name('admin.simo.payouts.index');
Route::post('simo/payouts', [PayoutController::class, 'store'])->name('admin.simo.payouts.store');
Route::post('simo/payouts/{payout}/approve', [PayoutController::class, 'approve'])->name('admin.simo.payouts.approve');
Route::post('simo/payouts/{payout}/pay', [PayoutController::class, 'pay'])->name('admin.simo.payouts.pay');
Route::post('simo/payouts/{payout}/reject', [PayoutController::class, 'reject'])->name('admin.simo.payouts.reject');
Route::get('simo/payouts/export', [PayoutController::class, 'export'])->name('admin.simo.payouts.export');

/** Customers & loyalty: customers with their points, ledger, manual adjust. */
Route::get('simo/loyalty', [LoyaltyController::class, 'index'])->name('admin.simo.loyalty.index');
Route::post('simo/loyalty/adjust', [LoyaltyController::class, 'adjust'])->name('admin.simo.loyalty.adjust');

/** Homepage sections: theme customizations that build the homepage. */
Route::get('simo/sections', [HomepageSectionsController::class, 'index'])->name('admin.simo.sections.index');

/** Shops directory: sellers' shops. */
Route::get('simo/shops', [ShopController::class, 'index'])->name('admin.simo.shops.index');
