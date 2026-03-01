<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentMethod extends Model
{
    protected $fillable = [
        'name',
        'code',
        'group',
        'type',
        'account_number',
        'account_name',
        'provider',
        'logo',
        'fee_flat',
        'fee_percent',
        'minimum_amount',
        'maximum_amount',
        'is_active',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'fee_percent'  => 'decimal:2',
    ];

    public function topups(): HasMany
    {
        return $this->hasMany(Topup::class);
    }
}
