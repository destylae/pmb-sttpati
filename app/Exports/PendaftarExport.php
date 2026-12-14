<?php

namespace App\Exports;

use App\Models\SiswaCalon;
use App\Services\BeasiswaRecommenderService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Export data pendaftar PMB ke Excel.
 *
 * Kolom yang diekspor:
 *  - Data identitas & akademik
 *  - Nilai kriteria SAW (C1 - C4)
 *  - Nilai normalisasi (r) bila sudah dihitung
 *  - Rekomendasi beasiswa + skor
 */
class PendaftarExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize,
    WithColumnFormatting,
    WithEvents,
    WithCustomStartCell,
    WithTitle
{
    /** @var \Illuminate\Support\Collection */
    protected $pendaftar;

    /** @var array Peta beasiswa yang dipilih -> label */
    protected array $labelBeasiswa;

    public function __construct()
    {
        // Relasi 'normalisasi' = tabel normalisasi (menyimpan r C1-C4)
        // Relasi 'hasil'       = tabel hasil (skor akhir)
        $this->pendaftar = SiswaCalon::with(['hasil', 'normalisasi'])
            ->orderBy('name')
            ->get();

        // Ambil daftar beasiswa aktif sekali saja (dipakai di mapping)
        $this->labelBeasiswa = \App\Models\Beasiswa::orderBy('id')
            ->pluck('nama', 'kode')
            ->toArray();
    }

    /**
     * Baris data.
     */
    public function collection()
    {
        return $this->pendaftar;
    }

    /**
     * Judul kolom.
     */
    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'NIK',
            'No. HP',
            'Email',
            'Jenis Kelamin',
            'Tanggal Lahir',
            'Tempat Lahir',
            'Agama',
            'Alamat',
            'Asal Sekolah',
            'Jurusan',
            'Program Studi Pilihan',
            'Sumber Nilai',
            'C1 - Rata-rata Rapor',
            'C2 - Penghasilan Orang Tua',
            'C3 - Jumlah Tanggungan',
            'C4 - Prestasi',
            'Desil DTKS',
            'r C1',
            'r C2',
            'r C3',
            'r C4',
            'Beasiswa Direkomendasikan',
            'Skor SAW',
            'Status Pendaftaran',
        ];
    }

    /**
     * Mapping satu baris.
     */
    public function map($siswa): array
    {
        static $no = 0;
        $no++;

        // 'normalisasi' menyimpan nilai ternormalisasi (r C1-C4) + beasiswa terbaik
        $nz = $siswa->normalisasi;
        $hs = $siswa->hasil;

        return [
            $no,
            $siswa->name,
            $siswa->nik ? "'" . $siswa->nik : '-',  // prefix ' agar NIK tidak jadi notasi ilmiah
            $siswa->no_telp ? "'" . $siswa->no_telp : '-',
            $siswa->email,
            $siswa->jenik_kelamin === 'L' ? 'Laki-laki' : ($siswa->jenik_kelamin === 'P' ? 'Perempuan' : '-'),
            $siswa->tanggal_lahir,
            $siswa->tempat_lahir,
            $siswa->agama,
            $siswa->alamat,
            $siswa->asal_sekolah,
            $siswa->jurusan,
            $siswa->program_studi,
            $siswa->sumber_nilai,
            $siswa->nilai_rata_rata,
            $siswa->penghasilan_orang_tua,
            $siswa->jumlah_tanggungan,
            $siswa->prestasi !== null
                ? $siswa->prestasi . ' - ' . BeasiswaRecommenderService::labelPrestasi($siswa->prestasi)
                : '-',
            $siswa->desil_dtks,
            $nz->r_c1 ?? null,
            $nz->r_c2 ?? null,
            $nz->r_c3 ?? null,
            $nz->r_c4 ?? null,
            $siswa->beasiswa_rekomendasi ?: ($nz->beasiswa_terbaik ?? '-'),
            $siswa->skor_beasiswa !== null
                ? (float) $siswa->skor_beasiswa
                : ($hs->hasil !== null ? (float) $hs->hasil : null),
            ucfirst($siswa->status ?? '-'),
        ];
    }

    /**
     * Judul sheet.
     */
    public function title(): string
    {
        return 'Data Pendaftar';
    }

    /**
     * Judul tabel dimulai beberapa baris ke bawah (diberi header laporan).
     */
    public function startCell(): string
    {
        return 'A6';
    }

    /**
     * Format kolom angka.
     */
    public function columnFormats(): array
    {
        return [
            'O' => '0.00',      // C1 rapor
            'P' => '#,##0',     // C2 penghasilan
            'T' => '0.000000',  // r C1
            'U' => '0.000000',  // r C2
            'V' => '0.000000',  // r C3
            'W' => '0.000000',  // r C4
            'Y' => '0.000000',  // skor SAW
        ];
    }

    /**
     * Styling sel.
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Header tabel (baris 6)
            6 => [
                'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1A3A6B']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            ],
        ];
    }

    /**
     * Event tambahan: judul laporan, border, freeze pane.
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet    = $event->sheet->getDelegate();
                $terakhir = $sheet->getHighestRow();
                $kolom    = 'Z';

                // Judul laporan
                $sheet->mergeCells('A1:Z1');
                $sheet->setCellValue('A1', 'DATA PENDAFTAR MAHASISWA BARU - STT PATI');
                $sheet->getStyle('A1')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 15, 'color' => ['rgb' => '1A3A6B']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->mergeCells('A2:Z2');
                $sheet->setCellValue('A2', 'Tahun Akademik 2026/2027  |  Diekspor: ' . now()->format('d-m-Y H:i'));
                $sheet->getStyle('A2')->applyFromArray([
                    'font'      => ['size' => 10, 'color' => ['rgb' => '6C757D']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                $sheet->mergeCells('A3:Z3');
                $sheet->setCellValue('A3', 'Total pendaftar: ' . $this->pendaftar->count());
                $sheet->getStyle('A3')->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '0F9B6C']],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // Border seluruh tabel
                if ($terakhir >= 6) {
                    $sheet->getStyle("A6:{$kolom}{$terakhir}")->applyFromArray([
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                                'color'       => ['rgb' => 'D0D7E2'],
                            ],
                        ],
                    ]);
                }

                // Baris zebra
                for ($row = 7; $row <= $terakhir; $row++) {
                    if ($row % 2 === 0) {
                        $sheet->getStyle("A{$row}:{$kolom}{$row}")->applyFromArray([
                            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F6F8FB']],
                        ]);
                    }
                }

                // Freeze pane di bawah header
                $sheet->freezePane('B7');

                // Tinggi baris header
                $sheet->getRowDimension(6)->setRowHeight(34);
            },
        ];
    }
}
