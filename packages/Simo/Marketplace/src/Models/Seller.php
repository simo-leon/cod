<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A marketplace seller (plan 3, item 7).
 *
 * Commission: when `commission_rate` is null the store default from
 * Settings → Configuration → General → Marketplace applies (that
 * 10% default is an UNCONFIRMED plan assumption — editable there).
 */
class Seller extends Model
{
    protected $fillable = [
        'name',
        'shop_name',
        'slug',
        'phone',
        'email',
        'commission_rate',
        'status',
        'trusted',
    ];

    protected $casts = [
        'commission_rate' => 'decimal:2',
        'trusted' => 'boolean',
    ];

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_APPROVED,
        self::STATUS_REJECTED,
    ];

    public function payouts(): HasMany
    {
        return $this->hasMany(Payout::class);
    }
}
