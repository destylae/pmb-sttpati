<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('siswa_calons') && Schema::hasColumn('siswa_calons', 'jenik_kelamin')) {
            DB::statement("ALTER TABLE siswa_calons MODIFY `jenik_kelamin` ENUM('L','P') NULL DEFAULT NULL");
        }

        if (!Schema::hasTable('hasil')) {
            Schema::create('hasil', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_siswacalon');
                $table->decimal('hasil', 5, 2)->nullable();
                $table->string('status')->default('Diproses');
                $table->timestamps();

                $table->index('id_siswacalon');
            });
        }

        DB::statement("INSERT INTO hasil (id_siswacalon, hasil, status, created_at, updated_at)
            SELECT s.id, NULL, 'Diproses', NOW(), NOW()
            FROM siswa_calons s
            LEFT JOIN hasil h ON h.id_siswacalon = s.id
            WHERE h.id IS NULL");
    }

    public function down()
    {
        Schema::dropIfExists('hasil');
    }
};
