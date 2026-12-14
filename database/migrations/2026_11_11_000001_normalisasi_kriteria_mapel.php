<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Struktur tabel normalisasi disesuaikan dengan kriteria baru:
     * nilai mata pelajaran (Matematika, IPA, B. Indonesia, B. Inggris).
     */
    public function up()
    {
        Schema::dropIfExists('normalisasi');

        Schema::create('normalisasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_siswacalon')->nullable();
            $table->string('nisn')->nullable();
            $table->string('name')->nullable();

            // Nilai asli (matriks keputusan)
            $table->decimal('nilai_mtk', 6, 2)->nullable();
            $table->decimal('nilai_ipa', 6, 2)->nullable();
            $table->decimal('nilai_indo', 6, 2)->nullable();
            $table->decimal('nilai_ing', 6, 2)->nullable();

            // Nilai ternormalisasi (r = nilai / max)
            $table->decimal('r_mtk', 10, 6)->nullable();
            $table->decimal('r_ipa', 10, 6)->nullable();
            $table->decimal('r_indo', 10, 6)->nullable();
            $table->decimal('r_ing', 10, 6)->nullable();

            // Skor akhir SAW
            $table->decimal('hasil', 10, 6)->nullable();
            $table->timestamps();

            $table->index('id_siswacalon');
        });
    }

    public function down()
    {
        Schema::dropIfExists('normalisasi');
    }
};
