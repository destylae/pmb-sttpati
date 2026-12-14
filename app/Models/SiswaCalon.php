<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SiswaCalon extends Model
{
    use HasFactory;
    protected $guarded = ['id'];

    /**
     * Hapus turunan (hasil & normalisasi) otomatis saat pendaftar dihapus,
     * supaya tidak ada baris yatim yang membuat halaman admin error.
     */
    protected static function booted(): void
    {
        static::deleting(function (SiswaCalon $siswa) {
            $siswa->hasil()->delete();
            Normalisasi::where('id_siswacalon', $siswa->id)->delete();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function hasil()
    {
        return $this->hasOne(Hasilspk::class, 'id_siswacalon');
    }

    public function normalisasi()
    {
        return $this->hasOne(Normalisasi::class, 'id_siswacalon');
    }
}
