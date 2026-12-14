@extends('layouts.main')

@section('content')

        <!-- ======= Poster PMB Section (Slider Modern dengan Dots) ======= -->
        <section id="hero" style="padding: 0; margin: 0; background: none; height: auto; margin-top: 100px;">
            <div class="container-fluid p-0" style="padding: 0; margin: 0; position: relative; overflow: hidden;">
                
                <!-- Swiper Container -->
                <div class="swiper poster-swiper">
                    <div class="swiper-wrapper">
                        
                        <!-- Gambar 1 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/img/poster-1.png') }}" alt="Poster 1" style="width: 100%; display: block;">
                        </div>
                        <!-- Gambar 2 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/img/poster-2.png') }}" alt="Poster 2" style="width: 100%; display: block;">
                        </div>
                        <!-- Gambar 3 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/img/poster-3.jpg') }}" alt="Poster 3" style="width: 100%; display: block;">
                        </div>
                        <!-- Gambar 4 -->
                        <div class="swiper-slide">
                            <img src="{{ asset('assets/img/poster-4.jpg') }}" alt="Poster 4" style="width: 100%; display: block;">
                        </div>
                        
                    </div>
                    <!-- Titik Navigasi (Dots) -->
                    <div class="swiper-pagination poster-pagination"></div>
                </div>
            </div>

            <!-- CSS Khusus Poster -->
            <style>
                .poster-swiper {
                    width: 100%;
                    height: auto;
                    position: relative;
                }
                /* Desain Titik Navigasi (Dots) */
                .poster-swiper .swiper-pagination {
                    bottom: 20px !important; 
                }
                .poster-swiper .swiper-pagination-bullet {
                    width: 12px;
                    height: 12px;
                    background: #1a3a6b; /* Warna Navy */
                    opacity: 0.4;
                    transition: all 0.3s ease-in-out;
                    margin: 0 6px !important;
                }
                /* Titik aktif (Kuning & Memanjang) */
                .poster-swiper .swiper-pagination-bullet-active {
                    background: #f4b400; /* Warna Kuning Emas */
                    opacity: 1;
                    width: 35px; 
                    border-radius: 10px;
                }
            </style>
        </section>
        <!-- End Poster PMB -->

    <main id="main" style="padding: 0 !important;">

        <!-- ======= Jalur Pendaftaran Section ======= -->
        <section id="jalur" class="jalur" style="padding: 60px 0; background: #f8f9fa; position: relative; overflow: hidden;">
            
            <!-- Dekorasi Background -->
            <div style="position: absolute; top: -10%; left: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(26,58,107,0.08) 0%, rgba(255,255,255,0) 70%); z-index: 0;"></div>
            <div style="position: absolute; bottom: -10%; right: -10%; width: 400px; height: 400px; background: radial-gradient(circle, rgba(244,180,0,0.1) 0%, rgba(255,255,255,0) 70%); z-index: 0;"></div>

            <div class="container position-relative" style="z-index: 1;">
                
                <!-- Judul Section -->
                <div style="text-align: center; margin-bottom: 40px;">
                    <h2 style="font-size: 32px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; margin-bottom: 15px; letter-spacing: 1px;">Jalur Pendaftaran Mahasiswa Baru</h2>
                    <div style="width: 60px; height: 3px; background: #f4b400; margin: 0 auto;"></div>
                </div>

                <div class="row justify-content-center" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">
                    
                    <!-- Card 1: Jalur Reguler -->
                    <div style="flex: 0 0 480px; max-width: 480px;">
                        <div class="keren-card" style="background: #ffffff; border-radius: 24px; padding: 40px; height: 100%; display: flex; flex-direction: column; transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 20px 40px rgba(0,0,0,0.04); position: relative; overflow: hidden; border: 1px solid #f0f0f0;">
                            
                            <div style="position: absolute; top: 0; right: 0; width: 150px; height: 150px; background: linear-gradient(135deg, rgba(26,58,107,0.05) 0%, rgba(255,255,255,0) 100%); border-radius: 0 0 0 100%; z-index: 0;"></div>

                            <div style="position: relative; z-index: 1; flex-grow: 1; display: flex; flex-direction: column;">
                                <!-- IKON BUKU: Tegak (0deg), miring saat hover -->
                                <div class="icon-reguler" style="width: 60px; height: 60px; background: #1a3a6b; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px; box-shadow: 0 10px 20px rgba(26,58,107,0.3); transform: rotate(0deg); transition: all 0.3s ease;">
                                    <i class="bi bi-journal-text" style="font-size: 28px; color: #f4b400;"></i>
                                </div>

                                <h3 style="font-size: 24px; font-weight: 800; color: #1a3a6b; margin-bottom: 15px;">Jalur Kelas Reguler</h3>
                                <p style="color: #666; font-size: 15px; line-height: 1.8; text-align: justify; margin-bottom: 30px; flex-grow: 1;">
                                    Program Kelas Reguler STT Pati adalah program perkuliahan penuh waktu dengan jadwal terstruktur, didukung kurikulum berbasis teknologi dan technopreneurship untuk membekali mahasiswa dengan kompetensi akademik dan keterampilan praktis yang berdaya saing.
                                </p>
                                
                                <button type="button" 
                                        class="btn-keren"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalReguler" 
                                        style="padding: 14px 25px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); color: #ffffff; border: none; border-radius: 12px; font-weight: 700; font-size: 15px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                    <span>Lihat Persyaratan</span>
                                    <i class="bi bi-arrow-right-circle-fill" style="font-size: 20px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Jalur Khusus -->
                    <div style="flex: 0 0 480px; max-width: 480px;">
                        <div class="keren-card" style="background: #ffffff; border-radius: 24px; padding: 40px; height: 100%; display: flex; flex-direction: column; transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275); box-shadow: 0 20px 40px rgba(0,0,0,0.04); position: relative; overflow: hidden; border: 1px solid #f0f0f0;">
                            
                            <div style="position: absolute; top: 0; right: 0; width: 150px; height: 150px; background: linear-gradient(135deg, rgba(244,180,0,0.1) 0%, rgba(255,255,255,0) 100%); border-radius: 0 0 0 100%; z-index: 0;"></div>

                            <div style="position: relative; z-index: 1; flex-grow: 1; display: flex; flex-direction: column;">
                                <!-- IKON TAS: Tegak (0deg), miring saat hover -->
                                <div class="icon-khusus" style="width: 60px; height: 60px; background: #f4b400; border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-bottom: 25px; box-shadow: 0 10px 20px rgba(244,180,0,0.3); transform: rotate(0deg); transition: all 0.3s ease;">
                                    <i class="bi bi-briefcase-fill" style="font-size: 28px; color: #1a3a6b;"></i>
                                </div>

                                <h3 style="font-size: 24px; font-weight: 800; color: #1a3a6b; margin-bottom: 15px;">Jalur Kelas Khusus</h3>
                                <p style="color: #666; font-size: 15px; line-height: 1.8; text-align: justify; margin-bottom: 30px; flex-grow: 1;">
                                    Program Kelas Khusus STT Pati ditujukan bagi mahasiswa yang telah bekerja, dengan jadwal perkuliahan fleksibel. Program ini tetap mengedepankan mutu pendidikan, keterampilan praktis, dan pengembangan kompetensi profesional sesuai kebutuhan dunia kerja.
                                </p>
                                
                                <button type="button" 
                                        class="btn-keren"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalKhusus" 
                                        style="padding: 14px 25px; background: linear-gradient(135deg, #f4b400 0%, #ffc107 100%); color: #1a3a6b; border: none; border-radius: 12px; font-weight: 700; font-size: 15px; cursor: pointer; transition: all 0.3s; display: flex; align-items: center; justify-content: space-between; width: 100%;">
                                    <span>Lihat Persyaratan</span>
                                    <i class="bi bi-arrow-right-circle-fill" style="font-size: 20px;"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <style>
                .keren-card:hover {
                    transform: translateY(-10px) scale(1.01);
                    box-shadow: 0 25px 50px rgba(0,0,0,0.1) !important;
                    border-color: transparent !important;
                }
                /* CSS HOVER: Ikon jadi miring saat kotak disentuh */
                .keren-card:hover .icon-reguler {
                    transform: rotate(-10deg) scale(1.1) !important;
                }
                .keren-card:hover .icon-khusus {
                    transform: rotate(10deg) scale(1.1) !important;
                }
                .btn-keren:hover {
                    transform: translateY(-2px);
                    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
                    opacity: 0.9;
                }
            </style>
        </section><!-- End Jalur Pendaftaran Section -->

        <!-- Modal Persyaratan Jalur Reguler (Bootstrap 5) -->
        <div class="modal fade" id="modalReguler" tabindex="-1" aria-labelledby="modalRegulerLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" style="border-radius: 15px; border: none;">
                    <div class="modal-header" style="background: #1a3a6b; color: #ffffff; border-radius: 15px 15px 0 0; border: none;">
                        <h5 class="modal-title" id="modalRegulerLabel" style="font-weight: bold;">Persyaratan Jalur Kelas Reguler</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <h6 style="color: #1a3a6b; font-weight: bold; margin-bottom: 15px;">Persyaratan Pendaftaran:</h6>
                        <ol style="padding-left: 20px; line-height: 1.8;">
                            <li>Lulusan SMA/SMK/MA/Paket C-Sederajat</li>
                            <li>Mengisi formulir pendaftaran</li>
                            <li>Membayar biaya registrasi akademik sebesar Rp 200.000</li>
                            <li>Fotokopi Ijazah/SKL Legalisir 2 lembar</li>
                            <li>Fotokopi KK 2 lembar</li>
                            <li>Pas foto berwarna ukuran 3x4 sebanyak 4 lembar</li>
                            <li>Fotokopi KIP/KKS (bagi yang memiliki)</li>
                            <li>Membawa materai 10.000 sebanyak 2 lembar</li>
                            <li>Menyerahkan bukti pembayaran</li>
                        </ol>

                        <h6 style="color: #1a3a6b; font-weight: bold; margin-top: 20px; margin-bottom: 15px;">Jadwal Pendaftaran:</h6>
                        <ul style="padding-left: 20px; line-height: 1.8;">
                            <li>PMB Gelombang 1: 1 November - 28 Februari 2027</li>
                            <li>PMB Gelombang 2: 1 Maret - 30 Juni 2027</li>
                            <li>PMB Gelombang 3: 1 Juli - 30 September 2027</li>
                        </ul>
                    </div>
                    <div class="modal-footer" style="border: none;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 30px;">Tutup</button>
                        <a href="/daftar-akun" class="btn" style="background: #1a3a6b; color: #ffffff; border-radius: 30px;">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Persyaratan Jalur Khusus (Bootstrap 5) -->
        <div class="modal fade" id="modalKhusus" tabindex="-1" aria-labelledby="modalKhususLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content" style="border-radius: 15px; border: none;">
                    <div class="modal-header" style="background: #1a3a6b; color: #ffffff; border-radius: 15px 15px 0 0; border: none;">
                        <h5 class="modal-title" id="modalKhususLabel" style="font-weight: bold;">Persyaratan Jalur Kelas Khusus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" style="padding: 30px;">
                        <h6 style="color: #1a3a6b; font-weight: bold; margin-bottom: 15px;">Persyaratan Pendaftaran:</h6>
                        <ol style="padding-left: 20px; line-height: 1.8;">
                            <li>Lulusan SMA/SMK/MA/Paket C-Sederajat</li>
                            <li>Mengisi formulir pendaftaran</li>
                            <li>Membayar biaya registrasi akademik sebesar Rp 200.000</li>
                            <li>Fotokopi Ijazah/SKL Legalisir 2 lembar</li>
                            <li>Fotokopi KK 2 lembar</li>
                            <li>Pas foto berwarna ukuran 3x4 sebanyak 4 lembar</li>
                            <li>Surat keterangan kerja (bagi yang bekerja)</li>
                            <li>Membawa materai 10.000 sebanyak 2 lembar</li>
                            <li>Menyerahkan bukti pembayaran</li>
                        </ol>

                        <h6 style="color: #1a3a6b; font-weight: bold; margin-top: 20px; margin-bottom: 15px;">Jadwal Kuliah:</h6>
                        <ul style="padding-left: 20px; line-height: 1.8;">
                            <li>Metode Perkuliahan: Fleksibel (Hybrid: Online & Offline)</li>
                        </ul>
                    </div>
                    <div class="modal-footer" style="border: none;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 30px;">Tutup</button>
                        <a href="/daftar-akun" class="btn" style="background: #1a3a6b; color: #ffffff; border-radius: 30px; font-weight: bold;">Daftar Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ======= Why Us Section ======= -->
        <section id="why-us" class="why-us" style="padding: 60px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e8ecf3 100%);">
            <div class="container">
                <div class="row align-items-center">
                    
                    <!-- KIRI: List Alasan -->
                    <div class="col-lg-7" data-aos="fade-right">
                        <div style="background: #ffffff; padding: 0; border-radius: 15px; box-shadow: 0 10px 40px rgba(26, 58, 107, 0.15); overflow: hidden;">
                            
                            <div style="background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); padding: 25px 35px;">
                                <h3 style="font-size: 26px; font-weight: 700; color: #ffffff; margin: 0; line-height: 1.3;">
                                    Alasan Mengapa Kuliah di STT Pati
                                </h3>
                                <p style="color: #f4b400; margin: 8px 0 0 0; font-size: 14px; font-weight: 500;">
                                    ✦ Kampus Technopreneur Pilihan Masa Depan
                                </p>
                            </div>
                            
                            <ul style="list-style: none; padding: 30px 35px; margin: 0;">
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Pilihan Kelas banyak & Fleksibel
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Jurusan Banyak dibutuhkan di dunia Kerja & industri sebagai professional
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Biaya kuliah terjangkau & banyak beasiswa menanti
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Bisa kuliah sambil kerja tanpa mengganggu aktivitas harian
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Dosen profesional dan praktisi di bidangnya
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Fasilitas Kuliah lengkap & lingkungan yang nyaman untuk belajar
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Kampus Ramah Mahasiswa
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6; border-bottom: 1px dashed #e0e0e0;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Mendorong mahasiswa untuk Berkembang
                                </li>
                                <li style="padding: 14px 0 14px 45px; position: relative; color: #333; font-size: 15px; line-height: 1.6;">
                                    <span style="position: absolute; left: 0; top: 12px; width: 28px; height: 28px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 14px; font-weight: bold;">✓</span>
                                    Menghasilkan sarjana bidang Information Technology, Technical Engineering, Business Management berwawasan Technopreneur
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- KANAN: Foto Mahasiswa -->
                    <div class="col-lg-5 text-center" data-aos="fade-left" style="margin-top: 30px;">
                        <div class="premium-photo-wrapper" style="position: relative; display: inline-block; max-width: 100%; padding: 10px;">
                            
                            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 90%; height: 90%; background: radial-gradient(circle, rgba(244,180,0,0.4) 0%, rgba(244,180,0,0) 70%); z-index: 0; filter: blur(20px);"></div>

                            <!-- FOTO MAHASISWA: Awalnya tegak (rotate 0deg) -->
                            <div style="position: relative; z-index: 2; background: #ffffff; padding: 12px 12px 0 12px; border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); transform: rotate(0deg); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);">
                                
                                <div style="position: relative; border-radius: 15px; overflow: hidden; background: #1a3a6b;">
                                    <img src="{{ asset('assets/img/mahasiswa.jpeg') }}" 
                                        alt="Mahasiswa STT Pati" 
                                        style="width: 100%; max-width: 380px; height: auto; display: block; transition: transform 0.5s ease;">
                                    
                                    <div style="position: absolute; bottom: 0; left: 0; right: 0; height: 60%; background: linear-gradient(to top, rgba(15, 38, 71, 1) 0%, rgba(15, 38, 71, 0) 100%);"></div>
                                    
                                    <div style="position: absolute; top: 15px; left: 15px; width: 40px; height: 40px; border-top: 3px solid #f4b400; border-left: 3px solid #f4b400; border-radius: 5px 0 0 0;"></div>
                                    <div style="position: absolute; bottom: 15px; right: 15px; width: 40px; height: 40px; border-bottom: 3px solid #f4b400; border-right: 3px solid #f4b400; border-radius: 0 0 5px 0; z-index: 4;"></div>

                                    <div style="position: absolute; bottom: 25px; left: 25px; right: 25px; z-index: 5; text-align: left;">
                                        <span style="display: inline-block; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.3); color: #ffffff; padding: 6px 14px; border-radius: 30px; font-size: 11px; font-weight: 700; letter-spacing: 1px; margin-bottom: 10px;">
                                            ⭐ KAMPUS TECHNOPRENEUR
                                        </span>
                                        <h4 style="color: #ffffff; font-size: 24px; font-weight: 800; margin: 0; line-height: 1.2; text-shadow: 0 2px 4px rgba(0,0,0,0.5);">
                                            Siap Menjadi<br>Profesional Masa Depan
                                        </h4>
                                    </div>
                                </div>

                                <div style="padding: 15px 10px; text-align: center; background: #ffffff; border-radius: 0 0 20px 20px;">
                                    <p style="margin: 0; font-size: 13px; font-weight: 700; color: #1a3a6b; letter-spacing: 1px;">MAHASISWA STT PATI</p>
                                </div>
                            </div>

                            <div style="position: absolute; bottom: 0; right: -10px; z-index: 10; width: 65px; height: 65px; background: #f4b400; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 10px 20px rgba(244, 180, 0, 0.4); border: 4px solid #ffffff; transform: rotate(5deg);">
                                <i class="bi bi-patch-check-fill" style="font-size: 32px; color: #1a3a6b;"></i>
                            </div>
                        </div>
                    </div>

                    <style>
                        /* CSS HOVER FOTO MAHASISWA: Miring saat disentuh */
                        .premium-photo-wrapper:hover > div:nth-child(2) {
                            transform: rotate(-4deg) translateY(-10px) !important;
                            box-shadow: 0 35px 60px -15px rgba(0, 0, 0, 0.3);
                        }
                        .premium-photo-wrapper:hover img {
                            transform: scale(1.08);
                        }
                        .premium-photo-wrapper:hover > div:last-child {
                            transform: rotate(-10deg) scale(1.1) !important;
                            transition: all 0.4s ease;
                        }
                    </style>

                </div>
            </div>
        </section><!-- End Why Us Section -->

       <!-- ======= Fasilitas Kampus Section ======= -->
        <section id="fasilitas" class="fasilitas" style="padding: 60px 0; background: #f8f9fa;">
        <div class="container">
        
        <!-- Judul Section (Jarak dirapatkan) -->
        <div class="section-title text-center" style="text-align: center; margin-bottom: 20px;">
            <h2 style="font-size: 32px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; margin-bottom: 10px;">Fasilitas Kampus</h2>
            <div style="width: 60px; height: 3px; background: #f4b400; margin: 0 auto;"></div>
        </div>

        <!-- Swiper Carousel (Padding atas dihilangkan) -->
        <div class="swiper fasilitas-swiper" style="padding: 0 0 50px 0;">
            <div class="swiper-wrapper">

                        <!-- 1. Ruang Kelas -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/ruang-kelas.jpg') }}" alt="Ruang Kelas" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Ruang Kelas</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Ruang kelas nyaman dengan fasilitas modern untuk mendukung kegiatan belajar mengajar.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Perpustakaan -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/perpus.jpg') }}" alt="Perpustakaan" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Perpustakaan</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Koleksi buku lengkap dengan ruang baca yang nyaman dan tenang untuk mahasiswa.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 3. Aula -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/aula.jpg') }}" alt="Aula" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Aula Kampus</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Aula sebagai tempat wisuda, kegiatan seminar, dan berbagai acara kampus lainnya.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Ruang Dosen -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/ruang-dosen.jpg') }}" alt="Ruang Dosen" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Ruang Dosen</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Ruang kerja dosen untuk bimbingan mahasiswa dan kegiatan akademik.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 5. Lab Pemrograman -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/lab-pemrograman.jpg') }}" alt="Lab Pemrograman" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Lab Pemrograman</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Laboratorium untuk praktikum pemrograman web, mobile, dan desktop dengan berbagai bahasa pemrograman modern.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 6. Lab Artificial Intelligence -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/lab-ai.jpg') }}" alt="Lab Artificial Intelligence" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Lab Artificial Intelligence</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Laboratorium untuk praktikum machine learning, deep learning, computer vision, dan pengembangan aplikasi berbasis kecerdasan buatan.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 7. Lab Automasi Industri -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/lab-automasi-industri.jpg') }}" alt="Lab Jaringan" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Lab Automasi Industri</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Laboratorium untuk praktikum sistem kendali otomatis, PLC, dan robotika industri yang mendukung pembelajaran teknologi manufaktur modern.</p>
                                </div>
                            </div>
                        </div>

                        <!-- 8. Lab Elektronika -->
                        <div class="swiper-slide">
                            <div class="fasilitas-card" style="background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.08); height: 100%;">
                                <img src="{{ asset('assets/img/lab-elektronika.jpg') }}" alt="Lab Elektronika" style="width: 100%; height: 200px; object-fit: cover;">
                                <div style="padding: 20px; text-align: center;">
                                    <h4 style="font-size: 17px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px; text-align: center;">Lab Elektronika</h4>
                                    <p style="font-size: 13px; color: #666; line-height: 1.6; margin: 0; text-align: center;">Laboratorium untuk praktikum rangkaian elektronika, mikrokontroler, dan sistem elektronika dasar hingga lanjutan.</p>
                                </div>
                            </div>
                        </div>

                    </div>
                    <!-- Navigation -->
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

            <style>
                .fasilitas-swiper { padding: 20px 0 60px 0; }
                .fasilitas-swiper .swiper-slide { height: auto; }
                .fasilitas-swiper .swiper-button-next,
                .fasilitas-swiper .swiper-button-prev {
                    color: #1a3a6b;
                    background: #ffffff;
                    width: 45px;
                    height: 45px;
                    border-radius: 50%;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                }
                .fasilitas-swiper .swiper-button-next::after,
                .fasilitas-swiper .swiper-button-prev::after {
                    font-size: 18px;
                    font-weight: bold;
                }
                .fasilitas-swiper .swiper-pagination-bullet {
                    background: #1a3a6b;
                    opacity: 0.4;
                }
                .fasilitas-swiper .swiper-pagination-bullet-active {
                    background: #f4b400;
                    opacity: 1;
                }
                .fasilitas-card { transition: all 0.3s ease; }
                .fasilitas-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
                }
            </style>
        </section><!-- End Fasilitas Kampus Section -->

        <!-- ======= Cerita Sukses Alumni Section ======= -->
        <section id="alumni" class="alumni" style="padding: 2px 0 60px 0; background: #f8f9fa;">
            <div class="container">

            <!-- Judul Section (Jarak dirapatkan - sama seperti Fasilitas Kampus) -->
            <div class="section-title text-center" style="text-align: center; margin-bottom: 20px;">
                <h2 style="font-size: 32px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; margin-bottom: 10px;">Cerita Sukses Alumni</h2>
                <div style="width: 60px; height: 3px; background: #f4b400; margin: 0 auto;"></div>
            </div>

            <!-- Swiper Carousel Alumni (Padding atas dihilangkan - sama seperti Fasilitas) -->
            <div class="swiper alumni-swiper" style="padding: 0 0 50px 0;">
                <div class="swiper-wrapper">

                    <!-- Alumni 1 -->
                    <div class="swiper-slide">
                        <div class="alumni-card">
                            <div class="alumni-avatar">
                                <img src="{{ asset('assets/img/alumni1.png') }}" alt="Susanto">
                                <span class="avatar-badge"><i class="bi bi-patch-check-fill"></i></span>
                            </div>
                            <h4 class="alumni-name">Susanto</h4>
                            <span class="alumni-major">Alumni S1 Informatika</span>
                            <span class="alumni-role">Analis SDM Ahli Pertama<br>Kementerian Hukum Unit Kerja Tingkat I</span>
                            <p class="alumni-quote">"Sebagai lulusan Sekolah Tinggi Teknik Pati, saya merasakan pembelajaran yang relevan dengan kebutuhan industri dan berorientasi pada praktik nyata."</p>
                        </div>
                    </div>

                    <!-- Alumni 2 -->
                    <div class="swiper-slide">
                        <div class="alumni-card">
                            <div class="alumni-avatar">
                                <img src="{{ asset('assets/img/alumni2.png') }}" alt="Uki Aula Fauzi">
                                <span class="avatar-badge"><i class="bi bi-patch-check-fill"></i></span>
                            </div>
                            <h4 class="alumni-name">Uki Aula Fauzi</h4>
                            <span class="alumni-major">Alumni S1 Informatika</span>
                            <span class="alumni-role">Developer Sistem Informasi<br>STIAB Smaratungga</span>
                            <p class="alumni-quote">"Sebagai lulusan STT Pati, saya merasakan bagaimana kurikulum yang aplikatif dan dosen yang berkompeten membekali saya dengan kemampuan teknis sekaligus pola pikir kritis."</p>
                        </div>
                    </div>

                    <!-- Alumni 3 -->
                    <div class="swiper-slide">
                        <div class="alumni-card">
                            <div class="alumni-avatar">
                                <img src="{{ asset('assets/img/alumni3.png') }}" alt="Zulham Ari Nur Ridhwan">
                                <span class="avatar-badge"><i class="bi bi-patch-check-fill"></i></span>
                            </div>
                            <h4 class="alumni-name">Zulham Ari Nur Ridhwan</h4>
                            <span class="alumni-major">Alumni S1 Informatika</span>
                            <span class="alumni-role">Tenaga Ahli Programmer<br>Universitas Terbuka</span>
                            <p class="alumni-quote">"Kurikulum yang aplikatif dan dosen berkompeten membekali saya dengan kemampuan teknis sekaligus pola pikir kritis dan profesional."</p>
                        </div>
                    </div>

                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>

            <style>
                /* ===== Swiper Container (sama seperti fasilitas) ===== */
                .alumni-swiper { padding: 0 0 50px 0; }

                .alumni-swiper .swiper-slide {
                    height: auto;
                    display: flex;
                }

                /* ===== Card ===== */
                .alumni-card {
                    background: #ffffff;
                    border: 1px solid #e8edf3;
                    border-radius: 12px;
                    padding: 30px 24px 26px;
                    text-align: center;
                    width: 100%;
                    height: 100%;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    position: relative;
                    overflow: hidden;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
                }

                .alumni-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
                }

                /* ===== Avatar ===== */
                .alumni-avatar {
                    width: 90px;
                    height: 90px;
                    margin: 0 auto 16px;
                    border-radius: 50%;
                    position: relative;
                    flex-shrink: 0;
                }

                .alumni-avatar img {
                    width: 100%; height: 100%;
                    object-fit: cover;
                    border-radius: 50%;
                    border: 3px solid #e8edf3;
                    display: block;
                    transition: border-color 0.3s ease;
                }

                .alumni-card:hover .alumni-avatar img {
                    border-color: #f4b400;
                }

                .avatar-badge {
                    position: absolute;
                    bottom: 0; right: 0;
                    width: 26px; height: 26px;
                    background: #1a3a6b;
                    color: #f4b400;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 13px;
                    border: 3px solid #ffffff;
                    box-shadow: 0 2px 6px rgba(26,58,107,0.25);
                }

                /* ===== Text ===== */
                .alumni-name {
                    font-size: 18px;
                    font-weight: 700;
                    color: #1a3a6b;
                    margin: 0 0 6px;
                    line-height: 1.3;
                }

                .alumni-major {
                    display: inline-block;
                    font-size: 11.5px;
                    font-weight: 700;
                    color: #b8860b;
                    background: rgba(244,180,0,0.12);
                    padding: 4px 12px;
                    border-radius: 30px;
                    letter-spacing: 0.3px;
                    margin-bottom: 14px;
                }

                .alumni-role {
                    font-size: 12.5px;
                    color: #6b7280;
                    line-height: 1.55;
                    margin: 0 0 16px;
                    min-height: 42px;
                }

                /* ===== Quote ===== */
                .alumni-quote {
                    font-size: 13.5px;
                    color: #4b5563;
                    line-height: 1.75;
                    font-style: italic;
                    margin: 0;
                    padding: 16px 12px 0;
                    border-top: 1px dashed #e8edf3;
                    position: relative;
                    flex-grow: 1;
                }

                .alumni-quote::before {
                    content: '\201C';
                    position: absolute;
                    top: -6px; left: 50%;
                    transform: translateX(-50%);
                    background: #ffffff;
                    color: #f4b400;
                    font-family: Georgia, serif;
                    font-size: 40px;
                    line-height: 1;
                    padding: 0 8px;
                    height: 26px;
                    overflow: hidden;
                }

                /* ===== Navigation (sama seperti fasilitas) ===== */
                .alumni-swiper .swiper-button-next,
                .alumni-swiper .swiper-button-prev {
                    color: #1a3a6b;
                    background: #ffffff;
                    width: 45px;
                    height: 45px;
                    border-radius: 50%;
                    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
                }

                .alumni-swiper .swiper-button-next::after,
                .alumni-swiper .swiper-button-prev::after {
                    font-size: 18px;
                    font-weight: bold;
                }

                /* ===== Pagination (sama seperti fasilitas) ===== */
                .alumni-swiper .swiper-pagination-bullet {
                    background: #1a3a6b;
                    opacity: 0.4;
                }

                .alumni-swiper .swiper-pagination-bullet-active {
                    background: #f4b400;
                    opacity: 1;
                }

                /* ===== Responsive ===== */
                @media (max-width: 768px) {
                    .alumni-card { padding: 26px 18px 22px; }
                    .alumni-avatar { width: 82px; height: 82px; margin-bottom: 14px; }
                    .alumni-name { font-size: 17px; }
                    .alumni-role { min-height: auto; }
                }
            </style>
            </div>
        </section>
        <!-- End Cerita Sukses Alumni Section -->

        <!-- ======= Link Penting Section ======= -->
        <section id="link-penting" class="link-penting" style="padding: 2px 0 60px 0; background: #f8f9fa;">
            <div class="container">
        
        <!-- Judul Section (Jarak dirapatkan) -->
        <div class="section-title text-center" style="text-align: center; margin-bottom: 20px;">
            <h2 style="font-size: 32px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; margin-bottom: 10px;">Link Penting</h2>
            <div style="width: 60px; height: 3px; background: #f4b400; margin: 0 auto;"></div>
        </div>

        <div class="row justify-content-center" style="display: flex; justify-content: center; flex-wrap: wrap; gap: 30px;">

                    <!-- Pemberkasan -->
                    <div style="flex: 0 0 260px; max-width: 260px;">
                        <a href="/pemberkasan" style="text-decoration: none; color: inherit;">
                            <div class="link-card" style="background: #ffffff; padding: 35px 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; transition: all 0.3s ease; height: 100%;">
                                <div style="width: 70px; height: 70px; margin: 0 auto 20px auto; background: #1a3a6b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 32px;">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <h4 style="font-size: 18px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px;">Pemberkasan</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Alur Pendaftaran -->
                    <div style="flex: 0 0 260px; max-width: 260px;">
                        <a href="/alur-pendaftaran" style="text-decoration: none; color: inherit;">
                            <div class="link-card" style="background: #ffffff; padding: 35px 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; transition: all 0.3s ease; height: 100%;">
                                <div style="width: 70px; height: 70px; margin: 0 auto 20px auto; background: #1a3a6b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 32px;">
                                    <i class="bi bi-list-check"></i>
                                </div>
                                <h4 style="font-size: 18px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px;">Alur Pendaftaran</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Biaya Kuliah -->
                    <div style="flex: 0 0 260px; max-width: 260px;">
                        <a href="/biaya-kuliah" style="text-decoration: none; color: inherit;">
                            <div class="link-card" style="background: #ffffff; padding: 35px 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; transition: all 0.3s ease; height: 100%;">
                                <div style="width: 70px; height: 70px; margin: 0 auto 20px auto; background: #1a3a6b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 32px;">
                                    <i class="bi bi-cash-coin"></i>
                                </div>
                                <h4 style="font-size: 18px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px;">Biaya Kuliah</h4>
                            </div>
                        </a>
                    </div>

                    <!-- Beasiswa -->
                    <div style="flex: 0 0 260px; max-width: 260px;">
                        <a href="/beasiswa" style="text-decoration: none; color: inherit;">
                            <div class="link-card" style="background: #ffffff; padding: 35px 25px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; transition: all 0.3s ease; height: 100%;">
                                <div style="width: 70px; height: 70px; margin: 0 auto 20px auto; background: #1a3a6b; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #ffffff; font-size: 32px;">
                                    <i class="bi bi-mortarboard"></i>
                                </div>
                                <h4 style="font-size: 18px; font-weight: 700; color: #1a3a6b; margin-bottom: 10px;">Beasiswa</h4>
                            </div>
                        </a>
                    </div>

                </div>
            </div>

            <style>
                .link-card:hover {
                    transform: translateY(-8px);
                    box-shadow: 0 12px 35px rgba(26, 58, 107, 0.2) !important;
                }
            </style>
        </section><!-- End Link Penting Section -->

    </main><!-- End #main -->

    @push('add-scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // 0. Inisialisasi Swiper Poster PMB
            var swiperPoster = new Swiper('.poster-swiper', {
                slidesPerView: 1,
                spaceBetween: 0,
                loop: true,
                effect: 'fade',
                fadeEffect: {
                    crossFade: true,
                },
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.poster-pagination',
                    clickable: true,
                },
                speed: 800,
            });

            // 1. Inisialisasi Swiper Fasilitas
            var swiperFasilitas = new Swiper('.fasilitas-swiper', {
                slidesPerView: 1,
                spaceBetween: 20,
                loop: true,
                autoplay: {
                    delay: 4000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.fasilitas-swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.fasilitas-swiper .swiper-button-next',
                    prevEl: '.fasilitas-swiper .swiper-button-prev',
                },
                breakpoints: {
                    640: { slidesPerView: 2, spaceBetween: 20 },
                    992: { slidesPerView: 3, spaceBetween: 25 },
                    1200: { slidesPerView: 4, spaceBetween: 25 }
                }
            });

            // 2. Inisialisasi Swiper Alumni
            var swiperAlumni = new Swiper('.alumni-swiper', {
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                pagination: {
                    el: '.alumni-swiper .swiper-pagination',
                    clickable: true,
                },
                navigation: {
                    nextEl: '.alumni-swiper .swiper-button-next',
                    prevEl: '.alumni-swiper .swiper-button-prev',
                },
                breakpoints: {
                    640: { slidesPerView: 2, spaceBetween: 25 },
                    992: { slidesPerView: 3, spaceBetween: 30 },
                }
            });
        });
    </script>
    @endpush
@endsection