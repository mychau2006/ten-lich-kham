
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('TAI_KHOAN', function (Blueprint $table) {
            $table->string('ma_tk', 20)->primary();
            $table->string('email', 255)->unique();
            $table->string('mat_khau', 255);
            $table->string('vai_tro', 30);
            $table->string('trang_thai', 30);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('TAI_KHOAN');
    }
};
