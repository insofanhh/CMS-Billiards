<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    $table = App\Models\TablesBilliard::first();
    if ($table) {
        echo "Table: " . $table->name . "\n";
        echo "Status relationship exists: " . (method_exists($table, 'status') ? 'Yes' : 'No') . "\n";
        if ($table->status) {
            echo "Status: " . $table->status->name . "\n";
        } else {
            echo "No status assigned\n";
        }
    } else {
        echo "No tables found\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
