<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodOrder;
use App\Models\SoukPayment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Simo\Marketplace\Models\CashHandover;
use Webkul\User\Models\Admin;

/**
 * Cash settlement (plan 3, flat sidebar item 5).
 *
 * Totals come from the real tables only: COD cash expected is the
 * sum of grand_total of delivered COD orders; cash paid out is the
 * sum of souk_payments.amount. Handovers are recorded by the
 * current admin; when the setting
 * general.cod_system.cash.handover_approval is off, a new handover
 * is created already accepted, otherwise it waits for an
 * accountant to accept or reject it.
 */
class CashSettlementController extends Controller
{
    public function index(): View
    {
        abort_unless(bouncer()->hasPermission('cod-cash'), 403);

        $handovers = CashHandover::with('admin')->latest()->get();

        $reviewerIds = $handovers->pluck('reviewed_by')->filter()->unique()->values();

        $reviewers = $reviewerIds->isNotEmpty()
            ? Admin::whereIn('id', $reviewerIds)->pluck('name', 'id')
            : collect();

        return view('simo-marketplace::admin.cash.index')->with([
            'cashExpected' => (float) CodOrder::where('status', CodOrder::STATUS_DELIVERED)->sum('grand_total'),
            'soukPaidOut' => (float) SoukPayment::sum('amount'),
            'acceptedHandoversTotal' => (float) CashHandover::where('status', CashHandover::STATUS_ACCEPTED)->sum('amount'),
            'handovers' => $handovers,
            'reviewers' => $reviewers,
            'payoutMethod' => core()->getConfigData('general.marketplace.payouts.payout_method') ?: 'cash',
            'approvalRequired' => $this->handoverApprovalRequired(),
        ]);
    }

    public function storeHandover(Request $request): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('cod-cash'), 403);

        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $admin = auth()->guard('admin')->user();

        $accepted = ! $this->handoverApprovalRequired();

        CashHandover::create([
            'admin_id' => $admin->id,
            'amount' => $validated['amount'],
            'status' => $accepted ? CashHandover::STATUS_ACCEPTED : CashHandover::STATUS_REQUESTED,
            'note' => $validated['note'] ?? null,
            'reviewed_by' => $accepted ? $admin->id : null,
            'reviewed_at' => $accepted ? now() : null,
        ]);

        return back()->with(
            'success',
            trans($accepted ? 'simo-marketplace::app.cash.handover-created-auto' : 'simo-marketplace::app.cash.handover-created')
        );
    }

    public function acceptHandover(CashHandover $handover): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('cod-cash'), 403);

        if ($handover->status !== CashHandover::STATUS_REQUESTED) {
            return back()->with('error', trans('simo-marketplace::app.cash.handover-already-reviewed'));
        }

        $handover->update([
            'status' => CashHandover::STATUS_ACCEPTED,
            'reviewed_by' => auth()->guard('admin')->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', trans('simo-marketplace::app.cash.handover-accepted'));
    }

    public function rejectHandover(CashHandover $handover): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('cod-cash'), 403);

        if ($handover->status !== CashHandover::STATUS_REQUESTED) {
            return back()->with('error', trans('simo-marketplace::app.cash.handover-already-reviewed'));
        }

        $handover->update([
            'status' => CashHandover::STATUS_REJECTED,
            'reviewed_by' => auth()->guard('admin')->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with('success', trans('simo-marketplace::app.cash.handover-rejected'));
    }

    /**
     * Whether a new handover needs an accountant's approval. The
     * setting defaults to true (see system.php); a missing value is
     * treated as approval required, never as auto-accept.
     */
    protected function handoverApprovalRequired(): bool
    {
        $value = core()->getConfigData('general.cod_system.cash.handover_approval');

        return $value === null ? true : (bool) $value;
    }
}
