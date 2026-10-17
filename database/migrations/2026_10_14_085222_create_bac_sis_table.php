
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('BAC_SI', function (Blueprint $table) {
            $table->string('ma_bs', 20)->primary();

            $table->string('ma_nv', 20)->unique();
            $table->foreign('ma_nv')
                  ->references('ma_nv')
                  ->on('NHAN_VIEN')
                  ->cascadeOnDelete();

            $table->string('ma_ck', 20);
            $table->foreign('ma_ck')
                  ->references('ma_ck')
                  ->on('CHUYEN_KHOA');

            $table->string('hoc_vi', 50)->nullable();
            $table->text('mo_ta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('BAC_SI');
    }
};
