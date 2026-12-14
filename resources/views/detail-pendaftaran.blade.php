@extends('layouts.mainDaftar')

@section('title', 'Detail Pendaftaran')

@section('content')
    <style>
        body { background-color: #f4f6f9; }
        .detail-container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .detail-header {
            background: #1a3a6b;
            color: white;
            padding: 25px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .detail-header h3 { margin: 0; font-weight: 800; }
        .detail-body { padding: 30px; }
        .section-title {
            font-weight: 800;
            color: #1a3a6b;
            font-size: 16px;
            border-bottom: 2px solid #f4b400;
            padding-bottom: 8px;
            margin-bottom: 20px;
            margin-top: 30px;
            display: inline-block;
        }
        .data-row {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #f1f1f1;
            font-size: 14px;
        }
        .data-label { width: 35%; font-weight: 600; color: #555; }
        .data-value { width: 65%; color: #1a3a6b; font-weight: 600; }
        .action-buttons {
            padding: 25px 30px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>

    <div class="detail-container">
        <!-- Header Baru -->
        <div class="detail-header" style="
            position: relative; 
            display: flex;
            align-items: center; 
            justify-content: center; 
            text-align: center; 
            padding: 30px; 
            background: linear-gradient(135deg, #1a3a6b 0%, #12284c 100%);
            border-bottom: 4px solid #f4b400;
            overflow: hidden;
        ">
            <!-- Pola Background Halus -->
            <div style="
                position: absolute; 
                top: -50%; left: -50%; width: 200%; height: 200%;
                background-image: linear-gradient(45deg, rgba(255,255,255,0.03) 25%, transparent 25%, transparent 50%, rgba(255,255,255,0.03) 50%, rgba(255,255,255,0.03) 75%, transparent 75%, transparent);
                background-size: 20px 20px;
                z-index: 1;
            "></div>

            <!-- Konten Teks -->
            <h3 style="position: relative; z-index: 2; font-size: 24px; font-weight: 800; margin: 0; letter-spacing: 0.5px;">
                Formulir Pendaftaran Mahasiswa Baru STT Pati
            </h3>
        </div>

        <!-- Body -->
        <div class="detail-body">
            @if($pendaftaran)
                <div class="section-title">1. Data Diri</div>
                <div class="data-row"><div class="data-label">Nama Lengkap</div><div class="data-value">{{ $pendaftaran->name }}</div></div>
                <div class="data-row"><div class="data-label">NIK</div><div class="data-value">{{ $pendaftaran->nik }}</div></div>
                <div class="data-row"><div class="data-label">Tempat, Tanggal Lahir</div><div class="data-value">{{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') }}</div></div>
                <div class="data-row"><div class="data-label">Jenis Kelamin</div><div class="data-value">{{ $pendaftaran->jenik_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</div></div>
                <div class="data-row"><div class="data-label">Agama</div><div class="data-value">{{ ucfirst($pendaftaran->agama) }}</div></div>
                <div class="data-row"><div class="data-label">No. HP / WhatsApp</div><div class="data-value">{{ $pendaftaran->no_telp }}</div></div>
                <div class="data-row"><div class="data-label">Email</div><div class="data-value">{{ $pendaftaran->email }}</div></div>
                <div class="data-row"><div class="data-label">Alamat</div><div class="data-value">{{ $pendaftaran->alamat }}</div></div>
                <div class="data-row"><div class="data-label">Sumber Informasi</div><div class="data-value">{{ $pendaftaran->sumber_informasi }}</div></div>

                <div class="section-title">2. Data Akademik</div>
                <div class="data-row"><div class="data-label">Asal Sekolah</div><div class="data-value">{{ $pendaftaran->asal_sekolah }}</div></div>
                <div class="data-row"><div class="data-label">Jurusan Sekolah</div><div class="data-value">{{ $pendaftaran->jurusan }}</div></div>
                <div class="data-row"><div class="data-label">Nilai Rata-rata</div><div class="data-value">{{ $pendaftaran->nilai_rata_rata }}</div></div>
                <div class="data-row"><div class="data-label">Program Studi Pilihan</div><div class="data-value">{{ $pendaftaran->program_studi }}</div></div>

                <div class="section-title">3. Data Beasiswa</div>
                <div class="data-row"><div class="data-label">Daftar Beasiswa?</div><div class="data-value">{{ $pendaftaran->daftar_beasiswa == '1' ? 'Ya' : 'Tidak (Jalur Reguler)' }}</div></div>
                @if($pendaftaran->daftar_beasiswa == '1')
                    <div class="data-row"><div class="data-label">Beasiswa Pilihan</div><div class="data-value">{{ strtoupper($pendaftaran->beasiswa_pilihan ?? '-') }}</div></div>
                    <div class="data-row"><div class="data-label">Penghasilan Orang Tua</div><div class="data-value">Rp {{ number_format($pendaftaran->penghasilan_orang_tua, 0, ',', '.') }}</div></div>
                    <div class="data-row"><div class="data-label">Jumlah Tanggungan</div><div class="data-value">{{ $pendaftaran->jumlah_tanggungan }} orang</div></div>
                    <div class="data-row"><div class="data-label">Desil DTKS</div><div class="data-value">{{ $pendaftaran->desil_dtks }}</div></div>
                    <div class="data-row"><div class="data-label">Prestasi</div><div class="data-value">Skala {{ $pendaftaran->prestasi }}</div></div>
                @endif
            @else
                <div class="alert alert-warning">Data pendaftaran tidak ditemukan.</div>
            @endif
        </div>

        <!-- Tombol Aksi -->
        <div class="action-buttons">
            <a href="/hasil" class="btn btn-outline-secondary" style="font-weight: 600;">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            @if($pendaftaran)
                <a href="/cetak-formulir" class="btn btn-success" style="background-color: #28a745; border: none; font-weight: 600; padding: 10px 20px;">
                    <i class="bi bi-download"></i> Unduh Bukti Pendaftaran (PDF)
                </a>
            @endif
        </div>
    </div>
@endsection