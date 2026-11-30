<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Simo\Marketplace\Models\Payout;
use Simo\Marketplace\Models\Seller;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Payouts (plan 3, item 9): request, approve, mark paid, CSV export.
 *
 * Simo's decision 4: payouts are CASH at settlement. The method is
 * still stored per payout and defaults to the configured payout
 * method — the decision is the default, not a hard-coded rule.
 */
class PayoutController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(bouncer()->hasPermission('payouts'), 403);

        $status = $request->query('status');

        $payouts = Payout::query()
            ->with('seller')
            ->when($status && in_array($status, Payout::STATUSES, true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(20);

        return view('simo-marketplace::admin.payouts.index')->with([
            'payouts' => $payouts,
            'status' => $status,
            'approvedSellers' => Seller::where('status', Seller::STATUS_APPROVED)->orderBy('shop_name')->get(),
            'configuredMethod' => core()->getConfigData('general.marketplace.payouts.payout_method') ?? Payout::METHOD_CASH,
            'configuredTiming' => core()->getConfigData('general.marketplace.payouts.payout_timing') ?? 'at_settlement',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('payouts'), 403);

        $validated = $request->validate([
            'seller_id' => ['required', 'exists:sellers,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string'],
        ]);

        $seller = Seller::findOrFail($validated['seller_id']);

        if ($seller->status !== Seller::STATUS_APPROVED) {
            return back()->with('error', trans('simo-marketplace::app.payouts.seller-not-approved'));
        }

        Payout::create([
            'seller_id' => $seller->id,
            'amount' => $validated['amount'],
            'method' => core()->getConfigData('general.marketplace.payouts.payout_method') ?? Payout::METHOD_CASH,
            'status' => Payout::STATUS_REQUESTED,
            'requested_by' => auth()->guard('admin')->user()->id,
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('admin.simo.payouts.index')
            ->with('success', trans('simo-marketplace::app.payouts.created'));
    }

    public function approve(Payout $payout): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('payouts'), 403);

        if ($payout->status !== Payout::STATUS_REQUESTED) {
            return back()->with('error', trans('simo-marketplace::app.payouts.wrong-status'));
        }

        $payout->update([
            'status' => Payout::STATUS_APPROVED,
            'approved_by' => auth()->guard('admin')->user()->id,
        ]);

        return back()->with('success', trans('simo-marketplace::app.payouts.approved'));
    }

    public function pay(Payout $payout): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('payouts'), 403);

        if ($payout->status !== Payout::STATUS_APPROVED) {
            return back()->with('error', trans('simo-marketplace::app.payouts.wrong-status'));
        }

        $payout->update([
            'status' => Payout::STATUS_PAID,
            'paid_at' => now(),
        ]);

        return back()->with('success', trans('simo-marketplace::app.payouts.paid'));
    }

    public function reject(Payout $payout): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('payouts'), 403);

        if ($payout->status === Payout::STATUS_PAID) {
            return back()->with('error', trans('simo-marketplace::app.payouts.wrong-status'));
        }

        $payout->update(['status' => Payout::STATUS_REJECTED]);

        return back()->with('success', trans('simo-marketplace::app.payouts.rejected'));
    }

    public function export(): StreamedResponse
    {
        abort_unless(bouncer()->hasPermission('payouts'), 403);

        $payouts = Payout::with('seller')->latest()->get();

        return response()->streamDownload(function () use ($payouts) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, ['id', 'seller', 'amount', 'method', 'status', 'paid_at']);

            foreach ($payouts as $payout) {
                fputcsv($handle, [
                    $payout->id,
                    $payout->seller?->shop_name ?? $payout->seller?->name ?? '',
                    $payout->amount,
                    $payout->method,
                    $payout->status,
                    $payout->paid_at?->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, 'payouts-'.now()->format('Y-m-d').'.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
