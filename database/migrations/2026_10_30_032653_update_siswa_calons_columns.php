<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->string('nik', 16)->nullable()->after('name');
            $table->string('program_studi')->nullable();
            $table->string('sumber_nilai')->nullable();
            $table->decimal('nilai_rata_rata', 5, 2)->nullable();
            $table->string('foto')->nullable();
            $table->string('ijazah')->nullable();
            $table->string('kk')->nullable(); // Sesuai nama input di form Anda
        });
    }

    public function down()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->dropColumn(['nik', 'program_studi', 'sumber_nilai', 'nilai_rata_rata', 'foto', 'ijazah', 'kk']);
        });
    }
};