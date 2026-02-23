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
        Schema::table('gajis', function (Blueprint $table) {
            $table->integer('transport')->default(0)->after('makan');
            $table->integer('tunjangan_jabatan')->default(0)->after('transport');
            $table->integer('mengajar_rtq')->default(0)->after('tunjangan_jabatan');
            $table->integer('kursus')->default(0)->after('mengajar_rtq');
            $table->integer('menit_lambat')->nullable()->after('pot_kehadiran');
            $table->integer('sp_level')->default(0)->after('pot_keterlambatan');
            $table->integer('pot_sp')->default(0)->after('sp_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gajis', function (Blueprint $table) {
            //
        });
    }
};
