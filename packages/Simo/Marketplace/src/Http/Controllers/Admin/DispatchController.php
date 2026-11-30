<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CodOrder;
use App\Models\DeliveryParcel;
use App\Models\SoukTask;
use Illuminate\View\View;

/**
 * Delivery & dispatch (plan 3, flat sidebar item 3).
 *
 * Confirmed COD orders with no delivery parcel yet are ready to
 * ship; parcels with status "sent" are on their way. Sending a
 * parcel reuses the existing send route
 * (admin.sales.orders.send-to-delivery) — it takes the Bagisto
 * order id, so COD orders with no linked store order are left out
 * of the ready list.
 */
class DispatchController extends Controller
{
    public function index(): View
    {
        abort_unless(bouncer()->hasPermission('cod-dispatch'), 403);

        $readyOrders = CodOrder::where('status', CodOrder::STATUS_CONFIRMED)
            ->whereNotNull('order_id')
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('delivery_parcels')
                    ->whereColumn('delivery_parcels.order_id', 'cod_orders.order_id');
            })
            ->latest()
            ->get();

        $parcels = DeliveryParcel::with('order')
            ->where('status', 'sent')
            ->latest()
            ->get();

        return view('simo-marketplace::admin.dispatch.index')->with([
            'readyOrders' => $readyOrders,
            'parcels' => $parcels,
            'pendingSoukTasks' => SoukTask::whereIn('status', SoukTask::OPEN_STATUSES)->count(),
            'canViewSouk' => bouncer()->hasPermission('cod.souk'),
        ]);
    }
}
