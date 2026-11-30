<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Customer\Models\Customer;

/**
 * One loyalty-points movement (plan 3, item 11).
 *
 * Points are earned at delivery and redeemed at checkout in the
 * full build; this table is the ledger. The earn/redeem rates live
 * in the Marketplace loyalty settings (1 point per 10 DH and
 * 100 points = 10 DH are UNCONFIRMED plan assumptions — editable
 * there, never hard-coded).
 */
class LoyaltyPoint extends Model
{
    protected $fillable = [
        'customer_id',
        'points',
        'source',
        'order_id',
        'note',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    public const SOURCE_ORDER = 'order';

    public const SOURCE_MANUAL = 'manual';

    public const SOURCE_REDEMPTION = 'redemption';

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }
}
