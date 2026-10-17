
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('benh_nhan', function (Blueprint $table) {
            $table->dropForeign(['ma_tk']);
            $table->dropUnique('benh_nhan_ma_tk_unique');
        });

        Schema::table('benh_nhan', function (Blueprint $table) {
            $table->index('ma_tk');
            $table->foreign('ma_tk')
                ->references('ma_tk')
                ->on('tai_khoan')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('benh_nhan', function (Blueprint $table) {
            $table->dropForeign(['ma_tk']);
            $table->dropIndex(['ma_tk']);
            $table->unique('ma_tk');
            $table->foreign('ma_tk')
                ->references('ma_tk')
                ->on('tai_khoan')
                ->onDelete('set null');
        });
    }
};
