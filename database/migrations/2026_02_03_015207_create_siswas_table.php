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
        Schema::create('siswas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_anak');
            $table->enum('unit_bimba', ['De Paris', 'Inkopad 2', 'Kalisuren', 'Amarta', 'Villa Citayam', 'Puri Bukit Depok']);
            $table->foreignId('kategori_id')->constrained('kategori_spps'); // Nyambung ke harga kelas
            $table->enum('status', ['Aktif', 'Cuti'])->default('Aktif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswas');
    }
};
