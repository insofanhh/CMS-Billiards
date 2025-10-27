<?php

namespace App\Console\Commands;

use App\Models\TablesBilliard;
use Illuminate\Console\Command;

class GenerateQRCodes extends Command
{
    protected $signature = 'qrcode:generate {--all : Generate for all tables}';
    protected $description = 'Generate QR codes for tables';

    public function handle()
    {
        if ($this->option('all')) {
            $tables = TablesBilliard::all();
        } else {
            $tables = TablesBilliard::whereNull('qr_code')->orWhere('qr_code', '')->get();
        }

        if ($tables->isEmpty()) {
            $this->info('No tables found to generate QR codes.');
            return;
        }

        $this->info("Generating QR codes for {$tables->count()} tables...");

        foreach ($tables as $table) {
            try {
                $table->save();
                $this->info("Generated QR code for table: {$table->code}");
            } catch (\Exception $e) {
                $this->error("Failed to generate QR code for table {$table->code}: " . $e->getMessage());
            }
        }

        $this->info('QR code generation complete!');
    }
}

