
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('PHIEU_KHAM', function (Blueprint $table) {
            $table->string('ma_phieu', 20)->primary();

            $table->string('ma_lich_hen', 20)->unique();

            $table->text('chan_doan')->nullable();
            $table->text('loi_dan')->nullable();

            $table->foreign('ma_lich_hen')
                  ->references('ma_lich_hen')
                  ->on('LICH_HEN')
                  ->restrictOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('PHIEU_KHAM');
    }
};
