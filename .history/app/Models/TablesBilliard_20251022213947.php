<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TablesBilliard extends Model
{
    protected $table = 'tables_billiards';

    protected $fillable = [
        'code',
        'name',
        'type',
        'status_id',
        'seats',
        'qr_code',
        'status',
        'location',
    ];

    protected $casts = [
        'seats' => 'integer',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }
}
