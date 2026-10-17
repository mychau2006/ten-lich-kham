<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
public function up(): void
{
    Schema::table('benh_nhan', function (Blueprint $table) {
        $table->boolean('la_ban_than')->default(false)->after('ma_tk');
    });
}

public function down(): void
{
    Schema::table('benh_nhan', function (Blueprint $table) {
        $table->dropColumn('la_ban_than');
    });
}
};
