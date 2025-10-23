<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('price_rates', function (Blueprint $table) {
            // Drop existing foreign key constraint
            $table->dropForeign(['table_type_id']);
            
            // Add new foreign key constraint with onDelete('set null')
            $table->foreign('table_type_id')->references('id')->on('table_types')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('price_rates', function (Blueprint $table) {
            // Drop the updated foreign key constraint
            $table->dropForeign(['table_type_id']);
            
            // Restore original foreign key constraint
            $table->foreign('table_type_id')->references('id')->on('table_types');
        });
    }
};
