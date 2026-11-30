<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\User\Models\Admin;

/**
 * A cash handover request (plan 3, item 5): a driver/cashier hands
 * collected COD cash to the office; the accountant accepts or
 * rejects it. Acceptance is gated by the cash-settlement setting
 * (general.cod_system.cash.handover_approval).
 */
class CashHandover extends Model
{
    protected $fillable = [
        'admin_id',
        'amount',
        'status',
        'note',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'reviewed_at' => 'datetime',
    ];

    public const STATUS_REQUESTED = 'requested';

    public const STATUS_ACCEPTED = 'accepted';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_REQUESTED,
        self::STATUS_ACCEPTED,
        self::STATUS_REJECTED,
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'admin_id');
    }
}
