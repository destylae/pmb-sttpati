<?php

namespace App\Services;

use App\Models\Hasilspk;
use App\Models\Normalisasi;
use App\Models\SiswaCalon;
use Illuminate\Support\Facades\DB;

/**
 * Mesin perhitungan Simple Additive Weighting (SAW) — bagian normalisasi.
 *
 * Kriteria (C1 - C4):
 *   C1 Rata-rata Nilai Rapor       -> Benefit
 *   C2 Penghasilan Orang Tua       -> Cost
 *   C3 Jumlah Tanggungan Keluarga  -> Benefit
 *   C4 Prestasi (skala 1-5)        -> Benefit
 *
 * Rumus normalisasi:
 *   Benefit : r = nilai / max(nilai)
 *   Cost    : r = min(nilai) / nilai
 *
 * Nilai normalisasi (r) dipakai oleh BeasiswaRecommenderService untuk
 * menghitung skor tiap beasiswa sesuai bobotnya masing-masing.
 */
class SawService
{
    /**
     * Definisi kriteria: label, kolom di tabel siswa_calons, dan atribut.
     */
    public const KRITERIA = [
        'C1' => [
            'label'   => 'Rata-rata Nilai Rapor',
            'kolom'   => 'nilai_rata_rata',
            'atribut' => 'Benefit',
        ],
        'C2' => [
            'label'   => 'Penghasilan Orang Tua',
            'kolom'   => 'penghasilan_orang_tua',
            'atribut' => 'Cost',
        ],
        'C3' => [
            'label'   => 'Jumlah Tanggungan Keluarga',
            'kolom'   => 'jumlah_tanggungan',
            'atribut' => 'Benefit',
        ],
        'C4' => [
            'label'   => 'Prestasi',
            'kolom'   => 'prestasi',
            'atribut' => 'Benefit',
        ],
    ];

    /**
     * Pembagi cadangan bila belum ada data pendaftar sama sekali.
     */
    public const PEMBAGI_DEFAULT = [
        'C1' => 100.0,     // nilai rapor maksimal
        'C2' => 500000.0,  // penghasilan terendah sebagai acuan
        'C3' => 5.0,       // tanggungan maksimal
        'C4' => 5.0,       // skala prestasi maksimal
    ];

    /**
     * Daftar kode kriteria.
     */
    public static function kodeKriteria(): array
    {
        return array_keys(self::KRITERIA);
    }

    /**
     * Ambil nilai mentah C1-C4 dari seorang pendaftar.
     */
    public function nilaiMentah(SiswaCalon $siswa): array
    {
        $nilai = [];

        foreach (self::KRITERIA as $kode => $meta) {
            $nilai[$kode] = $siswa->{$meta['kolom']};
        }

        return $nilai;
    }

    /**
     * Apakah keempat nilai kriteria sudah terisi.
     */
    public function lengkap(array $nilai): bool
    {
        foreach (self::kodeKriteria() as $kode) {
            if (!isset($nilai[$kode]) || $nilai[$kode] === null || $nilai[$kode] === '') {
                return false;
            }
        }

        return true;
    }

    /**
     * Pembagi normalisasi: min untuk Cost, max untuk Benefit,
     * dihitung dari seluruh pendaftar.
     */
    public function pembagi(): array
    {
        $siswas  = SiswaCalon::all();
        $pembagi = [];

        foreach (self::KRITERIA as $kode => $meta) {
            $nilai = $siswas->pluck($meta['kolom'])
                ->filter(fn ($v) => $v !== null && $v !== '');

            if ($nilai->isEmpty()) {
                $pembagi[$kode] = self::PEMBAGI_DEFAULT[$kode];
                continue;
            }

            $pembagi[$kode] = strtolower($meta['atribut']) === 'cost'
                ? (float) $nilai->min()
                : (float) $nilai->max();

            if ($pembagi[$kode] == 0) {
                $pembagi[$kode] = self::PEMBAGI_DEFAULT[$kode];
            }
        }

        return $pembagi;
    }

    /**
     * Hitung nilai normalisasi (r) dari nilai mentah.
     */
    public function normalisasi(array $nilai, ?array $pembagi = null): array
    {
        $pembagi ??= $this->pembagi();
        $r = [];

        foreach (self::KRITERIA as $kode => $meta) {
            $v = $nilai[$kode] ?? null;
            $p = $pembagi[$kode] ?? 0;

            if ($v === null || $v === '' || $p == 0) {
                $r[$kode] = 0.0;
                continue;
            }

            $r[$kode] = strtolower($meta['atribut']) === 'cost'
                ? round($p / (float) $v, 6)
                : round((float) $v / $p, 6);
        }

        return $r;
    }

