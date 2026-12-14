@extends('layouts.mainDaftar')

@section('title', 'Daftar Akun Baru')

@section('hide-navbar', 'true')

@section('content')

<style>
    /* ===== BACKGROUND HALAMAN (Biru Segar & Elegan) ===== */
    .bg-login-wrapper {
        background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 50%, #1a3a6b 100%);
        min-height: 100vh;
        padding-top: 60px;
        padding-bottom: 60px;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    /* Efek dekorasi lingkaran di background */
    .bg-blob-1 {
        position: absolute;
        top: -10%;
        left: -5%;
        width: 500px;
        height: 500px;
        background: radial-gradient(circle, rgba(244,180,0,0.12) 0%, rgba(26,58,107,0) 70%);
        border-radius: 50%;
        z-index: 0;
    }
    .bg-blob-2 {
        position: absolute;
        bottom: -10%;
        right: -5%;
        width: 600px;
        height: 600px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(26,58,107,0) 70%);
        border-radius: 50%;
        z-index: 0;
    }

    /* ===== KARTU UTAMA ===== */
    .login-card-wrapper {
        position: relative;
        z-index: 1;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.25);
        overflow: hidden;
        display: flex;
        min-height: 680px;
    }

    /* ===== PANEL KIRI ===== */
    .login-panel-left {
        background: rgba(26, 58, 107, 0.95);
        padding: 50px 40px;
        color: white;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        border-right: 1px solid rgba(255,255,255,0.1);
    }

    /* ===== PANEL KANAN ===== */
    .login-panel-right {
        padding: 50px 60px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: #ffffff;
    }

    /* ===== FORM STYLING ===== */
    .form-control {
        padding: 12px 15px 12px 45px;
        border-radius: 8px;
        border: 1.5px solid #e0e0e0;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #f4b400 !important;
        box-shadow: 0 0 0 4px rgba(244, 180, 0, 0.15) !important;
    }

    .btn-submit {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #f4b400 0%, #ffc107 100%);
        color: #1a3a6b;
        border: none;
        border-radius: 50px;
        font-weight: 800;
        font-size: 16px;
        transition: all 0.3s;
        box-shadow: 0 8px 20px rgba(244, 180, 0, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 25px rgba(244, 180, 0, 0.5);
    }
</style>

<!-- BACKGROUND DAN CARD -->
<div class="bg-login-wrapper">
    <!-- Dekorasi Background -->
    <div class="bg-blob-1"></div>
    <div class="bg-blob-2"></div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <!-- Mulai Card Utama -->
                <div class="login-card-wrapper row g-0">
                    
                    <!-- ========================================== -->
                    <!-- KIRI: Info Panel -->
                    <!-- ========================================== -->
                    <div class="col-lg-5 d-none d-lg-block">
                        <div class="login-panel-left" style="display: flex; flex-direction: column; justify-content: space-between;">
                            <!-- Lingkaran dekorasi di dalam panel -->
                            <div style="position: absolute; top: -60px; right: -60px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.15); border-radius: 50%;"></div>
                            
                            <!-- Konten Atas -->
                            <div style="position: relative; z-index: 2; text-align: center; width: 100%;">
                                
                                <!-- Logo di Tengah -->
                                <div style="margin-bottom: 20px;">
                                    <img src="{{ asset('assets/img/logo-stt.png') }}" alt="Logo" style="height: 65px; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.2));">
                                </div>
                                
                                <!-- Judul -->
                                <h2 style="font-size: 34px; font-weight: 800; margin-bottom: 12px; line-height: 1.2; letter-spacing: 0.5px;">PMB STT Pati<br>2026/2027</h2>
                                
                                <!-- Garis Pembatas Kecil -->
                                <div style="width: 60px; height: 3px; background: #f4b400; margin: 0 auto 20px auto; border-radius: 3px;"></div>
                                
                                <!-- Deskripsi -->
                                <p style="font-size: 14.5px; opacity: 0.85; line-height: 1.7; margin-bottom: 25px; padding: 0 15px;">Silakan lengkapi data diri Anda untuk membuat akun pendaftaran mahasiswa baru.</p>
                            </div>

                            <!-- Bagian Hotline -->
                            <div style="position: relative; z-index: 2; margin-top: 30px; padding-top: 25px; border-top: 1px solid rgba(255,255,255,0.15); text-align: center; width: 100%;">
                                <p style="margin: 0 0 12px 0; font-size: 13.5px; opacity: 0.8;">Butuh bantuan? Hubungi hotline kami:</p>
                                <a href="tel:08971329888" style="display: inline-block; padding: 10px 24px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 30px; color: white; text-decoration: none; font-size: 14px; font-weight: 600; transition: all 0.3s;">
                                    <i class="bi bi-telephone-fill" style="margin-right: 8px; color: #f4b400;"></i> Hotline Kami
                                </a>
                            </div>
                        </div>
                    </div> 
                    <!-- AKHIR DARI PANEL KIRI (col-lg-5) -->


                    <!-- ========================================== -->
                    <!-- KANAN: Form Daftar Akun Baru -->
                    <!-- ========================================== -->
                    <div class="col-lg-7">
                        <div class="login-panel-right">
                            
                            <!-- Header Form -->
                            <div class="text-center mb-4">
                                <h3 style="font-size: 26px; font-weight: 800; color: #1a3a6b; margin-bottom: 8px;">Buat Akun Pendaftar</h3>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger" style="font-size: 13.5px; border-radius: 10px;">
                                    @foreach ($errors->all() as $error)
                                        <div><i class="bi bi-exclamation-triangle-fill"></i> {{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Form -->
                            <form action="/daftar-akun" method="POST">
                                @csrf
                                
                                <!-- Nama Lengkap -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-weight: 700; color: #1a3a6b; font-size: 14px;">Nama Lengkap</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-person-fill" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                                        <input type="text" name="name" class="form-control" placeholder="Nama lengkap" required value="{{ old('name') }}">
                                    </div>
                                </div>

                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-weight: 700; color: #1a3a6b; font-size: 14px;">Email Aktif</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-envelope-fill" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                                        <input type="email" name="email" class="form-control" placeholder="Masukkan email aktif" required value="{{ old('email') }}">
                                    </div>
                                </div>

                                <!-- No WhatsApp -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-weight: 700; color: #1a3a6b; font-size: 14px;">Nomor WhatsApp</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-whatsapp" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                                        <input type="tel" inputmode="numeric" name="no_hp" class="form-control" placeholder="Contoh: 08123456789" required value="{{ old('no_hp') }}">
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label class="form-label" style="font-weight: 700; color: #1a3a6b; font-size: 14px;">Password</label>
                                    <div style="position: relative;">
                                        <i class="bi bi-lock-fill" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #999;"></i>
                                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required minlength="6">
                                    </div>
                                </div>

                                <!-- Persetujuan -->
                                <div class="mb-4 mt-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="setuju" required style="margin-top: 3px;">
                                        <label class="form-check-label" for="setuju" style="color: #666; font-size: 13px;">
                                            Saya menyatakan bahwa data yang saya isi adalah benar.
                                        </label>
                                    </div>
                                </div>
                                
                                <!-- Tombol Daftar -->
                                <button type="submit" class="btn-submit mb-3">
                                    Buat Akun
                                </button>
                            </form>

                            <!-- Link ke Login -->
                            <div class="text-center">
                                <p style="color: #666; font-size: 14px; margin: 0;">
                                    Sudah punya akun? 
                                    <a href="/login-pendaftar" style="color: #1a3a6b; font-weight: 800; text-decoration: none;">Login di sini</a>
                                </p>
                            </div>

                        </div>
                    </div>
                    <!-- AKHIR DARI PANEL KANAN (col-lg-7) -->

                </div>
                <!-- End Card Utama -->

            </div>
        </div>
    </div>
</div>

                        </div>
                    </div>

                </div>
                <!-- End Card Utama -->

            </div>
        </div>
    </div>
</div>

@endsection