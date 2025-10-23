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
        'table_type_id' => 'integer',
        'price_per_hour' => 'decimal:2',
        'price_per_minute' => 'decimal:2',
        'active' => 'boolean',
    ];

    public function tableType(): BelongsTo
    {
        return $this->belongsTo(TableType::class, 'table_type_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'price_rate_id');
    }
}
