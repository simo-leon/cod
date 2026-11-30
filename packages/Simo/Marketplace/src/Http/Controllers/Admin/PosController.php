<?php

namespace Simo\Marketplace\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Simo\Marketplace\Models\PosRegister;
use Simo\Marketplace\Models\PosSale;

/**
 * POS (plan 3, item 6): registers, record a cash sale, receipt.
 *
 * Sales are recorded in pos_sales only. They are NOT turned into
 * Bagisto orders and they do NOT touch stock — that wiring is a
 * documented follow-up, not this build.
 */
class PosController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless(bouncer()->hasPermission('pos'), 403);

        $registers = PosRegister::latest()->limit(50)->get();

        $openRegister = PosRegister::where('status', PosRegister::STATUS_OPEN)
            ->latest()
            ->first();

        $sales = $openRegister
            ? $openRegister->sales()->latest()->limit(50)->get()
            : collect();

        $search = $request->query('q');

        $products = DB::table('products')
            ->join('product_flat', 'product_flat.product_id', '=', 'products.id')
            ->where('product_flat.channel', core()->getCurrentChannelCode())
            ->where('product_flat.locale', app()->getLocale())
            ->where('product_flat.status', 1)
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('product_flat.name', 'like', '%'.$search.'%')
                        ->orWhere('product_flat.sku', 'like', '%'.$search.'%');
                });
            })
            ->select('products.id', 'product_flat.name', 'product_flat.sku', 'product_flat.price')
            ->orderBy('product_flat.name')
            ->limit(20)
            ->get();

        $selectedProduct = null;

        if ($request->query('product_id')) {
            $selectedProduct = $products->firstWhere('id', (int) $request->query('product_id'))
                ?? DB::table('product_flat')
                    ->where('product_id', (int) $request->query('product_id'))
                    ->where('product_flat.channel', core()->getCurrentChannelCode())
                    ->where('product_flat.locale', app()->getLocale())
                    ->select('product_id as id', 'name', 'sku', 'price')
                    ->first();
        }

        $discountLimit = (float) (core()->getConfigData('general.marketplace.pos.cashier_discount_limit') ?? 0);

        $lastSale = session('receipt_sale_id')
            ? PosSale::find(session('receipt_sale_id'))
            : null;

        return view('simo-marketplace::admin.pos.index')->with([
            'registers' => $registers,
            'openRegister' => $openRegister,
            'sales' => $sales,
            'products' => $products,
            'search' => $search,
            'selectedProduct' => $selectedProduct,
            'discountLimit' => $discountLimit,
            'lastSale' => $lastSale,
        ]);
    }

    public function storeRegister(Request $request): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('pos'), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        PosRegister::create([
            'name' => $validated['name'],
            'cashier_id' => auth()->guard('admin')->user()->id,
            'status' => PosRegister::STATUS_OPEN,
            'opened_at' => now(),
        ]);

        return redirect()->route('admin.simo.pos.index')
            ->with('success', trans('simo-marketplace::app.pos.register-opened'));
    }

    public function closeRegister(PosRegister $register): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('pos'), 403);

        if ($register->status !== PosRegister::STATUS_OPEN) {
            return back()->with('error', trans('simo-marketplace::app.pos.register-already-closed'));
        }

        $register->update([
            'status' => PosRegister::STATUS_CLOSED,
            'closed_at' => now(),
        ]);

        return redirect()->route('admin.simo.pos.index')
            ->with('success', trans('simo-marketplace::app.pos.register-closed'));
    }

    public function storeSale(Request $request): RedirectResponse
    {
        abort_unless(bouncer()->hasPermission('pos'), 403);

        $validated = $request->validate([
            'register_id' => ['required', 'exists:pos_registers,id'],
            'product_id' => ['required', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['nullable', 'in:cash'],
        ]);

        $register = PosRegister::findOrFail($validated['register_id']);

        if ($register->status !== PosRegister::STATUS_OPEN) {
            return back()->with('error', trans('simo-marketplace::app.pos.register-already-closed'));
        }

        $flat = DB::table('product_flat')
            ->where('product_id', $validated['product_id'])
            ->where('product_flat.channel', core()->getCurrentChannelCode())
            ->where('product_flat.locale', app()->getLocale())
            ->first();

        $product = DB::table('products')->where('id', $validated['product_id'])->first();

        $discountLimit = (float) (core()->getConfigData('general.marketplace.pos.cashier_discount_limit') ?? 0);
        $maxDiscount = $validated['qty'] * $validated['price'] * $discountLimit / 100;
        $discount = min((float) ($validated['discount'] ?? 0), $maxDiscount);
        $total = max(0, $validated['qty'] * $validated['price'] - $discount);

        $sale = PosSale::create([
            'register_id' => $register->id,
            'product_id' => $validated['product_id'],
            'product_name' => $flat->name ?? $product->sku,
            'sku' => $flat->sku ?? $product->sku,
            'qty' => $validated['qty'],
            'price' => $validated['price'],
            'discount' => $discount,
            'total' => $total,
            'payment_method' => 'cash',
            'cashier_id' => auth()->guard('admin')->user()->id,
            'sold_at' => now(),
        ]);

        return redirect()->route('admin.simo.pos.index')
            ->with('receipt_sale_id', $sale->id)
            ->with('success', trans('simo-marketplace::app.pos.sale-recorded'));
    }
}
