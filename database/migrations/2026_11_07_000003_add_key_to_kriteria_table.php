<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('kriteria', 'kode_kriteria')) {
            Schema::table('kriteria', function (Blueprint $table) {
                $table->string('kode_kriteria')->nullable()->after('id');
            });
        }

        if (!Schema::hasColumn('kriteria', 'satuan')) {
            Schema::table('kriteria', function (Blueprint $table) {
                $table->string('satuan')->nullable()->after('persentase');
            });
        }

        if (!Schema::hasColumn('kriteria', 'keterangan')) {
            Schema::table('kriteria', function (Blueprint $table) {
                $table->string('keterangan')->nullable()->after('satuan');
            });
        }
    }

    public function down()
    {
        // Kolom fungsional, tidak dihapus saat rollback agar data kriteria tetap aman
    }
};
