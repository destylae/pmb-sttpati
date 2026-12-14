<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            // Menambahkan kolom untuk pembayaran
            $table->date('tanggal_pembayaran')->nullable()->after('status');
            $table->integer('nominal_pembayaran')->nullable()->after('tanggal_pembayaran');
            $table->string('file_bukti_bayar')->nullable()->after('nominal_pembayaran');
            $table->string('status_pembayaran')->default('Belum Bayar')->after('file_bukti_bayar');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('siswa_calons', function (Blueprint $table) {
            // Menghapus kolom jika migration di-rollback
            $table->dropColumn(['tanggal_pembayaran', 'nominal_pembayaran', 'file_bukti_bayar', 'status_pembayaran']);
        });
    }
};