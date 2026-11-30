<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A seller payout request (plan 3, item 9).
 *
 * Simo's decision 4: payouts are CASH at settlement. The method is
 * still stored per payout and changeable in the Marketplace payout
 * settings (cash / bank transfer) — the decision is the default,
 * not a hard-coded rule.
 */
class Payout extends Model
{
    protected $fillable = [
        'seller_id',
        'amount',
        'method',
        'status',
        'requested_by',
        'approved_by',
        'paid_at',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    public const STATUS_REQUESTED = 'requested';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_PAID = 'paid';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_REQUESTED,
        self::STATUS_APPROVED,
        self::STATUS_PAID,
        self::STATUS_REJECTED,
    ];

    public const METHOD_CASH = 'cash';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
}
