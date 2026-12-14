<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        // Daftar kolom yang tipenya VARCHAR (teks)
        $kolomVarchar = [
            'name', 'nisn', 'no_telp', 'agama', 'tempat_lahir', 
            'asal_sekolah', 'jurusan', 'jk', 'alamat', 'email',
            // Tambahkan kolom nilai jika tipenya varchar
            'nilai_indo', 'nilai_ipa', 'nilai_mtk', 'nilai_ing'
        ];

        foreach ($kolomVarchar as $kolom) {
            // Cek dulu apakah kolomnya ada di database, jika ada baru diubah
            if (Schema::hasColumn('siswa_calons', $kolom)) {
                DB::statement("ALTER TABLE siswa_calons MODIFY `{$kolom}` VARCHAR(255) NULL");
            }
        }

        // Kolom tanggal_lahir biasanya bertipe DATE
        if (Schema::hasColumn('siswa_calons', 'tanggal_lahir')) {
            DB::statement("ALTER TABLE siswa_calons MODIFY `tanggal_lahir` DATE NULL");
        }

        // Kolom jarak dan nilai biasanya bertipe angka (INT/DECIMAL)
        if (Schema::hasColumn('siswa_calons', 'jarak')) {
            DB::statement("ALTER TABLE siswa_calons MODIFY `jarak` INT NULL");
        }
    }

    public function down()
    {
        // Biarkan kosong, kita tidak perlu mengembalikan ke semula
    }
};