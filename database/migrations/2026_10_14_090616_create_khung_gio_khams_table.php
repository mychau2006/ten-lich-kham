
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('KHUNG_GIO_KHAM', function (Blueprint $table) {
            $table->string('ma_khung_gio', 20)->primary();

            $table->string('ma_lich', 20);
            $table->foreign('ma_lich')
                  ->references('ma_lich')
                  ->on('LICH_LAM_VIEC')
                  ->cascadeOnDelete();

            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
            $table->integer('so_luot_toi_da');

            $table->unique(
                ['ma_lich', 'gio_bat_dau'],
                'uq_khung_lich_gio_bat_dau'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('KHUNG_GIO_KHAM');
    }
};
