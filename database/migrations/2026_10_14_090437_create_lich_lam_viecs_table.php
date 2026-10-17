
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('LICH_LAM_VIEC', function (Blueprint $table) {
            $table->string('ma_lich', 20)->primary();

            $table->string('ma_bs', 20);
            $table->foreign('ma_bs')
                  ->references('ma_bs')
                  ->on('BAC_SI');

            $table->string('ma_ca', 20);
            $table->foreign('ma_ca')
                  ->references('ma_ca')
                  ->on('CA_LAM_VIEC');

            $table->string('ma_phong', 20);
            $table->foreign('ma_phong')
                  ->references('ma_phong')
                  ->on('PHONG_KHAM');

            $table->date('ngay_lam');

            $table->unique(
                ['ma_bs', 'ngay_lam', 'ma_ca'],
                'uq_lich_bs_ngay_ca'
            );

            $table->unique(
                ['ma_phong', 'ngay_lam', 'ma_ca'],
                'uq_lich_phong_ngay_ca'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('LICH_LAM_VIEC');
    }
};
