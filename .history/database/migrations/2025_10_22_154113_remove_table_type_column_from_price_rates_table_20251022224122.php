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
            $table->dropColumn('table_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('price_rates', function (Blueprint $table) {
            $table->string('table_type', 50)->comment('standard, vip');
        });
    }
};
