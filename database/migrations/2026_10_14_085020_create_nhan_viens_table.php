
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('NHAN_VIEN', function (Blueprint $table) {
            $table->string('ma_nv', 20)->primary();

            $table->string('ma_tk', 20)->unique();
            $table->foreign('ma_tk')
                  ->references('ma_tk')
                  ->on('tai_khoan')
                  ->cascadeOnDelete();

            $table->string('ho_ten', 100);
            $table->string('so_dien_thoai', 20)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('NHAN_VIEN');
    }
};
