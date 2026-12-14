<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // 1. Nilai per mata pelajaran untuk analisis kecocokan prodi
        Schema::table('siswa_calons', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa_calons', 'nilai_mtk')) {
                $table->decimal('nilai_mtk', 5, 2)->nullable()->after('nilai_rata_rata');
            }
            if (!Schema::hasColumn('siswa_calons', 'nilai_ipa')) {
                $table->decimal('nilai_ipa', 5, 2)->nullable()->after('nilai_mtk');
            }
            if (!Schema::hasColumn('siswa_calons', 'nilai_indo')) {
                $table->decimal('nilai_indo', 5, 2)->nullable()->after('nilai_ipa');
            }
            if (!Schema::hasColumn('siswa_calons', 'nilai_ing')) {
                $table->decimal('nilai_ing', 5, 2)->nullable()->after('nilai_indo');
            }
            if (!Schema::hasColumn('siswa_calons', 'prodi_rekomendasi')) {
                $table->string('prodi_rekomendasi')->nullable()->after('program_studi');
            }
            if (!Schema::hasColumn('siswa_calons', 'skor_rekomendasi')) {
                $table->decimal('skor_rekomendasi', 8, 6)->nullable()->after('prodi_rekomendasi');
            }
        });

        // 2. Daftar program studi
        if (!Schema::hasTable('prodis')) {
            Schema::create('prodis', function (Blueprint $table) {
                $table->id();
                $table->string('kode')->unique();
                $table->string('nama');
                $table->text('deskripsi')->nullable();
                $table->boolean('aktif')->default(true);
                $table->timestamps();
            });
        }

        // 3. Bobot kriteria per prodi (matriks keputusan SAW rekomendasi)
        if (!Schema::hasTable('prodi_kriterias')) {
            Schema::create('prodi_kriterias', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('prodi_id');
                $table->string('kode_kriteria');
                $table->decimal('bobot', 6, 4);
                $table->timestamps();

                $table->unique(['prodi_id', 'kode_kriteria']);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('prodi_kriterias');
        Schema::dropIfExists('prodis');

        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->dropColumn(['nilai_mtk', 'nilai_ipa', 'nilai_indo', 'nilai_ing', 'prodi_rekomendasi', 'skor_rekomendasi']);
        });
    }
};
