
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('CT_DON_THUOC', function (Blueprint $table) {
            $table->string('ma_ct', 20)->primary();
            $table->string('ma_phieu', 20);
            $table->string('ma_thuoc', 20);

            $table->string('lieu_dung', 255);
            $table->integer('so_luong');

            $table->foreign('ma_phieu')
                  ->references('ma_phieu')
                  ->on('PHIEU_KHAM')
                  ->restrictOnDelete();

            $table->foreign('ma_thuoc')
                  ->references('ma_thuoc')
                  ->on('THUOC')
                  ->restrictOnDelete();

            $table->unique(
                ['ma_phieu', 'ma_thuoc'],
                'uq_ct_don_thuoc_phieu_thuoc'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('CT_DON_THUOC');
    }
};
