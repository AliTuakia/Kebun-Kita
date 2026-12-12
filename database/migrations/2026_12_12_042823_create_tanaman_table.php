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
        Schema::create('tanaman', function (Blueprint $table) {
            $table->id('id_tanaman');
            $table->string('gambar');
            $table->string('nama_tanaman', 100);
            $table->string('jenis', 50);
            $table->unsignedSmallInteger('umur');
            $table->string('lokasi_penanaman', 150);
            $table->string('jenis_perawatan', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tanaman');
    }
};
