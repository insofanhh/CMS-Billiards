<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Order extends Model
{
    protected $fillable = [
        'order_code',
        'user_id',
        'table_id',
        'price_rate_id',
        'admin_confirmed_by',
        'start_at',
        'end_at',
        'status',
        'applied_discount_id',
        'total_play_time_minutes',
        'total_before_discount',
        'total_discount',
        'total_paid',
        'notes',
    ];

    protected $casts = [
        'start_at' => 'datetime',
        'end_at' => 'datetime',
        'total_play_time_minutes' => 'integer',
        'total_before_discount' => 'decimal:2',
        'total_discount' => 'decimal:2',
        'total_paid' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(TablesBilliard::class, 'table_id');
    }

    public function priceRate(): BelongsTo
    {
        return $this->belongsTo(PriceRate::class);
    }

    public function adminConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_confirmed_by');
    }

    public function appliedDiscount(): BelongsTo
    {
        return $this->belongsTo(DiscountCode::class, 'applied_discount_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class, 'order_items')
            ->withPivot(['qty', 'unit_price', 'total_price'])
            ->withTimestamps();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            if (empty($order->order_code)) {
                $order->order_code = static::generateOrderCode();
            }
        });
    }

    protected static function generateOrderCode(): string
    {
        $prefix = 'BA';
        $date = now()->format('Ymd');
        
        $lastOrder = static::whereDate('created_at', today())
            ->orderBy('id', 'desc')
            ->first();
        
        if ($lastOrder && preg_match('/^' . $prefix . $date . '(\d{4})$/', $lastOrder->order_code, $matches)) {
            $sequence = (int) $matches[1] + 1;
        } else {
            $sequence = 1;
        }
        
        return $prefix . $date . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
