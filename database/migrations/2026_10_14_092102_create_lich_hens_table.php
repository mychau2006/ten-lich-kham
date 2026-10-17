
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('LICH_HEN', function (Blueprint $table) {
            $table->string('ma_lich_hen', 20)->primary();

            $table->string('ma_bn', 20);
            $table->string('ma_khung_gio', 20);
            $table->string('ma_tk_dat', 20);

            $table->string('trang_thai', 30)
                  ->default('da_dat');

            $table->boolean('uu_tien')->default(false);

            $table->dateTime('thoi_diem_check_in')
                  ->nullable();

            $table->foreign('ma_bn')
                  ->references('ma_bn')
                  ->on('BENH_NHAN')
                  ->restrictOnDelete();

            $table->foreign('ma_khung_gio')
                  ->references('ma_khung_gio')
                  ->on('KHUNG_GIO_KHAM')
                  ->restrictOnDelete();

            $table->foreign('ma_tk_dat')
                  ->references('ma_tk')
                  ->on('TAI_KHOAN')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LICH_HEN');
    }
};
