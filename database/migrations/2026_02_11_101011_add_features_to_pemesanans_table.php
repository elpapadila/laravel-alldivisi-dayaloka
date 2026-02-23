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
        Schema::table('pemesanans', function (Blueprint $table) {
        $table->string('tipe_unit')->default('lama')->after('nama_unit');
        $table->string('paket')->nullable()->after('tipe_unit'); // Reguler, Premium, VVIP
        $table->string('foto')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
        $table->dropColumn(['tipe_unit', 'paket', 'foto']);
        });
    }
};
