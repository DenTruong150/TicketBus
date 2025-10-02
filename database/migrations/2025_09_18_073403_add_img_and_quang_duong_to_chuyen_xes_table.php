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
        Schema::table('chuyen_xes', function (Blueprint $table) {
            $table->string('img')->nullable()->after('diem_den');
            $table->string('quang_duong')->nullable()->after('thoi_gian_khoi_hanh');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chuyen_xes', function (Blueprint $table) {
            $table->dropColumn('img');
            $table->dropColumn('quang_duong');
        });
    }
};
