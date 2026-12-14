<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Formulir Pendaftaran Mahasiswa Baru</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.5;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #1a3a6b;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #1a3a6b;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            color: #666;
        }
        .title {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 25px;
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f4f6f9;
            width: 35%;
            font-weight: bold;
            color: #1a3a6b;
        }
        .section-title {
            font-weight: bold;
            color: #1a3a6b;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #1a3a6b;
            padding-bottom: 5px;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 12px;
        }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        .badge-warning { background-color: #f4b400; }
        .badge-success { background-color: #28a745; }
        .badge-danger { background-color: #dc3545; }
    </style>
</head>
<body>

    <!-- HEADER KOP SURAT -->
    <div class="header">
        <h1>SEKOLAH TINGGI TEKNIK PATI</h1>
        <p>Jl. Raya Pati Trangkil KM 4,5 Ngempungrojo, Pati, Jawa Tengah</p>
        <p>Website: www.sttpati.ac.id | Email: sttpati@yahoo.com | Telp: 0897-1329-888</p>
    </div>

    <div class="title">BUKTI FORMULIR PENDAFTARAN MAHASISWA BARU</div>

    <!-- BAGIAN 1: DATA DIRI -->
    <div class="section-title">A. Data Diri</div>
    <table>
        <tr>
            <th>Nama Lengkap</th>
            <td>{{ $pendaftaran->name }}</td>
        </tr>
        <tr>
            <th>NIK</th>
            <td>{{ $pendaftaran->nik }}</td>
        </tr>
        <tr>
            <th>Tempat, Tanggal Lahir</th>
            <td>{{ $pendaftaran->tempat_lahir }}, {{ \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <td>{{ $pendaftaran->jenik_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <th>Agama</th>
            <td>{{ ucfirst($pendaftaran->agama) }}</td>
        </tr>
        <tr>
            <th>No. HP / WhatsApp</th>
            <td>{{ $pendaftaran->no_telp }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $pendaftaran->email }}</td>
        </tr>
        <tr>
            <th>Alamat Lengkap</th>
            <td>{{ $pendaftaran->alamat }}</td>
        </tr>
        <tr>
            <th>Sumber Informasi</th>
            <td>{{ $pendaftaran->sumber_informasi }}</td>
        </tr>
    </table>

    <!-- BAGIAN 2: DATA AKADEMIK -->
    <div class="section-title">B. Data Akademik & Program Studi</div>
    <table>
        <tr>
            <th>Asal Sekolah</th>
            <td>{{ $pendaftaran->asal_sekolah }}</td>
        </tr>
        <tr>
            <th>Jurusan Sekolah</th>
            <td>{{ $pendaftaran->jurusan }}</td>
        </tr>
        <tr>
            <th>Sumber Nilai</th>
            <td>{{ $pendaftaran->sumber_nilai }}</td>
        </tr>
        <tr>
            <th>Nilai Rata-rata</th>
            <td>{{ $pendaftaran->nilai_rata_rata }}</td>
        </tr>
        <tr>
            <th>Program Studi Pilihan</th>
            <td><strong>{{ $pendaftaran->program_studi }}</strong></td>
        </tr>
    </table>

    <!-- BAGIAN 3: DATA BEASISWA -->
    <div class="section-title">C. Data Pendaftaran Beasiswa</div>
    <table>
        <tr>
            <th>Daftar Beasiswa?</th>
            <td>{{ $pendaftaran->daftar_beasiswa == '1' ? 'Ya' : 'Tidak (Jalur Reguler)' }}</td>
        </tr>
        @if($pendaftaran->daftar_beasiswa == '1')
        <tr>
            <th>Beasiswa Pilihan</th>
            <td><strong>{{ strtoupper($pendaftaran->beasiswa_pilihan ?? '-') }}</strong></td>
        </tr>
        <tr>
            <th>Penghasilan Orang Tua</th>
            <td>Rp {{ number_format($pendaftaran->penghasilan_orang_tua, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Jumlah Tanggungan</th>
            <td>{{ $pendaftaran->jumlah_tanggungan }} orang</td>
        </tr>
        <tr>
            <th>Desil DTKS</th>
            <td>{{ $pendaftaran->desil_dtks }}</td>
        </tr>
        <tr>
            <th>Prestasi</th>
            <td>Skala {{ $pendaftaran->prestasi }}</td>
        </tr>
        @endif
    </table>

    <!-- BAGIAN 4: STATUS -->
    <div class="section-title">D. Status Pendaftaran</div>
    <table>
        <tr>
            <th>Status Saat Ini</th>
            <td>
                @if($hasil && $hasil->status == 'Diterima')
                    <span class="badge badge-success">DITERIMA</span>
                @elseif($hasil && $hasil->status == 'Diproses')
                    <span class="badge badge-warning">DIPROSES</span>
                @elseif($hasil)
                    <span class="badge badge-danger">{{ strtoupper($hasil->status) }}</span>
                @else
                    <span class="badge badge-warning">MENUNGGU VERIFIKASI</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- FOOTER TANDA TANGAN -->
    <div class="footer">
        Pati, {{ date('d F Y') }}<br>
        Panitia PMB STT Pati<br><br><br><br>
        <strong>( .................................. )</strong>
    </div>

</body>
</html>