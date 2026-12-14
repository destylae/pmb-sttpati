<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('kriteria')) {
            Schema::create('kriteria', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('atribut');
                $table->string('bobot');
                $table->string('persentase')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('normalisasi')) {
            Schema::create('normalisasi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_siswacalon')->nullable();
                $table->string('name')->nullable();
                $table->decimal('nilai_indo', 8, 4)->nullable();
                $table->decimal('nilai_ing', 8, 4)->nullable();
                $table->decimal('nilai_mtk', 8, 4)->nullable();
                $table->decimal('nilai_ipa', 8, 4)->nullable();
                $table->decimal('jarak', 8, 4)->nullable();
                $table->decimal('hasil', 8, 4)->nullable();
                $table->timestamps();

                $table->index('id_siswacalon');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('normalisasi');
        Schema::dropIfExists('kriteria');
    }
};
