<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * REFACTOR: sistem rekomendasi berbasis SAW berpindah dari
 * "rekomendasi Program Studi" menjadi "rekomendasi BEASISWA".
 *
 * Kriteria baru (C1 - C4):
 *   C1 Rata-rata Nilai Rapor      (Benefit)
 *   C2 Penghasilan Orang Tua      (Cost)
 *   C3 Jumlah Tanggungan Keluarga (Benefit)
 *   C4 Prestasi (skala 1-5)       (Benefit)
 */
return new class extends Migration
{
    public function up()
    {
        /* ---------------------------------------------------------
         | 1. Bersihkan peninggalan fitur rekomendasi PRODI
         * --------------------------------------------------------- */
        Schema::dropIfExists('prodi_kriterias');
        Schema::dropIfExists('prodis');

        $kolomProdi = ['prodi_rekomendasi', 'skor_rekomendasi', 'nilai_mtk', 'nilai_ipa', 'nilai_indo', 'nilai_ing'];

        foreach ($kolomProdi as $kolom) {
            if (Schema::hasColumn('siswa_calons', $kolom)) {
                DB::statement("ALTER TABLE siswa_calons DROP COLUMN `{$kolom}`");
            }
        }

        /* ---------------------------------------------------------
         | 2. Kolom baru untuk kriteria beasiswa
         * --------------------------------------------------------- */
        Schema::table('siswa_calons', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa_calons', 'prestasi')) {
                // Skala 1-5
                $table->unsignedTinyInteger('prestasi')->nullable()->after('nilai_rata_rata');
            }

            if (!Schema::hasColumn('siswa_calons', 'desil_dtks')) {
                // Desil kesejahteraan DTKS (1-10), syarat mutlak Beasiswa KIP <= 4
                $table->unsignedTinyInteger('desil_dtks')->nullable()->after('penerima_kip');
            }

            if (!Schema::hasColumn('siswa_calons', 'beasiswa_rekomendasi')) {
                $table->string('beasiswa_rekomendasi')->nullable()->after('program_studi');
            }

            if (!Schema::hasColumn('siswa_calons', 'skor_beasiswa')) {
                $table->decimal('skor_beasiswa', 10, 6)->nullable()->after('beasiswa_rekomendasi');
            }
        });

        /* ---------------------------------------------------------
         | 3. Master beasiswa + bobot kriteria per beasiswa
         * --------------------------------------------------------- */
        if (!Schema::hasTable('beasiswas')) {
            Schema::create('beasiswas', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->text('deskripsi')->nullable();
                $table->boolean('aktif')->default(true);

                // Syarat mutlak (opsional)
                $table->string('syarat_prodi')->nullable();      // contoh: "S1 Teknik Elektro"
                $table->unsignedTinyInteger('syarat_desil_max')->nullable(); // contoh: 4

                $table->timestamps();
            });
        }

        if (!Schema::hasTable('beasiswa_kriterias')) {
            Schema::create('beasiswa_kriterias', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('beasiswa_id');
                $table->string('kode_kriteria');
                $table->decimal('bobot', 6, 4);
                $table->timestamps();

                $table->unique(['beasiswa_id', 'kode_kriteria']);
                $table->index('beasiswa_id');
            });
        }

        /* ---------------------------------------------------------
         | 4. Rombak tabel normalisasi ke C1 - C4
         * --------------------------------------------------------- */
        Schema::dropIfExists('normalisasi');

        Schema::create('normalisasi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_siswacalon')->nullable();
            $table->string('nisn')->nullable();
            $table->string('name')->nullable();

            // Nilai asli (matriks keputusan C1-C4)
            $table->decimal('nilai_c1', 10, 2)->nullable();  // rata-rata rapor
            $table->unsignedBigInteger('nilai_c2')->nullable(); // penghasilan
            $table->unsignedTinyInteger('nilai_c3')->nullable(); // tanggungan
            $table->unsignedTinyInteger('nilai_c4')->nullable(); // prestasi

            // Nilai ternormalisasi (r)
            $table->decimal('r_c1', 10, 6)->nullable();
            $table->decimal('r_c2', 10, 6)->nullable();
            $table->decimal('r_c3', 10, 6)->nullable();
            $table->decimal('r_c4', 10, 6)->nullable();

            // Hasil akhir
            $table->string('beasiswa_terbaik')->nullable();
            $table->decimal('hasil', 10, 6)->nullable();

            $table->timestamps();

            $table->index('id_siswacalon');
        });

        /* ---------------------------------------------------------
         | 5. Kosongkan kriteria lama (akan diisi ulang oleh seeder)
         * --------------------------------------------------------- */
        DB::table('kriteria')->delete();
    }

    public function down()
    {
        Schema::dropIfExists('beasiswa_kriterias');
        Schema::dropIfExists('beasiswas');
        Schema::dropIfExists('normalisasi');

        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->dropColumn(['prestasi', 'desil_dtks', 'beasiswa_rekomendasi', 'skor_beasiswa']);
        });
    }
};
