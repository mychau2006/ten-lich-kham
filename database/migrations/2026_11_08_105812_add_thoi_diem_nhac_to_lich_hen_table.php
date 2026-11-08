<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('LICH_HEN', function (Blueprint $table) {
            $table->dateTime('thoi_diem_nhac')
                ->nullable()
                ->after('trang_thai');
        });
    }

    public function down(): void
    {
        Schema::table('LICH_HEN', function (Blueprint $table) {
            $table->dropColumn('thoi_diem_nhac');
        });
    }
};