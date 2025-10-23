<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceRate extends Model
{
    protected $fillable = [
        'table_type_id',
        'table_type',
        'price_per_hour',
        'price_per_minute',
        'active',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'price_per_minute' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'price_rate_id');
    }
}
