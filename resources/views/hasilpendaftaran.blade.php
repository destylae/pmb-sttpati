@extends('layouts.mainDaftar')

@section('title', 'Dashboard Calon Mahasiswa')

@section('content')
    <style>
        /* CSS Kustom untuk Dashboard Camaba (Warna STT Pati) */
        body {
            background-color: #f4f6f9;
        }
        .dashboard-wrapper {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar Kiri */
        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #1a3a6b 0%, #12284c 100%);
            color: white;
            padding-top: 20px;
            flex-shrink: 0;
        }
        .sidebar-brand {
            padding: 0 20px 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 25px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }
        .sidebar-menu li a:hover, .sidebar-menu li.active a {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left: 4px solid #f4b400;
        }
        /* Konten Kanan */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }
        /* Header Atas */
        .topbar {
            background: #1a3a6b;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 25px;
            font-size: 14px;
            font-weight: 600;
            position: relative;
            z-index: 10;
        }
        .topbar .user-info {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .btn-logout {
            background: #f4b400;
            color: #1a3a6b;
            border: none;
            padding: 8px 20px;
            border-radius: 5px;
            font-weight: 800;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            z-index: 20;
            position: relative;
            transition: all 0.2s;
        }
        .btn-logout:hover {
            background: #dca000;
            color: #1a3a6b;
        }
        /* Area Kerja */
        .content-area {
            padding: 30px;
            background: #f4f6f9;
            flex-grow: 1;
        }
        .welcome-text {
            font-size: 24px;
            font-weight: 800;
            color: #1a3a6b;
            margin-bottom: 5px;
        }
        .sub-welcome {
            color: #666;
            margin-bottom: 30px;
            font-size: 15px;
        }
        .card-instruction {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .success-banner {
            background: white;
            border-left: 5px solid #1a3a6b;
            padding: 25px 30px;
            border-radius: 8px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .success-banner h3 {
            font-size: 20px;
            font-weight: 800;
            margin: 0;
            color: #1a3a6b;
        }
        /* Bagian Kontak CS */
        .cs-section {
            margin-top: 30px;
        }
        .cs-section h5 {
            font-weight: 800;
            font-size: 16px;
            color: #1a3a6b;
            margin-bottom: 5px;
        }
        .cs-section h6 {
            font-weight: 800;
            font-size: 15px;
            color: #444;
            margin-bottom: 15px;
        }
        .hotline-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        .btn-wa {
            background: #f4b400;
            color: #1a3a6b;
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        .btn-wa:hover {
            background: #dca000;
            color: #1a3a6b;
        }
        .contact-list {
            list-style: none;
            padding: 0;
            margin: 0;
            font-size: 14px;
        }
        .contact-list li {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #444;
        }
        .contact-list li a {
            color: #1a3a6b;
            text-decoration: none;
            font-weight: 600;
        }
        .contact-list li a:hover {
            text-decoration: underline;
        }
        /* Badge Status */
        .badge-status {
            padding: 8px 18px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
    </style>

    <div class="dashboard-wrapper">
        <!-- SIDEBAR KIRI -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <div style="
                    width: 50px; 
                    height: 50px; 
                    background: rgba(255, 255, 255, 0.1); 
                    backdrop-filter: blur(8px); 
                    border-radius: 12px; 
                    display: flex; 
                    align-items: center; 
                    justify-content: center;
                    border: 1px solid rgba(255,255,255,0.2);
                    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
                    flex-shrink: 0;
                ">
                    <img src="{{ asset('assets/img/logo-stt.png') }}" alt="Logo STT" style="width: 36px; height: auto;">
                </div>
                <span style="font-size: 18px; font-weight: 800; letter-spacing: 0.5px; color: #ffffff;">
                    PMB STT PATI
                </span>
            </div>
            <ul class="sidebar-menu">
                <li class="active"><a href="/hasil"><i class="bi bi-grid-fill"></i> DASHBOARD</a></li>
                <li><a href="/detail-pendaftaran"><i class="bi bi-file-earmark-text"></i> PENDAFTARAN</a></li>
                <li><a href="/pembayaran"><i class="bi bi-credit-card"></i> PEMBAYARAN</a></li>
            </ul>
        </div>

        <!-- KONTEN KANAN -->
        <div class="main-content">
            <!-- HEADER ATAS -->
            <div class="topbar">
                <div class="user-info">
                    <span>{{ date('d M Y') }}</span>
                    <span>({{ $pendaftaran->nik ?? '-' }})</span>
                    <span>{{ Auth::user()->name }}</span>
                    <span>({{ Auth::user()->email }})</span>
                </div>
                <form action="/logout-pendaftar" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-right"></i> LOGOUT</button>
                </form>
            </div>

            <!-- AREA KERJA -->
            <div class="content-area">
                <h2 class="welcome-text">Selamat Datang di Dashboard Calon Mahasiswa Baru</h2>
                <p class="sub-welcome">Sekolah Tinggi Teknik Pati 2026/2027</p>

                @if($pendaftaran)
                    <!-- Banner Sukses -->
                    <div class="success-banner">
                        <div>
                            <h3>PENDAFTARAN ANDA BERHASIL.</h3>
                        </div>
                        <i class="bi bi-check-circle-fill" style="font-size: 40px; color: #1a3a6b;"></i>
                    </div>

                    <!-- KARTU STATUS PEMBAYARAN (TAMBAHAN BARU) -->
                    <div class="card-instruction" style="border-left: 5px solid #f4b400;">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <div class="mr-3">
                                <h5 class="font-weight-bold mb-1" style="color: #1a3a6b;">Status Pembayaran</h5>
                                <p class="text-muted mb-0" style="font-size: 14px;">Biaya pendaftaran: Rp 200.000,-</p>
                            </div>
                            <div class="mt-2 mt-md-0">
                                @if($pendaftaran->status_pembayaran == 'Lunas')
                                    <span class="badge-status" style="background:#d4edda; color:#155724; border:1px solid #c3e6cb;">
                                        <i class="bi bi-check-circle-fill"></i> LUNAS
                                    </span>
                                @elseif($pendaftaran->status_pembayaran == 'Menunggu Verifikasi')
                                    <span class="badge-status" style="background:#fff3cd; color:#856404; border:1px solid #ffeeba;">
                                        <i class="bi bi-hourglass-split"></i> MENUNGGU VERIFIKASI
                                    </span>
                                @elseif($pendaftaran->status_pembayaran == 'Ditolak')
                                    <span class="badge-status" style="background:#f8d7da; color:#721c24; border:1px solid #f5c6cb;">
                                        <i class="bi bi-x-circle-fill"></i> DITOLAK
                                    </span>
                                @else
                                    <span class="badge-status" style="background:#e2e3e5; color:#383d41; border:1px solid #d6d8db;">
                                        <i class="bi bi-exclamation-circle-fill"></i> BELUM BAYAR
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Instruksi -->
                    <div class="card-instruction">
                        <h5 class="font-weight-bold mb-3" style="color: #1a3a6b;">Langkah Selanjutnya:</h5>
                        <ol style="font-size: 15px; line-height: 2; color: #444;">
                            <li class="mb-2">
                                Silakan melakukan pembayaran pendaftaran sebesar <strong style="color: #1a3a6b;">Rp 200.000,-</strong> melalui :
                                <ul class="mt-1">
                                    <li><strong>Rekening STT Pati</strong> - Virtual Account (VA) : <code>006601003518563</code></li>
                                </ul>
                            </li>
                            <li class="mb-2">
                                Upload bukti transfer biaya pendaftaran :<br>
                                <a href="/pembayaran" class="text-primary font-weight-bold" style="color: #1a3a6b;">Menu Pembayaran &rarr; Upload Bukti Transfer Biaya Pendaftaran</a>
                            </li>
                        </ol>
                    </div>

                    <!-- BAGIAN CUSTOMER SERVICE -->
                    <div class="cs-section">
                        <h5>Customer Service Penerimaan Mahasiswa Baru</h5>
                        <h6>SEKOLAH TINGGI TEKNIK PATI</h6>
                        
                        <p class="font-weight-bold mb-2" style="font-size: 15px; color: #1a3a6b;">Hotline WA :</p>
                        <div class="hotline-buttons">
                            <a href="https://wa.me/628971329888" target="_blank" class="btn-wa"><i class="bi bi-whatsapp"></i> Hotline 1</a>
                            <a href="https://wa.me/6281238271670" target="_blank" class="btn-wa"><i class="bi bi-whatsapp"></i> Hotline 2</a>
                        </div>
                    </div>

                @else
                    <div class="alert alert-warning">Anda belum melakukan pendaftaran. Silakan <a href="/daftar">isi formulir pendaftaran</a>.</div>
                @endif
            </div>
        </div>
    </div>
@endsection