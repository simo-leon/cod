<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;
use Simo\Marketplace\Models\Seller;

/**
 * Shops directory (plan 3, item 13): approved sellers' shops.
 *
 * No public storefront in this build — each row links to the
 * seller edit page instead (documented follow-up).
 */
class ShopController extends Controller
{
    public function index(): View
    {
        abort_unless(bouncer()->hasPermission('shops'), 403);

        $shops = Seller::where('status', Seller::STATUS_APPROVED)
            ->latest()
            ->paginate(20);

        return view('simo-marketplace::admin.shops.index')->with([
            'shops' => $shops,
        ]);
    }
}
