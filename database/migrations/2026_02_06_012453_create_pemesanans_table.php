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
        Schema::create('pemesanans', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_pesan');
            $table->string('nama_unit');
            $table->enum('status', ['Belum', 'Proses', 'Selesai'])->default('Belum');
            $table->date('tgl_pengambilan')->nullable(); // Status: Diambil
            $table->date('tgl_pembayaran')->nullable();  // Status: Dibayar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanans');
    }
};
