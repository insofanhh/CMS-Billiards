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
            $table->foreignId('table_type_id')->nullable()->constrained('table_types')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('price_rates', function (Blueprint $table) {
            $table->dropForeign(['table_type_id']);
            $table->dropColumn('table_type_id');
        });
    }
};
