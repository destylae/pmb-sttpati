<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasColumn('siswa_calons', 'jarak')) {
            // Jarak boleh desimal (contoh 3.5 km)
            DB::statement("ALTER TABLE siswa_calons MODIFY `jarak` DECIMAL(8,2) NULL");
        }
    }

    public function down()
    {
        if (Schema::hasColumn('siswa_calons', 'jarak')) {
            DB::statement("ALTER TABLE siswa_calons MODIFY `jarak` INT NULL");
        }
    }
};
