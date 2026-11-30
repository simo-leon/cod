<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Simo\Marketplace\Models\LoyaltyPoint;
use Webkul\Customer\Models\Customer;

/**
 * Customers & loyalty (plan 3, item 11): points totals, ledger,
 * manual adjustment.
 *
 * No automatic accrual from orders in this build — points are only
 * added here by hand. The earn/redeem rates shown on the page come
 * from the Marketplace loyalty settings (1 point per 10 DH and
 * 100 points = 10 DH are UNCONFIRMED plan assumptions — editable
 * there, never hard-coded).
 */
class LoyaltyController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(bouncer()->hasPermission('customers-loyalty'), 403);

        $search = $request->query('q');

        $customers = Customer::query()
            ->leftJoin('loyalty_points', 'loyalty_points.customer_id', '=', 'customers.id')
            ->select('customers.*', DB::raw('COALESCE(SUM(loyalty_points.points), 0) as points_total'))
            ->groupBy('customers.id')
            ->orderByDesc('points_total')
            ->orderByDesc('customers.id')
            ->paginate(20);

        $ledger = LoyaltyPoint::with('customer')->latest()->limit(20)->get();

        $matchingCustomers = Customer::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('email', 'like', '%'.$search.'%')
                        ->orWhere('first_name', 'like', '%'.$search.'%')
                        ->orWhere('last_name', 'like', '%'.$search.'%');
                });
            })
            ->orderBy('first_name')
            ->limit(20)
            ->get();

        return view('simo-marketplace::admin.loyalty.index')->with([
            'customers' => $customers,
            'ledger' => $ledger,
            'matchingCustomers' => $matchingCustomers,
            'search' => $search,
            'earnRateDh' => core()->getConfigData('general.marketplace.loyalty.earn_rate_dh') ?? 10,
            'redeemPoints' => core()->getConfigData('general.marketplace.loyalty.redeem_points') ?? 100,
            'redeemValueDh' => core()->getConfigData('general.marketplace.loyalty.redeem_value_dh') ?? 10,
        ]);
    }

    public function adjust(Request $request): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('customers-loyalty'), 403);

        $validated = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'points' => ['required', 'integer', 'not_in:0'],
            'note' => ['nullable', 'string'],
        ]);

        LoyaltyPoint::create([
            'customer_id' => $validated['customer_id'],
            'points' => $validated['points'],
            'source' => LoyaltyPoint::SOURCE_MANUAL,
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('admin.simo.loyalty.index')
            ->with('success', trans('simo-marketplace::app.loyalty.adjusted'));
    }
}
