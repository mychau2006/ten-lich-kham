
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('THUOC', function (Blueprint $table) {
            $table->string('ma_thuoc', 20)->primary();
            $table->string('ten_thuoc', 150)->unique();
            $table->string('don_vi', 50);
            $table->text('mo_ta')->nullable();
            $table->string('trang_thai', 20)->default('con_dung');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('THUOC');
    }
};
