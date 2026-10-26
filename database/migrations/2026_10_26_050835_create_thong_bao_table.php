<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('thong_bao', function (Blueprint $table) {
        $table->string('ma_tb', 30)->primary();
        $table->string('ma_tk', 30)->index();
        $table->string('ma_lich_hen', 30)->nullable();
        $table->string('tieu_de', 150);
        $table->text('noi_dung');
        $table->boolean('da_doc')->default(false);
        $table->dateTime('thoi_diem');
    });
}

public function down(): void
{
    Schema::dropIfExists('thong_bao');
}
};
