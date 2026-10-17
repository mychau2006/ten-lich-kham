
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('PHONG_KHAM', function (Blueprint $table) {
            $table->string('ma_phong', 20)->primary();
            $table->string('ten_phong', 100)->unique();
            $table->text('mo_ta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('PHONG_KHAM');
    }
};
