<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('BAC_SI', function (Blueprint $table) {
            $table->string('ma_phong', 20)->nullable();

            $table->foreign('ma_phong')
                ->references('ma_phong')
                ->on('PHONG_KHAM')
                ->nullOnDelete();
        });

        Schema::table('LICH_LAM_VIEC', function (Blueprint $table) {
            $table->unsignedInteger('so_luot_du_kien')
                ->default(10);
        });
    }

    public function down(): void
    {
        Schema::table('LICH_LAM_VIEC', function (Blueprint $table) {
            $table->dropColumn('so_luot_du_kien');
        });

        Schema::table('BAC_SI', function (Blueprint $table) {
            $table->dropForeign(['ma_phong']);
            $table->dropColumn('ma_phong');
        });
    }
};