    /**
     * Hitung normalisasi + rekomendasi beasiswa untuk SEMUA pendaftar,
     * lalu simpan hasilnya.
     *
     * @return array{total:int, pembagi:array}
     */
    public function hitungSemua(): array
    {
        $pembagi   = $this->pembagi();
        $siswas    = SiswaCalon::orderBy('id')->get();
        $recommender = app(BeasiswaRecommenderService::class);

        if ($siswas->isEmpty()) {
            return ['total' => 0, 'pembagi' => $pembagi];
        }

        DB::transaction(function () use ($siswas, $pembagi, $recommender) {
            foreach ($siswas as $siswa) {
                $nilai = $this->nilaiMentah($siswa);

                // Pendaftar jalur REGULER (tidak mendaftar beasiswa) tidak punya
                // nilai C2-C4, sehingga tidak dihitung dengan SAW.
                // Nilai SAW-nya dikosongkan agar tidak menyesatkan dashboard.
                if (!$this->lengkap($nilai)) {
                    Normalisasi::updateOrCreate(
                        ['id_siswacalon' => $siswa->id],
                        [
                            'nisn'             => $siswa->nisn,
                            'name'             => $siswa->name,
                            'nilai_c1'         => $nilai['C1'] ?? null,
                            'nilai_c2'         => $nilai['C2'] ?? null,
                            'nilai_c3'         => $nilai['C3'] ?? null,
                            'nilai_c4'         => $nilai['C4'] ?? null,
                            'r_c1'             => null,
                            'r_c2'             => null,
                            'r_c3'             => null,
                            'r_c4'             => null,
                            'beasiswa_terbaik' => null,
                            'hasil'            => null,
                        ]
                    );

                    $siswa->beasiswa_rekomendasi = null;
                    $siswa->skor_beasiswa        = null;
                    $siswa->save();

                    $hasil = Hasilspk::firstOrNew(['id_siswacalon' => $siswa->id]);
                    if (!$hasil->exists) {
                        $hasil->status = 'Diproses';
                    }
                    $hasil->hasil = null;
                    $hasil->save();

                    continue;
                }

                $r = $this->normalisasi($nilai, $pembagi);

                $skor = $recommender->skorSemua($r, [
                    'program_studi' => $siswa->program_studi,
                    'desil_dtks'    => $siswa->desil_dtks,
                ]);

                $terbaik = $recommender->terbaik($skor);

                Normalisasi::updateOrCreate(
                    ['id_siswacalon' => $siswa->id],
                    [
                        'nisn'             => $siswa->nisn,
                        'name'             => $siswa->name,
                        'nilai_c1'         => $nilai['C1'] ?? null,
                        'nilai_c2'         => $nilai['C2'] ?? null,
                        'nilai_c3'         => $nilai['C3'] ?? null,
                        'nilai_c4'         => $nilai['C4'] ?? null,
                        'r_c1'             => $r['C1'] ?? 0,
                        'r_c2'             => $r['C2'] ?? 0,
                        'r_c3'             => $r['C3'] ?? 0,
                        'r_c4'             => $r['C4'] ?? 0,
                        'beasiswa_terbaik' => $terbaik['nama'] ?? null,
                        'hasil'            => $terbaik['skor'] ?? 0,
                    ]
                );

                // Simpan rekomendasi ke data pendaftar
                $siswa->beasiswa_rekomendasi = $terbaik['nama'] ?? null;
                $siswa->skor_beasiswa        = $terbaik['skor'] ?? null;
                $siswa->save();

                // Sinkronkan ke tabel hasil (dipakai dashboard & ranking)
                $hasil = Hasilspk::firstOrNew(['id_siswacalon' => $siswa->id]);

                if (!$hasil->exists) {
                    $hasil->status = 'Diproses';
                }

                $hasil->hasil = $terbaik['skor'] ?? 0;
                $hasil->save();
            }
        });

        return [
            'total'   => $siswas->count(),
            'pembagi' => $pembagi,
        ];
    }

    /**
     * Hitung ulang untuk satu pendaftar (dipakai saat admin edit data).
     */
    public function hitungSatu(SiswaCalon $siswa): void
    {
        $this->hitungSemua();
    }
}
