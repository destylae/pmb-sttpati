<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beasiswa extends Model
{
    use HasFactory;

    protected $table = 'beasiswas';
    protected $guarded = ['id'];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function kriterias()
    {
        return $this->hasMany(BeasiswaKriteria::class);
    }

    /**
     * Bobot kriteria dalam bentuk [kode_kriteria => bobot].
     */
    public function bobotMap(): array
    {
        return $this->kriterias->pluck('bobot', 'kode_kriteria')
            ->map(fn ($b) => (float) $b)
            ->all();
    }

    /**
     * Total bobot seluruh kriteria (idealnya 1.00).
     */
    public function totalBobot(): float
    {
        return (float) $this->kriterias->sum('bobot');
    }

    /**
     * Syarat mutlak dalam bentuk teks yang mudah dibaca.
     */
    public function teksSyarat(): ?string
    {
        $syarat = [];

        if ($this->syarat_desil_max !== null) {
            $syarat[] = 'Desil DTKS &le; ' . $this->syarat_desil_max;
        }

        if ($this->syarat_prodi) {
            $syarat[] = 'Prodi ' . $this->syarat_prodi;
        }

        return $syarat ? implode(' &middot; ', $syarat) : null;
    }
}
