<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Facades\Log;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'table_id',
        'price_rate_id',
        'admin_confirmed_by',
        'start_at',
        'end_at',
        'status',
        'order_status_id',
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

    public function orderStatus(): BelongsTo
    {
        return $this->belongsTo(OrderStatus::class, 'order_status_id');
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

    // Tạm thời comment để tránh conflict khi tạo OrderItems thủ công
    // public function services(): BelongsToMany
    // {
    //     return $this->belongsToMany(Service::class, 'order_items')
    //         ->withPivot(['qty', 'unit_price', 'total_price'])
    //         ->withTimestamps();
    // }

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

    public function calculateTotalAmount(): void
    {
        $total = 0;
        
        // Tính tiền giờ chơi
        if ($this->start_at && $this->end_at && $this->priceRate) {
            $playTimeMinutes = $this->start_at->diffInMinutes($this->end_at);
            $this->total_play_time_minutes = $playTimeMinutes;
            
            $playTimeHours = $playTimeMinutes / 60;
            $playTimeCost = $playTimeHours * $this->priceRate->price_per_hour;
            $total += $playTimeCost;
        }
        
        // Tính tiền dịch vụ
        $servicesCost = 0;
        foreach ($this->orderItems as $item) {
            $servicesCost += $item->total_price;
        }
        $total += $servicesCost;
        
        $this->total_before_discount = $total;
        
        // Áp dụng giảm giá nếu có
        $discount = 0;
        if ($this->appliedDiscount) {
            // Logic tính giảm giá (có thể mở rộng sau)
            $discount = $this->appliedDiscount->discount_amount ?? 0;
        }
        $this->total_discount = $discount;
        
        $this->total_paid = $total - $discount;
        
        $this->save();
    }

    public function startPlaying(): void
    {
        $this->start_at = now();
        $this->status = 'in_progress';
        
        // Cập nhật trạng thái đơn hàng
        $inProgressStatus = OrderStatus::where('name', 'Đang chơi')->first();
        if ($inProgressStatus) {
            $this->order_status_id = $inProgressStatus->id;
        }
        
        $this->save();
        
        // Observer sẽ tự động cập nhật trạng thái bàn
    }

    public function finishPlaying(): void
    {
        $this->end_at = now();
        $this->status = 'completed';
        
        // Cập nhật trạng thái đơn hàng
        $completedStatus = OrderStatus::where('name', 'Hoàn thành')->first();
        if ($completedStatus) {
            $this->order_status_id = $completedStatus->id;
        }
        
        // Tính toán tổng tiền (không save ở đây)
        $this->calculateTotalAmountWithoutSave();
        
        // Lưu một lần duy nhất để trigger Observer
        $this->save();
        
        // Log để debug
        Log::info("Đã hoàn thành đơn hàng {$this->order_code}, trạng thái: {$this->orderStatus->name}");
    }

    /**
     * Tính toán tổng tiền mà không save
     */
    private function calculateTotalAmountWithoutSave(): void
    {
        $total = 0;
        
        // Tính tiền giờ chơi
        if ($this->start_at && $this->end_at && $this->priceRate) {
            $playTimeMinutes = $this->start_at->diffInMinutes($this->end_at);
            $this->total_play_time_minutes = $playTimeMinutes;
            
            $playTimeHours = $playTimeMinutes / 60;
            $playTimeCost = $playTimeHours * $this->priceRate->price_per_hour;
            $total += $playTimeCost;
        }
        
        // Tính tiền dịch vụ
        $servicesCost = 0;
        foreach ($this->orderItems as $item) {
            $servicesCost += $item->total_price;
        }
        $total += $servicesCost;
        
        $this->total_before_discount = $total;
        
        // Áp dụng giảm giá nếu có
        $discount = 0;
        if ($this->appliedDiscount) {
            // Logic tính giảm giá (có thể mở rộng sau)
            $discount = $this->appliedDiscount->discount_amount ?? 0;
        }
        $this->total_discount = $discount;
        
        $this->total_paid = $total - $discount;
    }

    /**
     * Cập nhật trạng thái đơn hàng và đồng bộ với trạng thái bàn
     */
    public function updateStatus(string $statusName): void
    {
        $status = OrderStatus::where('name', $statusName)->first();
        if ($status) {
            $this->order_status_id = $status->id;
            $this->save();
            
            // Log để debug
            Log::info("Đã cập nhật trạng thái đơn hàng {$this->order_code} sang '{$statusName}'");
        }
    }
}
