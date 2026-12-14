<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->default('pendaftar')->after('password');
                $table->index('role');
            });
        }

        // Semua akun lama diturunkan jadi pendaftar (default aman).
        // Akses admin HANYA diberikan lewat seeder akun resmi panitia.
        DB::statement("UPDATE users SET role = 'pendaftar'");
    }

    public function down()
    {
        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropIndex(['role']);
                $table->dropColumn('role');
            });
        }
    }
};
