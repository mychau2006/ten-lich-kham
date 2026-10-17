
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('CA_LAM_VIEC', function (Blueprint $table) {
            $table->string('ma_ca', 20)->primary();
            $table->string('ten_ca', 50)->unique();
            $table->time('gio_bat_dau');
            $table->time('gio_ket_thuc');
            $table->integer('thoi_luong_khung');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('CA_LAM_VIEC');
    }
};
