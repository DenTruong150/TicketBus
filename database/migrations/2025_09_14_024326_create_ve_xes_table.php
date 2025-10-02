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
        Schema::create('ve_xes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chuyen_xe_id')->constrained()->onDelete('cascade');
            $table->string('ten_khach_hang');
            $table->string('so_dien_thoai');
            $table->integer('so_luong_ve');
            $table->decimal('tong_tien', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ve_xes');
    }
};
