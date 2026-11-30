<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Simo\Marketplace\Models\Seller;

/**
 * Sellers (plan 3, item 7): list, create, edit, approve/reject.
 *
 * When a seller has no personal commission_rate, the store default
 * from Settings → Configuration → General → Marketplace applies
 * (that 10% default is an UNCONFIRMED plan assumption — editable
 * there, never hard-coded here).
 */
class SellerController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        $status = $request->query('status');

        $sellers = Seller::query()
            ->when($status && in_array($status, Seller::STATUSES, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(20);

        return view('simo-marketplace::admin.sellers.index')->with([
            'sellers' => $sellers,
            'status' => $status,
            'defaultCommission' => core()->getConfigData('general.marketplace.default_commission') ?? 10,
        ]);
    }

    public function create(): View
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        return view('simo-marketplace::admin.sellers.create')->with([
            'defaultCommission' => core()->getConfigData('general.marketplace.default_commission') ?? 10,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'shop_name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:sellers,slug'],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'trusted' => ['nullable', 'boolean'],
        ]);

        Seller::create([
            'name' => $validated['name'],
            'shop_name' => $validated['shop_name'],
            'slug' => $validated['slug'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'commission_rate' => $validated['commission_rate'] ?? null,
            'status' => Seller::STATUS_PENDING,
            'trusted' => (bool) ($validated['trusted'] ?? false),
        ]);

        return redirect()->route('admin.simo.sellers.index')
            ->with('success', trans('simo-marketplace::app.sellers.created'));
    }

    public function edit(Seller $seller): View
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        return view('simo-marketplace::admin.sellers.edit')->with([
            'seller' => $seller,
            'defaultCommission' => core()->getConfigData('general.marketplace.default_commission') ?? 10,
        ]);
    }

    public function update(Request $request, Seller $seller): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'shop_name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'alpha_dash', 'max:255', 'unique:sellers,slug,'.$seller->id],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
            'commission_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'trusted' => ['nullable', 'boolean'],
        ]);

        $seller->update([
            'name' => $validated['name'],
            'shop_name' => $validated['shop_name'],
            'slug' => $validated['slug'],
            'phone' => $validated['phone'] ?? null,
            'email' => $validated['email'] ?? null,
            'commission_rate' => $validated['commission_rate'] ?? null,
            'trusted' => (bool) ($validated['trusted'] ?? false),
        ]);

        return redirect()->route('admin.simo.sellers.index')
            ->with('success', trans('simo-marketplace::app.sellers.updated'));
    }

    public function approve(Seller $seller): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        $seller->update(['status' => Seller::STATUS_APPROVED]);

        return back()->with('success', trans('simo-marketplace::app.sellers.approved'));
    }

    public function reject(Seller $seller): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('sellers'), 403);

        $seller->update(['status' => Seller::STATUS_REJECTED]);

        return back()->with('success', trans('simo-marketplace::app.sellers.rejected'));
    }
}
