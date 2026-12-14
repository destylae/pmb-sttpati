<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun admin & panitia (idempoten via updateOrCreate)
        $this->call([
            AdminSeeder::class,
        ]);

        // 2. Kriteria SAW (C1-C4) & passing score (idempoten)
        $this->call([
            KriteriaSeeder::class,
        ]);

        // 3. Beasiswa + bobot kriteria per beasiswa (idempoten)
        $this->call([
            BeasiswaSeeder::class,
        ]);

        // 4. Kategori legacy (kalau masih dipakai di form pendaftaran lama)
        $categories = [
            ['name' => 'Jarak',            'atribut' => 'Cost',    'bobot' => '0.5'],
            ['name' => 'Nilai Indonesia',  'atribut' => 'Benefit', 'bobot' => '0.5'],
            ['name' => 'Nilai Inggris',    'atribut' => 'Benefit', 'bobot' => '0.5'],
            ['name' => 'Nilai MTK',        'atribut' => 'Benefit', 'bobot' => '0.5'],
            ['name' => 'Nilai IPA',        'atribut' => 'Benefit', 'bobot' => '0.5'],
        ];

        foreach ($categories as $ktg) {
            Category::updateOrCreate(
                ['name' => $ktg['name']],
                [
                    'atribut' => $ktg['atribut'],
                    'bobot'   => $ktg['bobot'],
                ]
            );
        }

        // 5. Data dummy pendaftar (OPSIONAL - jangan diaktifkan di production)
        // $this->call([
        //     DataDummySeeder::class,
        // ]);
    }
}