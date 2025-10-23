<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TablesBilliard extends Model
{
    protected $table = 'tables_billiards';

    protected $fillable = [
        'code',
        'name',
        'type',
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
