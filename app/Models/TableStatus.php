<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TableStatus extends Model
{
    protected $table = 'table_statuses';

    protected $fillable = [
        'name',
        'description',
        'color',
    ];

    public function tablesBilliards(): HasMany
    {
        return $this->hasMany(TablesBilliard::class, 'status_id');
    }
}
