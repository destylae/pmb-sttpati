<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Models\PassingScore;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    /**
     * Kriteria SAW untuk REKOMENDASI BEASISWA.
     *
     * Atribut tiap kriteria bersifat global (sama untuk semua beasiswa):
     *   C1 Rapor          -> Benefit
     *   C2 Penghasilan    -> Cost
     *   C3 Tanggungan     -> Benefit
     *   C4 Prestasi       -> Benefit
     *
     * Bobot TIDAK disimpan di sini karena bobot berbeda per beasiswa
     * (lihat BeasiswaSeeder / tabel beasiswa_kriterias).
     */
    public const KRITERIA = [
        [
            'kode'       => 'C1',
            'name'       => 'C1 - Rata-rata Nilai Rapor',
            'atribut'    => 'Benefit',
            'satuan'     => 'Angka 0-100',
            'keterangan' => 'Semakin tinggi nilai rapor, semakin baik.',
        ],
        [
            'kode'       => 'C2',
            'name'       => 'C2 - Penghasilan Orang Tua',
            'atribut'    => 'Cost',
            'satuan'     => 'Rupiah per bulan',
            'keterangan' => 'Semakin kecil penghasilan, semakin diprioritaskan.',
        ],
        [
            'kode'       => 'C3',
            'name'       => 'C3 - Jumlah Tanggungan Keluarga',
            'atribut'    => 'Benefit',
            'satuan'     => 'Orang (angka bulat)',
            'keterangan' => 'Semakin banyak tanggungan, semakin diprioritaskan.',
        ],
        [
            'kode'       => 'C4',
            'name'       => 'C4 - Prestasi',
            'atribut'    => 'Benefit',
            'satuan'     => 'Skala 1-5',
            'keterangan' => '1 Tidak ada, 2 Kabupaten/Organisasi, 3 Provinsi, 4 Nasional/Tahfidz 10 Juz, 5 Internasional/Tahfidz 30 Juz.',
        ],
    ];

    public function run()
    {
        // Bersihkan kriteria lama (kriteria nilai mapel / prodi)
        Kriteria::query()->delete();

        foreach (self::KRITERIA as $k) {
            Kriteria::updateOrCreate(
                ['kode_kriteria' => $k['kode']],
                [
                    'name'       => $k['name'],
                    'atribut'    => $k['atribut'],
                    'bobot'      => '0',
                    'persentase' => '-',
                    'satuan'     => $k['satuan'],
                    'keterangan' => $k['keterangan'],
                ]
            );
        }

        if (PassingScore::count() === 0) {
            PassingScore::create(['nama' => 'nilai minimal', 'nilai' => '0.5']);
        }

        $this->command->info('Kriteria SAW rekomendasi beasiswa tersimpan: ' . count(self::KRITERIA) . ' kriteria (C1-C4).');
    }
}
