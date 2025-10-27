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

    public function created(TablesBilliard $tablesBilliard): void
    {
        $this->updateQRCode($tablesBilliard);
    }

    public function updating(TablesBilliard $tablesBilliard): void
    {
        if ($tablesBilliard->isDirty('code') || $tablesBilliard->isDirty('name')) {
            $this->generateQRCode($tablesBilliard);
        }
    }

    public function updated(TablesBilliard $tablesBilliard): void
    {
        if ($tablesBilliard->wasChanged('code') || $tablesBilliard->wasChanged('name')) {
            $this->updateQRCode($tablesBilliard);
        }
    }

    protected function updateQRCode(TablesBilliard $tablesBilliard): void
    {
        if ($tablesBilliard->qr_code && !file_exists(storage_path('app/public/' . $tablesBilliard->qr_code))) {
            $this->generateQRCode($tablesBilliard);
            $tablesBilliard->save();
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
        $directory = storage_path('app/public/qrcodes');
        
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }
        
        $filePath = $directory . '/' . $fileName;
        file_put_contents($filePath, $qrImageData);
        
        $tablesBilliard->qr_code = 'qrcodes/' . $fileName;
    }

    public function deleting(TablesBilliard $tablesBilliard): void
    {
        if ($tablesBilliard->qr_code) {
            $filePath = storage_path('app/public/' . $tablesBilliard->qr_code);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }
    }
}

