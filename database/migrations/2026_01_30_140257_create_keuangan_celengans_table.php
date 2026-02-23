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
        Schema::create('keuangan_celengans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('majelis_id')->constrained('majelis'); // Supaya tahu ini dari majelis mana
            $table->date('tanggal_tukar');
            $table->integer('jumlah_celengan');  // Jumlah celengan saat sosialisasi
            $table->integer('terambil');     // Berapa celengan yang diambil isinya
            $table->integer('baru');         // Berapa celengan kosong yang baru dititip
            $table->integer('sisa');         // Sisa celengan lama yang belum terambil
            $table->integer('total_sebar');  // Keseluruhan celengan yang ada di sana sekarang (sisa + baru)
            $table->bigInteger('nominal'); // "Current": Total uang rupiah yang didapat
            $table->enum('status_kerjasama', ['Lanjut', 'Tidak Lanjut'])->default('Lanjut');
            $table->string('foto')->nullable();
            $table->text('catatan')->nullable(); // Untuk alasan kenapa berhenti
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keuangan_celengans');
    }
};
