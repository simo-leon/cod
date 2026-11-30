<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * CRM entry point (plan 3, item 2).
 *
 * The flat sidebar has ONE CRM item. A confirmer's daily page is
 * their task list; everyone else with CRM access lands on the
 * orders list (already scoped to their own orders for confirmers).
 */
class CrmController extends Controller
{
    public function index(): RedirectResponse
    {
        if (bouncer()->hasPermission('cod.confirmation') && ! bouncer()->hasPermission('cod.assignment')) {
            return redirect()->route('admin.cod.my-tasks.index');
        }

        return redirect()->route('admin.cod.orders.index');
    }
}
