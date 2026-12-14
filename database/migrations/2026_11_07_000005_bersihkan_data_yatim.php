<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bersihkan baris yatim (yatim = menunjuk id_siswacalon yang sudah tidak ada).
     * Baris seperti ini membuat relasi siswacalon bernilai null dan view admin crash.
     */
    public function up()
    {
        if (Schema::hasTable('hasil')) {
            DB::statement("DELETE h FROM hasil h
                LEFT JOIN siswa_calons s ON s.id = h.id_siswacalon
                WHERE s.id IS NULL");
        }

        if (Schema::hasTable('normalisasi')) {
            DB::statement("DELETE n FROM normalisasi n
                LEFT JOIN siswa_calons s ON s.id = n.id_siswacalon
                WHERE s.id IS NULL");
        }
    }

    public function down()
    {
        // Pembersihan data tidak perlu dibalik
    }
};
