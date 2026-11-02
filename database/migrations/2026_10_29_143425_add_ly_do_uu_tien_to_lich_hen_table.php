<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lich_hen', function (Blueprint $table) {
            $table->string('ly_do_uu_tien', 50)
                ->nullable()
                ->after('uu_tien');
        });
    }

    public function down(): void
    {
        Schema::table('lich_hen', function (Blueprint $table) {
            $table->dropColumn('ly_do_uu_tien');
        });
    }
};