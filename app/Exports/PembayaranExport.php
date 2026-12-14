<?php

namespace App\Exports;

use App\Models\SiswaCalon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize; // <-- Tambahan untuk Auto Size
use Maatwebsite\Excel\Concerns\WithStyles; // <-- Tambahan untuk Styling
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PembayaranExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        return SiswaCalon::whereNotNull('file_bukti_bayar')
                        ->orderByRaw("FIELD(status_pembayaran, 'Menunggu Verifikasi', 'Lunas', 'Ditolak')")
                        ->orderBy('updated_at', 'desc')
                        ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Pendaftar',
            'Program Studi',
            'No. HP',
            'Tanggal Pembayaran',
            'Nominal Pembayaran',
            'Status Pembayaran',
            'Link File Bukti',
        ];
    }

    public function map($siswa): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $siswa->name,
            $siswa->program_studi,
            $siswa->no_telp,
            $siswa->tanggal_pembayaran ? \Carbon\Carbon::parse($siswa->tanggal_pembayaran)->format('d/m/Y') : '-',
            'Rp ' . number_format($siswa->nominal_pembayaran, 0, ',', '.'),
            $siswa->status_pembayaran,
            $siswa->file_bukti_bayar ? asset('storage/' . $siswa->file_bukti_bayar) : '-',
        ];
    }

    /**
     * Styling Header (Bold & Background)
     */
    public function styles(Worksheet $sheet)
    {
        // Membuat baris pertama (judul) menjadi Bold dan rata tengah
        $sheet->getStyle('A1:H1')->getFont()->setBold(true);
        $sheet->getStyle('A1:H1')->getAlignment()->setHorizontal('center');
        
        // (Opsional) Menambahkan warna latar belakang abu-abu pada judul
        $sheet->getStyle('A1:H1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE0E0E0');
    }
}