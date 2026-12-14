@extends('layouts.main')

@section('content')

    <!-- Page Header -->
    <section style="padding: 130px 0 60px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>
        
        <div class="container position-relative">
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin: 0 0 15px 0; line-height: 1.2;">Pilihan Program Studi di STT Pati</h1>
        </div>
    </section>

    <!-- Konten -->
    <section style="padding: 70px 0; background: #f8f9fa;">
        <div class="container">
            <div style="max-width: 1150px; margin: 0 auto;">

                <!-- ============================================ -->
                <!-- 1. INFORMATIKA -->
                <!-- ============================================ -->
                <div class="prodi-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.06); overflow: hidden; margin-bottom: 35px;">
                    <div class="row g-0 align-items-stretch">
                        
                        <div class="col-lg-5 position-relative" style="min-height: 320px;">
                            <img src="{{ asset('assets/img/lab-ai.jpg') }}" alt="Informatika" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; z-index: 2;" onerror="this.style.display='none';">
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); display: flex; align-items: center; justify-content: center; z-index: 1;">
                                <i class="bi bi-code-slash" style="font-size: 100px; color: rgba(244, 180, 0, 0.3);"></i>
                            </div>
                            <div style="position: absolute; top: 20px; left: 20px; z-index: 3;">
                                <span style="background: #f4b400; color: #1a3a6b; padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px;">AKREDITASI BAIK</span>
                            </div>
                        </div>
                        
                        <div class="col-lg-7">
                            <div style="padding: 40px;">
                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; flex-shrink: 0;">
                                        <i class="bi bi-code-slash" style="font-size: 26px; color: #f4b400;"></i>
                                    </div>
                                    <div>
                                        <h3 style="font-size: 24px; font-weight: 800; color: #1a3a6b; margin: 0;">S1 - INFORMATIKA</h3>
                                    </div>
                                </div>

                                <p style="color: #555; font-size: 14px; line-height: 1.8; margin-bottom: 20px;">
                                    Program studi yang mempelajari pengembangan perangkat lunak, sistem informasi, dan teknologi berbasis komputer untuk menghasilkan lulusan profesional.
                                </p>
                                
                                <h5 style="font-size: 13px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">Konsentrasi Pembelajaran</h5>
                                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 5px;">
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Business Intelligent Analyst</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Game Developer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Software Developer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">System Analyst</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">UI/UX Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Network Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Information Security Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">IT Consultant</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">IT Forensics Investigation</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">IT Entrepreneur</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Guru/Pengajar</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- 2. TEKNIK ELEKTRO (Gambar Kanan) -->
                <!-- ============================================ -->
                <div class="prodi-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.06); overflow: hidden; margin-bottom: 35px;">
                    <div class="row g-0 align-items-stretch flex-row-reverse">
                        
                        <div class="col-lg-5 position-relative" style="min-height: 320px;">
                            <img src="{{ asset('assets/img/lab-automasi-industri.jpg') }}" alt="Teknik Elektro" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; z-index: 2;" onerror="this.style.display='none';">
                            
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); display: flex; align-items: center; justify-content: center; z-index: 1;">
                                <i class="bi bi-lightning-charge-fill" style="font-size: 100px; color: rgba(244, 180, 0, 0.3);"></i>
                            </div>

                            <div style="position: absolute; top: 20px; right: 20px; z-index: 3;">
                                <span style="background: #f4b400; color: #1a3a6b; padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px;">AKREDITASI BAIK</span>
                            </div>
                        </div>
                        
                        <div class="col-lg-7">
                            <div style="padding: 40px;">
                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #f4b400 0%, #ffc107 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; flex-shrink: 0;">
                                        <i class="bi bi-lightning-charge-fill" style="font-size: 26px; color: #1a3a6b;"></i>
                                    </div>
                                    <div>
                                        <h3 style="font-size: 24px; font-weight: 800; color: #1a3a6b; margin: 0;">S1 - TEKNIK ELEKTRO</h3>
                                    </div>
                                </div>

                                <p style="color: #555; font-size: 14px; line-height: 1.8; margin-bottom: 20px;">
                                    Program studi yang mempelajari sistem kelistrikan, elektronika, kontrol, dan telekomunikasi untuk menghasilkan lulusan yang kompeten di bidang teknik elektro.
                                </p>
                                
                                <h5 style="font-size: 13px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">Konsentrasi Pembelajaran</h5>
                                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 5px;">
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Control Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Electrical Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Instrumentation Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Signal Processing Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Telecommunication Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Power Plant Engineer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Programmer</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Electrical Power Consultant</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Electricity OHS Consultant</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Entrepreneur</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============================================ -->
                <!-- 3. MANAJEMEN (Gambar Kiri) -->
                <!-- ============================================ -->
                <div class="prodi-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.06); overflow: hidden;">
                    <div class="row g-0 align-items-stretch">
                        
                        <div class="col-lg-5 position-relative" style="min-height: 320px;">
                            <img src="{{ asset('assets/img/perpus.jpg') }}" alt="Manajemen" style="width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; z-index: 2;" onerror="this.style.display='none';">
                            
                            <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); display: flex; align-items: center; justify-content: center; z-index: 1;">
                                <i class="bi bi-briefcase-fill" style="font-size: 100px; color: rgba(244, 180, 0, 0.3);"></i>
                            </div>

                            <div style="position: absolute; top: 20px; left: 20px; z-index: 3;">
                                <span style="background: #f4b400; color: #1a3a6b; padding: 6px 15px; border-radius: 20px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px;">AKREDITASI BAIK SEKALI</span>
                            </div>
                        </div>
                        
                        <div class="col-lg-7">
                            <div style="padding: 40px;">
                                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                                    <div style="width: 50px; height: 50px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-right: 15px; flex-shrink: 0;">
                                        <i class="bi bi-briefcase-fill" style="font-size: 26px; color: #f4b400;"></i>
                                    </div>
                                    <div>
                                        <h3 style="font-size: 24px; font-weight: 800; color: #1a3a6b; margin: 0;">S1 - MANAJEMEN</h3>
                                        <span style="color: #f4b400; font-size: 13px; font-weight: 700;">*STIE Anindyaguna</span>
                                    </div>
                                </div>

                                <p style="color: #555; font-size: 14px; line-height: 1.8; margin-bottom: 20px;">
                                    Program studi yang mempelajari manajemen bisnis, keuangan, dan sumber daya manusia untuk menghasilkan lulusan yang siap menjadi pemimpin dan wirausahawan.
                                </p>
                                
                                <h5 style="font-size: 13px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">Konsentrasi Pembelajaran</h5>
                                <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 5px;">
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Entrepreneur</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Supervisor Perusahaan</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Analisis Sistem Informasi Manajemen</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Business Analis</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Marketing Executif</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">HRD</span>
                                    </div>
                                    <div style="display: flex; align-items: center; background: #f8f9fa; padding: 8px 12px; border-radius: 8px; border-left: 3px solid #f4b400;">
                                        <span style="color: #1a3a6b; font-size: 12px; font-weight: 600; line-height: 1.4;">Perbankan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .prodi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(0,0,0,0.12) !important;
        }
        a[href="/daftar"]:hover {
            background: #f4b400 !important;
            color: #1a3a6b !important;
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(244, 180, 0, 0.4) !important;
        }
        @media (max-width: 768px) {
            .prodi-card .row {
                flex-direction: column !important;
            }
        }
    </style>

@endsection