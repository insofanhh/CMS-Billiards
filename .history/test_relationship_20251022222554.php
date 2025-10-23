<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

try {
    echo "Checking table structure...\n";
    $columns = DB::select('DESCRIBE tables_billiards');
    foreach($columns as $column) {
        echo $column->Field . ' - ' . $column->Type . "\n";
    }
    
    echo "\nTesting relationship...\n";
    $table = App\Models\TablesBilliard::first();
    if ($table) {
        echo "Table: " . $table->name . "\n";
        echo "Status ID: " . $table->status_id . "\n";
        echo "Status attribute type: " . gettype($table->status) . "\n";
        echo "Status attribute value: " . $table->status . "\n";
        
        // Test relationship method
        $statusRelation = $table->status();
        echo "Status relation type: " . get_class($statusRelation) . "\n";
        
        // Test getting the actual related model
        $statusModel = $table->status;
        if ($statusModel instanceof App\Models\TableStatus) {
            echo "Status model: " . $statusModel->name . "\n";
        } else {
            echo "Status is not a TableStatus model\n";
        }
    } else {
        echo "No tables found\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
