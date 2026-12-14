<?php

namespace Database\Seeders;

use App\Models\Hasilspk;
use App\Models\SiswaCalon;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DataDummySeeder extends Seeder
{
    /**
     * Data dummy pendaftar PMB dengan variasi nilai kriteria SAW beasiswa.
     *
     * Format:
     * [nama, email, hp, jk, prodi, jurusan, sekolah,
     *  penghasilan (C2), tanggungan (C3), rapor (C1),
     *  prestasi (C4 skala 1-5), desil_dtks, status]
     */
    public const PENDAFTAR = [
        ['Ahmad Fauzi Ramadhan',      'ahmad.fauzi@dummy.local',      '081200000001', 'L', 'S1 Informatika',    'IPA', 'SMA Negeri 1 Pati',    3500000, 4, 88.50, 3, 3,  'submitted'],
        ['Siti Nurhaliza Putri',      'siti.nurhaliza@dummy.local',   '081200000002', 'P', 'S1 Manajemen',      'IPS', 'SMA Negeri 2 Pati',    1500000, 2, 91.25, 4, 2,  'submitted'],
        ['Budi Santoso',              'budi.santoso@dummy.local',     '081200000003', 'L', 'S1 Teknik Elektro', 'IPA', 'SMK Negeri 1 Pati',    4500000, 5, 86.75, 5, 5,  'submitted'],
        ['Dewi Lestari Anggraini',    'dewi.lestari@dummy.local',     '081200000004', 'P', 'S1 Informatika',    'IPA', 'SMA Negeri 3 Pati',    1200000, 3, 89.00, 2, 1,  'submitted'],
        ['Rizky Maulana Akbar',       'rizky.maulana@dummy.local',    '081200000005', 'L', 'S1 Manajemen',      'IPS', 'SMA Islam Pati',       2500000, 1, 84.50, 2, 5,  'submitted'],
        ['Putri Ayu Wulandari',       'putri.ayu@dummy.local',        '081200000006', 'P', 'S1 Teknik Elektro', 'IPA', 'SMK Negeri 2 Pati',    2000000, 6, 92.00, 4, 2,  'submitted'],
        ['Andi Pratama Wijaya',       'andi.pratama@dummy.local',     '081200000007', 'L', 'S1 Informatika',    'IPA', 'SMA Negeri 1 Pati',    6000000, 2, 87.25, 5, 6,  'submitted'],
        ['Nabila Rahmawati',          'nabila.rahmawati@dummy.local', '081200000008', 'P', 'S1 Manajemen',      'IPS', 'SMA Negeri 2 Pati',    1800000, 4, 90.50, 3, 3,  'submitted'],
        ['Fajar Nugroho',             'fajar.nugroho@dummy.local',    '081200000009', 'L', 'S1 Teknik Elektro', 'IPA', 'SMK PGRI Pati',        3000000, 3, 83.75, 4, 5,  'submitted'],
        ['Intan Permatasari',         'intan.permatasari@dummy.local','081200000010', 'P', 'S1 Informatika',    'IPA', 'SMA Negeri 3 Pati',     900000, 5, 85.00, 2, 1,  'submitted'],
        ['Hendra Setiawan',           'hendra.setiawan@dummy.local',  '081200000011', 'L', 'S1 Manajemen',      'IPS', 'SMA Taman Siswa Pati', 5500000, 1, 81.50, 1, 7,  'submitted'],
        ['Maya Sari Kusuma',          'maya.sari@dummy.local',        '081200000012', 'P', 'S1 Teknik Elektro', 'IPA', 'SMK Negeri 1 Pati',    2200000, 7, 93.25, 5, 3,  'submitted'],
        ['Dimas Aryo Wibowo',         'dimas.aryo@dummy.local',       '081200000013', 'L', 'S1 Informatika',    'IPA', 'SMA Negeri 1 Pati',    2800000, 2, 79.75, 2, 5,  'submitted'],
        ['Layla Fitriani',            'layla.fitriani@dummy.local',   '081200000014', 'P', 'S1 Manajemen',      'IPS', 'SMA Negeri 2 Pati',    1400000, 6, 88.75, 3, 2,  'submitted'],
        ['Yoga Prasetyo',             'yoga.prasetyo@dummy.local',    '081200000015', 'L', 'S1 Teknik Elektro', 'IPA', 'SMK Negeri 2 Pati',    7000000, 3, 86.00, 5, 6,  'submitted'],

        // Sebagian masih draft (belum mengirim berkas)
        ['Rina Marlina',              'rina.marlina@dummy.local',     '081200000016', 'P', 'S1 Informatika',    'IPA', 'SMA Negeri 3 Pati',    2300000, 4, 82.25, 2, 5,  'draft'],
        ['Agus Firmansyah',           'agus.firmansyah@dummy.local',  '081200000017', 'L', 'S1 Manajemen',      'IPS', 'SMA Islam Pati',       1900000, 2, 80.00, 3, 3,  'draft'],
        ['Wulan Safitri',             'wulan.safitri@dummy.local',    '081200000018', 'P', 'S1 Teknik Elektro', 'IPA', 'SMK PGRI Pati',        2600000, 5, 84.00, 4, 4,  'draft'],
    ];

    public function run()
    {
        $dibuat = 0;

        foreach (self::PENDAFTAR as $d) {
            [
                $nama, $email, $hp, $jk, $prodi, $jurusan, $sekolah,
                $penghasilan, $tanggungan, $rapor, $prestasi, $desil, $status
            ] = $d;

            // Akun pendaftar (kalau belum ada)
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'     => $nama,
                    'password' => Hash::make('password123'),
                    'no_hp'    => $hp,
                    'role'     => 'pendaftar',
                ]
            );

            // Data pendaftaran
            $siswa = SiswaCalon::updateOrCreate(
                ['email' => $email],
                [
                    'user_id'               => $user->id,
                    'name'                  => $nama,
                    'nik'                   => '3318' . str_pad((string) random_int(1, 999999999999), 12, '0', STR_PAD_LEFT),
                    'no_telp'               => $hp,
                    'jenik_kelamin'         => $jk,
                    'agama'                 => 'islam',
                    'tanggal_lahir'         => '200' . random_int(4, 7) . '-0' . random_int(1, 9) . '-1' . random_int(0, 9),
                    'tempat_lahir'          => 'Pati',
                    'alamat'                => 'Jl. Dummy No. ' . random_int(1, 200) . ', Pati, Jawa Tengah',
                    'program_studi'         => $prodi,
                    'asal_sekolah'          => $sekolah,
                    'jurusan'               => $jurusan,
                    'sumber_nilai'          => 'Nilai Rapor Terakhir',
                    'status'                => $status,

                    // Kriteria SAW rekomendasi beasiswa (C1 - C4)
                    'nilai_rata_rata'       => $rapor,        // C1
                    'penghasilan_orang_tua' => $penghasilan,  // C2
                    'jumlah_tanggungan'     => $tanggungan,   // C3
                    'prestasi'              => $prestasi,     // C4
                    'desil_dtks'            => $desil,
                ]
            );

            // Baris hasil untuk dashboard & ranking
            Hasilspk::updateOrCreate(
                ['id_siswacalon' => $siswa->id],
                ['status' => 'Diproses']
            );

            $dibuat++;
        }

        $this->command->info("Data dummy: {$dibuat} pendaftar diproses (+ akun login).");
        $this->command->info('Password semua akun dummy: password123');

        // Hitung ulang SAW setelah data dummy masuk
        app(\App\Services\SawService::class)->hitungSemua();
    }
}
