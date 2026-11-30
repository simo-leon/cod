<?php

namespace Simo\Marketplace\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A POS register (plan 3, item 6): one open shift per cashier.
 */
class PosRegister extends Model
{
    protected $fillable = [
        'name',
        'cashier_id',
        'status',
        'opened_at',
        'closed_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public const STATUS_OPEN = 'open';

    public const STATUS_CLOSED = 'closed';

    public function sales(): HasMany
    {
        return $this->hasMany(PosSale::class, 'register_id');
    }
}
