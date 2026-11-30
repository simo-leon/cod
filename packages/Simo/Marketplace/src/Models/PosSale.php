<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One line of a POS sale (plan 3, item 6).
 *
 * The product name/SKU/price are snapshotted at sale time so the
 * receipt stays true even if the product changes later. Sales are
 * recorded here; wiring them into Bagisto orders and stock
 * deduction is a follow-up (see the build report).
 */
class PosSale extends Model
{
    protected $fillable = [
        'register_id',
        'product_id',
        'product_name',
        'sku',
        'qty',
        'price',
        'discount',
        'total',
        'payment_method',
        'cashier_id',
        'sold_at',
    ];

    protected $casts = [
        'qty' => 'integer',
        'price' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
        'sold_at' => 'datetime',
    ];

    public function register(): BelongsTo
    {
        return $this->belongsTo(PosRegister::class, 'register_id');
    }
}
