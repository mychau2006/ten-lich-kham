
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('BENH_NHAN', function (Blueprint $table) {
            $table->string('ma_bn', 20)->primary();

            $table->string('ma_tk', 20)->nullable()->unique();
            $table->foreign('ma_tk')
                  ->references('ma_tk')
                  ->on('TAI_KHOAN')
                  ->nullOnDelete();

            $table->string('ho_ten', 100);
            $table->date('ngay_sinh')->nullable();
            $table->string('gioi_tinh', 20)->nullable();
            $table->string('cccd', 20)->nullable()->unique();
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('email', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('BENH_NHAN');
    }
};
