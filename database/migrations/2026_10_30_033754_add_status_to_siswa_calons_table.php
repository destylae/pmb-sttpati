<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            // Menambahkan kolom status dengan default 'draft'
            $table->string('status')->default('draft'); 
        });
    }

    public function down()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};