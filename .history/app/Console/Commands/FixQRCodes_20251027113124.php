<?php

namespace App\Console\Commands;

use App\Models\TablesBilliard;
use Illuminate\Console\Command;

class FixQRCodes extends Command
{
    protected $signature = 'qrcode:fix';
    protected $description = 'Fix missing QR codes for tables';

    public function handle()
    {
        $tables = TablesBilliard::all();
        
        $this->info("Processing {$tables->count()} tables...");

        foreach ($tables as $table) {
            try {
                if (!$table->qr_code || !file_exists(storage_path('app/public/' . $table->qr_code))) {
                    $this->info("Generating QR for table: {$table->code}");
                    
                    $url = config('app.url') . '/order/table/' . $table->code;
                    
                    $options = new \chillerlan\QRCode\QROptions([
                        'outputType' => \chillerlan\QRCode\QRCode::OUTPUT_IMAGE_PNG,
                        'eccLevel'   => \chillerlan\QRCode\QRCode::ECC_L,
                    ]);
                    
                    $qrcode = new \chillerlan\QRCode\QRCode($options);
                    $qrImageData = $qrcode->render($url);
                    
                    $fileName = 'table-' . $table->code . '-qrcode.png';
                    $directory = storage_path('app/public/qrcodes');
                    
                    if (!file_exists($directory)) {
                        mkdir($directory, 0755, true);
                    }
                    
                    $filePath = $directory . '/' . $fileName;
                    file_put_contents($filePath, $qrImageData);
                    
                    $table->qr_code = 'qrcodes/' . $fileName;
                    $table->saveQuietly();
                    
                    $this->line("✓ Generated QR for table: {$table->code}");
                } else {
                    $this->line("✓ Table {$table->code} already has QR");
                }
            } catch (\Exception $e) {
                $this->error("✗ Failed for table {$table->code}: " . $e->getMessage());
            }
        }

        $this->info('Done!');
    }
}

