<?php

namespace Database\Seeders;

use App\Models\Beasiswa;
use App\Models\BeasiswaKriteria;
use Illuminate\Database\Seeder;

class BeasiswaSeeder extends Seeder
{
    /**
     * Daftar beasiswa + bobot kriteria SAW (total tiap beasiswa = 1.00).
     *
     * Atribut kriteria (global):
     *   C1 Benefit | C2 Cost | C3 Benefit | C4 Benefit
     *
     * Syarat mutlak:
     *   - KIP     : desil DTKS <= 4
     *   - Elektro : prodi S1 Teknik Elektro
     */
    public const BEASISWA = [
        [
            'kode'       => 'snbp',
            'nama'       => 'Beasiswa SNBP',
            'deskripsi'  => 'Bagi siswa yang pernah mengikuti seleksi SNBP (Seleksi Nasional Berbasis Prestasi).',
            'bobot'      => ['C1' => 0.40, 'C2' => 0.20, 'C3' => 0.15, 'C4' => 0.25],
            'syarat_prodi'      => null,
            'syarat_desil_max'  => null,
        ],
        [
            'kode'       => 'prestasi',
            'nama'       => 'Beasiswa Prestasi',
            'deskripsi'  => 'Untuk prestasi tingkat kabupaten/provinsi/nasional, pengurus organisasi minimal 1 tahun, atau hafidz minimal 10 juz.',
            'bobot'      => ['C1' => 0.30, 'C2' => 0.10, 'C3' => 0.10, 'C4' => 0.50],
            'syarat_prodi'      => null,
            'syarat_desil_max'  => null,
        ],
        [
            'kode'       => 'subsidi',
            'nama'       => 'Beasiswa Subsidi Pendidikan',
            'deskripsi'  => 'Bantuan biaya pendidikan hingga 50% sampai lulus, diprioritaskan bagi keluarga kurang mampu.',
            'bobot'      => ['C1' => 0.20, 'C2' => 0.40, 'C3' => 0.30, 'C4' => 0.10],
            'syarat_prodi'      => null,
            'syarat_desil_max'  => null,
        ],
        [
            'kode'       => 'kip',
            'nama'       => 'Beasiswa KIP',
            'deskripsi'  => 'Beasiswa penuh 100% plus uang saku. Syarat mutlak: terdaftar DTKS dengan desil <= 4.',
            'bobot'      => ['C1' => 0.20, 'C2' => 0.40, 'C3' => 0.30, 'C4' => 0.10],
            'syarat_prodi'      => null,
            'syarat_desil_max'  => 4,
        ],
        [
            'kode'       => 'elektro',
            'nama'       => 'Beasiswa Elektro',
            'deskripsi'  => 'Beasiswa khusus mahasiswa Program Studi S1 Teknik Elektro sampai lulus.',
            'bobot'      => ['C1' => 0.50, 'C2' => 0.20, 'C3' => 0.15, 'C4' => 0.15],
            'syarat_prodi'      => 'S1 Teknik Elektro',
            'syarat_desil_max'  => null,
        ],
    ];

    public function run()
    {
        // Hapus beasiswa yang tidak ada di daftar (beserta bobotnya)
        $kodes = array_column(self::BEASISWA, 'kode');
        $hapus = Beasiswa::whereNotIn('kode', $kodes)->get();

        foreach ($hapus as $b) {
            $b->kriterias()->delete();
            $b->delete();
        }

        foreach (self::BEASISWA as $data) {
            $beasiswa = Beasiswa::updateOrCreate(
                ['kode' => $data['kode']],
                [
                    'nama'             => $data['nama'],
                    'deskripsi'        => $data['deskripsi'],
                    'aktif'            => true,
                    'syarat_prodi'     => $data['syarat_prodi'],
                    'syarat_desil_max' => $data['syarat_desil_max'],
                ]
            );

            foreach ($data['bobot'] as $kode => $bobot) {
                BeasiswaKriteria::updateOrCreate(
                    ['beasiswa_id' => $beasiswa->id, 'kode_kriteria' => $kode],
                    ['bobot' => $bobot]
                );
            }
        }

        $this->command->info('Data beasiswa & bobot kriteria tersimpan: ' . count(self::BEASISWA) . ' beasiswa.');
    }
}
