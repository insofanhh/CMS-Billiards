<?php

namespace App\Observers;

use App\Models\TablesBilliard;
use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;

class TablesBilliardObserver
{
    public function creating(TablesBilliard $tablesBilliard): void
    {
        $this->generateQRCode($tablesBilliard);
    }

    public function updating(TablesBilliard $tablesBilliard): void
    {
        if ($tablesBilliard->isDirty('code') || $tablesBilliard->isDirty('name')) {
            $this->generateQRCode($tablesBilliard);
        }
    }

    protected function generateQRCode(TablesBilliard $tablesBilliard): void
    {
        $url = config('app.url') . '/order/table/' . $tablesBilliard->code;
        
        $options = new QROptions([
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel'   => QRCode::ECC_L,
        ]);

        $qrcode = new QRCode($options);
        
        $qrImageData = $qrcode->render($url);
        
        $fileName = 'table-' . $tablesBilliard->code . '-qrcode.png';
        $filePath = storage_path('app/public/qrcodes/' . $fileName);
        
        if (!file_exists(storage_path('app/public/qrcodes'))) {
            mkdir(storage_path('app/public/qrcodes'), 0755, true);
        }
        
        file_put_contents($filePath, $qrImageData);
        
        $tablesBilliard->qr_code = 'storage/qrcodes/' . $fileName;
    }

    public function deleting(TablesBilliard $tablesBilliard): void
    {
        if ($tablesBilliard->qr_code && file_exists(public_path($tablesBilliard->qr_code))) {
            unlink(public_path($tablesBilliard->qr_code));
        }
    }
}

