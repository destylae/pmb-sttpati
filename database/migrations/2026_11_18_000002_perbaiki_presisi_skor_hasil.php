<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom hasil.hasil sebelumnya DECIMAL(5,2) sehingga skor SAW
     * terpotong jadi 2 desimal (0.940909 -> 0.94).
     * Dinaikkan ke DECIMAL(10,6) agar presisi skor utuh.
     */
    public function up()
    {
        if (Schema::hasTable('hasil') && Schema::hasColumn('hasil', 'hasil')) {
            DB::statement("ALTER TABLE `hasil` MODIFY `hasil` DECIMAL(10,6) NULL");
        }
    }

    public function down()
    {
        if (Schema::hasTable('hasil') && Schema::hasColumn('hasil', 'hasil')) {
            DB::statement("ALTER TABLE `hasil` MODIFY `hasil` DECIMAL(5,2) NULL");
        }
    }
};
