<?php

namespace App\Services;

use App\Models\Beasiswa;

/**
 * Mesin rekomendasi BEASISWA berbasis Simple Additive Weighting (SAW).
 *
 * Kriteria (lihat SawService::KRITERIA):
 *   C1 Rata-rata Nilai Rapor       -> Benefit
 *   C2 Penghasilan Orang Tua       -> Cost
 *   C3 Jumlah Tanggungan Keluarga  -> Benefit
 *   C4 Prestasi (skala 1-5)        -> Benefit
 *
 * Bobot berbeda untuk setiap beasiswa (tabel beasiswa_kriterias).
 * Skor akhir: V = Σ (bobot_beasiswa × r_kriteria)
 *
 * Service ini murni perhitungan — tidak menulis ke database.
 * Penyimpanan hasil dilakukan oleh SawService::hitungSemua().
 */
class BeasiswaRecommenderService
{
    /**
     * Label skala Prestasi (C4).
     */
    public const PRESTASI = [
        1 => 'Tidak Ada',
        2 => 'Kabupaten / Organisasi',
        3 => 'Provinsi',
        4 => 'Nasional / Tahfidz 10 Juz',
        5 => 'Internasional / Tahfidz 30 Juz',
    ];

    protected SawService $saw;

    public function __construct(SawService $saw)
    {
        $this->saw = $saw;
    }

    /**
     * Label prestasi dari nilai skala.
     */
    public static function labelPrestasi($skala): string
    {
        return self::PRESTASI[(int) $skala] ?? '-';
    }

    /**
     * Daftar beasiswa aktif beserta bobot kriterianya.
     */
    public function beasiswaAktif()
    {
        return Beasiswa::with('kriterias')
            ->where('aktif', true)
            ->orderBy('id')
            ->get();
    }

    /**
     * Hitung skor SAW tiap beasiswa dari nilai normalisasi (r).
     *
     * @param  array $r        ['C1' => 0.9, 'C2' => 0.4, ...]
     * @param  array $konteks  ['program_studi' => ..., 'desil_dtks' => ...]
     * @return array           Terurut: yang memenuhi syarat lebih dulu, lalu skor tertinggi
     */
    public function skorSemua(array $r, array $konteks = []): array
    {
        $hasil = [];

        foreach ($this->beasiswaAktif() as $beasiswa) {
            $bobot   = $beasiswa->bobotMap();
            $skor    = 0.0;
            $rincian = [];

            foreach (SawService::KRITERIA as $kode => $meta) {
                $bobotK     = (float) ($bobot[$kode] ?? 0);
                $rK         = (float) ($r[$kode] ?? 0);
                $kontribusi = round($bobotK * $rK, 6);

                $skor += $kontribusi;

                $rincian[$kode] = [
                    'label'      => $meta['label'],
                    'atribut'    => $meta['atribut'],
                    'r'          => $rK,
                    'bobot'      => $bobotK,
                    'kontribusi' => $kontribusi,
                ];
            }

            [$memenuhi, $alasan] = $this->cekSyarat($beasiswa, $konteks);

            $hasil[] = [
                'kode'        => $beasiswa->kode,
                'nama'        => $beasiswa->nama,
                'deskripsi'   => $beasiswa->deskripsi,
                'skor'        => round($skor, 6),
                'memenuhi'    => $memenuhi,
                'alasan'      => $alasan,
                'rincian'     => $rincian,
                'syarat'      => $beasiswa->teksSyarat(),
                'total_bobot' => $beasiswa->totalBobot(),
            ];
        }

        // Urutkan: yang memenuhi syarat lebih dulu, lalu skor tertinggi
        usort($hasil, function ($a, $b) {
            $banding = ($b['memenuhi'] ? 1 : 0) <=> ($a['memenuhi'] ? 1 : 0);

            return $banding !== 0 ? $banding : ($b['skor'] <=> $a['skor']);
        });

        // Peringkat + persentase kecocokan relatif
        $totalSkor = array_sum(array_column($hasil, 'skor'));
        $no = 1;

        foreach ($hasil as &$h) {
            $h['peringkat']  = $no;
            $h['persentase'] = $totalSkor > 0 ? round(($h['skor'] / $totalSkor) * 100, 2) : 0;
            $no++;
        }
        unset($h);

        return $hasil;
    }

    /**
     * Rekomendasi terbaik (yang memenuhi syarat mutlak dan skor tertinggi).
     */
    public function terbaik(array $hasil): ?array
    {
        foreach ($hasil as $h) {
            if ($h['memenuhi']) {
                return $h;
            }
        }

        return null;
    }

    /**
     * Pipeline lengkap: nilai mentah -> normalisasi -> skor tiap beasiswa.
     */
    public function rekomendasi(array $nilaiMentah, array $konteks = [], ?array $pembagi = null): array
    {
        $pembagi = $pembagi ?? $this->saw->pembagi();
        $r       = $this->saw->normalisasi($nilaiMentah, $pembagi);

        return $this->skorSemua($r, $konteks);
    }

    /**
     * Ambil hanya rekomendasi teratas.
     */
    public function rekomendasiTeratas(array $nilaiMentah, array $konteks = [], ?array $pembagi = null): ?array
    {
        return $this->terbaik($this->rekomendasi($nilaiMentah, $konteks, $pembagi));
    }

    /**
     * Cek syarat mutlak sebuah beasiswa.
     *
     * @return array [bool $memenuhi, array $catatan]
     */
    protected function cekSyarat(Beasiswa $beasiswa, array $konteks): array
    {
        $catatan = [];

        if ($beasiswa->syarat_desil_max !== null) {
            $desil = $konteks['desil_dtks'] ?? null;

            if ($desil === null || $desil === '') {
                $catatan[] = 'Desil DTKS belum diisi (syarat: ≤ ' . $beasiswa->syarat_desil_max . ')';
            } elseif ((int) $desil > (int) $beasiswa->syarat_desil_max) {
                $catatan[] = 'Desil DTKS ' . $desil . ' melebihi batas ' . $beasiswa->syarat_desil_max;
            }
        }

        if ($beasiswa->syarat_prodi) {
            $prodi = trim((string) ($konteks['program_studi'] ?? ''));

            if ($prodi === '' || strcasecmp($prodi, trim($beasiswa->syarat_prodi)) !== 0) {
                $catatan[] = 'Khusus Program Studi ' . $beasiswa->syarat_prodi;
            }
        }

        return [empty($catatan), $catatan];
    }
}
