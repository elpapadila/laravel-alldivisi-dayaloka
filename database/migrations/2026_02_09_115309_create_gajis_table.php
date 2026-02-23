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
        Schema::create('gajis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_karyawan');
            $table->string('jabatan');
            $table->string('periode');
            $table->integer('hari_kerja')->default(22);
            // Penghasilan
            $table->integer('gaji_pokok')->default(0);
            $table->integer('makan')->default(0);
            $table->integer('private')->default(0);
            $table->integer('keaktifan')->default(0);
            // Potongan
            $table->integer('pot_pertanggungan')->default(50000);
            $table->integer('pot_payroll')->default(2500);
            $table->integer('hari_tidak_hadir')->default(0);
            $table->integer('pot_kehadiran')->default(0);
            $table->integer('pot_keterlambatan')->default(0);
            $table->integer('pot_kasbon')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gajis');
    }
};
