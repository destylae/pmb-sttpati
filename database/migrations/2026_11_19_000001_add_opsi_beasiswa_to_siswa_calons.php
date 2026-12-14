<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menyimpan opsi beasiswa yang dipilih calon mahasiswa di form pendaftaran.
     */
    public function up()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            if (!Schema::hasColumn('siswa_calons', 'daftar_beasiswa')) {
                // '0' = daftar biasa, '1' = daftar beasiswa
                $table->string('daftar_beasiswa', 1)->default('0')->after('status');
            }

            if (!Schema::hasColumn('siswa_calons', 'beasiswa_pilihan')) {
                $table->string('beasiswa_pilihan')->nullable()->after('daftar_beasiswa');
            }
        });
    }

    public function down()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->dropColumn(['daftar_beasiswa', 'beasiswa_pilihan']);
        });
    }
};
