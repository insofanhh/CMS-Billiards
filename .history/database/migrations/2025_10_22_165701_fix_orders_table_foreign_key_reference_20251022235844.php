<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Xóa foreign key constraint cũ
            $table->dropForeign(['table_id']);
            
            // Tạo lại foreign key constraint với tên bảng đúng
            $table->foreign('table_id')->references('id')->on('tables_billiards')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Xóa foreign key constraint mới
            $table->dropForeign(['table_id']);
            
            // Tạo lại foreign key constraint cũ (sai)
            $table->foreign('table_id')->references('id')->on('tables_billiard')->onDelete('cascade');
        });
    }
};