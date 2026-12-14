<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('siswa_calons') && !Schema::hasColumn('siswa_calons', 'user_id')) {
            Schema::table('siswa_calons', function (Blueprint $table) {
                $table->unsignedBigInteger('user_id')->nullable()->after('id');
                $table->index('user_id');
            });
        }

        // Hubungkan data lama ke akun yang emailnya cocok
        DB::statement("UPDATE siswa_calons s
            JOIN users u ON u.email = s.email
            SET s.user_id = u.id
            WHERE s.user_id IS NULL");
    }

    public function down()
    {
        if (Schema::hasColumn('siswa_calons', 'user_id')) {
            Schema::table('siswa_calons', function (Blueprint $table) {
                $table->dropIndex(['user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
