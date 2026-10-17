
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('KET_QUA_CAN_LAM_SANG', function (Blueprint $table) {
            $table->string('ma_ket_qua', 20)->primary();
            $table->string('ma_phieu', 20);

            $table->string('loai_ket_qua', 30);
            $table->string('ten_ket_qua', 255);
            $table->string('duong_dan_tep', 500);
            $table->text('mo_ta')->nullable();
            $table->dateTime('ngay_cap_nhat');

            $table->foreign('ma_phieu')
                  ->references('ma_phieu')
                  ->on('PHIEU_KHAM')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('KET_QUA_CAN_LAM_SANG');
    }
};
