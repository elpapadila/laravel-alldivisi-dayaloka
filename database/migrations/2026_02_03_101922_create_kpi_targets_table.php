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
        Schema::create('kpi_targets', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel users (siapa marketingnya)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');

            $table->unsignedBigInteger('user_id');
            $table->integer('bulan');
            $table->integer('tahun');

            // Kolom Marketing - Pastikan disetel nullable() agar divisi lain bisa simpan data
            $table->integer('target_sosialisasi')->nullable();
            $table->integer('target_celengan')->nullable();
            $table->bigInteger('target_nominal')->nullable();

            // Kolom Penugasan Divisi Lain - Tambahan baru
            $table->text('detail_tugas')->nullable();
            $table->date('tgl_diberi_tugas')->nullable();
            $table->date('deadline_tugas')->nullable();
            $table->date('tgl_selesai')->nullable();
            $table->string('status_tugas', 50)->nullable()->default('Belum');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kpi_targets');
    }
};
