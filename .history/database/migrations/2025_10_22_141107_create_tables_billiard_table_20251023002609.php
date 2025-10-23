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
        Schema::create('tables_billiards', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique()->comment('Mã bàn hiển thị: T01, T02...');
            $table->string('name');
            $table->string('type', 50)->comment('standard, vip');
            $table->integer('seats');
            $table->string('qr_code')->nullable()->comment('link hoặc mã QR gắn với bàn');
            $table->string('status', 50)->default('available')->comment('available, in_use, maintenance, inactive');
            $table->string('location')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tables_billiards');
    }
};
