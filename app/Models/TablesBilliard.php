<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class TablesBilliard extends Model
{
    protected $table = 'tables_billiards';

    protected $fillable = [
        'code',
        'name',
        'table_type_id',
        'status_id',
        'seats',
        'qr_code',
        'location',
    ];

    protected $casts = [
        'seats' => 'integer',
        'table_type_id' => 'integer',
        'status_id' => 'integer',
    ];

    public function status(): BelongsTo
    {
        return $this->belongsTo(TableStatus::class, 'status_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'table_id');
    }

    public function typeTable(): BelongsTo
    {
        return $this->belongsTo(TableType::class, 'table_type_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            if (empty($table->qr_code)) {
                $table->qr_code = $table->generateQRCode();
            }
        });
    }

    public function generateQRCode(): string
    {
        $orderUrl = url("/order/table/{$this->code}");
        
        $options = new QROptions([
            'version'    => 5,
            'outputType' => QRCode::OUTPUT_MARKUP_SVG,
            'eccLevel'   => QRCode::ECC_L,
        ]);

        $qrcode = new QRCode($options);
        return $qrcode->render($orderUrl);
    }

    public function getOrderUrl(): string
    {
        return url("/order/table/{$this->code}");
    }
}
