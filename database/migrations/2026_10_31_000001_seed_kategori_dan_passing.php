<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('categories') && !Schema::hasTable('passingscore')) {
            Schema::create('categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('bobot');
                $table->enum('atribut', ['Cost', 'Benefit']);
                $table->timestamps();
            });

            Schema::create('passingscore', function (Blueprint $table) {
                $table->id();
                $table->string('nama');
                $table->string('nilai');
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('passingscore');
        Schema::dropIfExists('categories');
    }
};
