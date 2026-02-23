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
        Schema::create('majelis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_majelis');
            $table->text('alamat');
            $table->string('ketua_majelis');
            $table->string('jadwal_talim');
            $table->string('jadwal_sosialisasi');
            $table->string('maps')->nullable(); // nullable berarti boleh kosong
            $table->string('status'); // misal: "Sudah Dikunjungi", "Rencana", dll
            $table->bigInteger('jumlah_donasi')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('majelis');
    }
};
