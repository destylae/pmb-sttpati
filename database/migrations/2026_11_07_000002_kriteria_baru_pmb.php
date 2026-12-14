<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa_calons', 'penghasilan_orang_tua')) {
                $table->unsignedBigInteger('penghasilan_orang_tua')->nullable()->after('nilai_rata_rata');
            }
            if (!Schema::hasColumn('siswa_calons', 'jumlah_tanggungan')) {
                $table->unsignedTinyInteger('jumlah_tanggungan')->nullable()->after('penghasilan_orang_tua');
            }
            if (!Schema::hasColumn('siswa_calons', 'penerima_kip')) {
                $table->enum('penerima_kip', ['Ya', 'Tidak'])->default('Tidak')->after('jumlah_tanggungan');
            }
        });

        // Struktur tabel normalisasi lama (nilai per-mapel) diganti jadi 5 kriteria baru
        Schema::dropIfExists('normalisasi');

        Schema::create('normalisasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_siswacalon')->nullable();
            $table->string('nisn')->nullable();
            $table->string('name')->nullable();

            // Nilai asli (matriks keputusan)
            $table->unsignedBigInteger('penghasilan_orang_tua')->nullable();
            $table->unsignedTinyInteger('jumlah_tanggungan')->nullable();
            $table->decimal('nilai_rata_rata', 8, 4)->nullable();
            $table->decimal('jarak', 8, 4)->nullable();
            $table->string('penerima_kip')->nullable();

            // Nilai ternormalisasi (r)
            $table->decimal('r_penghasilan', 10, 6)->nullable();
            $table->decimal('r_tanggungan', 10, 6)->nullable();
            $table->decimal('r_rapor', 10, 6)->nullable();
            $table->decimal('r_jarak', 10, 6)->nullable();
            $table->decimal('r_kip', 10, 6)->nullable();

            // Skor akhir SAW
            $table->decimal('hasil', 10, 6)->nullable();
            $table->timestamps();

            $table->index('id_siswacalon');
        });
    }

    public function down()
    {
        Schema::dropIfExists('normalisasi');

        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->dropColumn(['penghasilan_orang_tua', 'jumlah_tanggungan', 'penerima_kip']);
        });
    }
};
