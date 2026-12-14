@extends('layouts.main')

@section('content')

    <!-- Page Header -->
    <section style="padding: 130px 0 60px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>
        
        <div class="container position-relative">
            <div style="display: inline-block; padding: 6px 18px; background: #f4b400; color: #1a3a6b; border-radius: 20px; font-size: 12px; font-weight: 800; letter-spacing: 1px; margin-bottom: 20px;">INFORMASI</div>
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin: 0 0 15px 0; line-height: 1.2;">Pusat Informasi<br>PMB STT Pati</h1>
            <p style="color: #ffffff; opacity: 0.8; font-size: 16px; margin: 0; max-width: 600px;">Pengumuman terbaru & pertanyaan umum seputar penerimaan mahasiswa baru</p>
        </div>
    </section>

    <!-- Konten -->
    <section style="padding: 70px 0; background: #f8f9fa;">
        <div class="container">
            <div style="max-width: 1000px; margin: 0 auto;">

                <!-- ============================================ -->
                <!-- PENGUMUMAN -->
                <!-- ============================================ -->
                <div style="background: #ffffff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.06); overflow: hidden; margin-bottom: 35px;">
                    <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                        <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                            <i class="bi bi-megaphone-fill" style="font-size: 26px; color: #1a3a6b;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Pengumuman Terbaru</h3>
                            <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Informasi terkini seputar PMB STT Pati</p>
                        </div>
                    </div>
                    <div style="padding: 35px;">

                        <!-- Pengumuman 1 -->
                        <div class="pengumuman-item" style="display: flex; gap: 20px; padding: 20px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #f4b400; margin-bottom: 15px;">
                            <div style="width: 60px; height: 60px; background: #1a3a6b; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #ffffff; flex-shrink: 0;">
                                <span style="font-size: 20px; font-weight: 800; line-height: 1;">15</span>
                                <span style="font-size: 10px; font-weight: 600; margin-top: 3px;">OKT</span>
                            </div>
                            <div>
                                <span style="display: inline-block; background: #f4b400; color: #1a3a6b; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: 800; margin-bottom: 8px; letter-spacing: 0.5px;">PENTING</span>
                                <h4 style="font-size: 16px; font-weight: 700; color: #1a3a6b; margin: 0 0 6px 0;">Pembukaan Pendaftaran Gelombang 1</h4>
                                <p style="color: #555; font-size: 14px; line-height: 1.7; margin: 0;">Pendaftaran mahasiswa baru gelombang 1 resmi dibuka. Dapatkan diskon 50% untuk pendaftar awal. Segera daftarkan diri Anda!</p>
                            </div>
                        </div>

                        <!-- Pengumuman 2 -->
                        <div class="pengumuman-item" style="display: flex; gap: 20px; padding: 20px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #1a3a6b; margin-bottom: 15px;">
                            <div style="width: 60px; height: 60px; background: #1a3a6b; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #ffffff; flex-shrink: 0;">
                                <span style="font-size: 20px; font-weight: 800; line-height: 1;">10</span>
                                <span style="font-size: 10px; font-weight: 600; margin-top: 3px;">OKT</span>
                            </div>
                            <div>
                                <span style="display: inline-block; background: #e8ecf3; color: #1a3a6b; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: 800; margin-bottom: 8px; letter-spacing: 0.5px;">INFO</span>
                                <h4 style="font-size: 16px; font-weight: 700; color: #1a3a6b; margin: 0 0 6px 0;">Jadwal Tes Seleksi Gelombang 1</h4>
                                <p style="color: #555; font-size: 14px; line-height: 1.7; margin: 0;">Tes seleksi gelombang 1 akan dilaksanakan pada tanggal 1-5 November 2026 secara online. Pastikan Anda sudah melengkapi berkas.</p>
                            </div>
                        </div>

                        <!-- Pengumuman 3 -->
                        <div class="pengumuman-item" style="display: flex; gap: 20px; padding: 20px; background: #f8f9fa; border-radius: 12px; border-left: 4px solid #1a3a6b;">
                            <div style="width: 60px; height: 60px; background: #1a3a6b; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #ffffff; flex-shrink: 0;">
                                <span style="font-size: 20px; font-weight: 800; line-height: 1;">05</span>
                                <span style="font-size: 10px; font-weight: 600; margin-top: 3px;">OKT</span>
                            </div>
                            <div>
                                <span style="display: inline-block; background: #e8ecf3; color: #1a3a6b; padding: 3px 10px; border-radius: 10px; font-size: 10px; font-weight: 800; margin-bottom: 8px; letter-spacing: 0.5px;">INFO</span>
                                <h4 style="font-size: 16px; font-weight: 700; color: #1a3a6b; margin: 0 0 6px 0;">Program Beasiswa KIP Dibuka</h4>
                                <p style="color: #555; font-size: 14px; line-height: 1.7; margin: 0;">STT Pati membuka program beasiswa KIP dengan potongan biaya kuliah hingga 100% dan uang saku. Cek persyaratannya!</p>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ============================================ -->
                <!-- FAQ -->
                <!-- ============================================ -->
                <div style="background: #ffffff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.06); overflow: hidden;">
                    <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                        <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                            <i class="bi bi-question-circle-fill" style="font-size: 26px; color: #1a3a6b;"></i>
                        </div>
                        <div>
                            <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">FAQ (Pertanyaan Umum)</h3>
                            <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Jawaban dari pertanyaan yang sering ditanyakan</p>
                        </div>
                    </div>
                    <div style="padding: 30px 35px;">

                        <!-- FAQ Item -->
                        <details style="padding: 20px 0; border-bottom: 1px solid #f0f0f0;">
                            <summary style="font-size: 16px; font-weight: 700; color: #1a3a6b; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                                Bagaimana cara mendaftar di STT Pati?
                                <i class="bi bi-plus-circle" style="color: #f4b400; font-size: 20px;"></i>
                            </summary>
                            <p style="color: #555; font-size: 14px; line-height: 1.8; margin: 15px 0 0 0; padding-left: 15px; border-left: 3px solid #f4b400;">Pendaftaran dapat dilakukan secara online melalui website ini di menu <strong>Daftar</strong>. Isi formulir, unggah berkas, dan lakukan pembayaran pendaftaran.</p>
                        </details>

                        <details style="padding: 20px 0; border-bottom: 1px solid #f0f0f0;">
                            <summary style="font-size: 16px; font-weight: 700; color: #1a3a6b; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                                Apa saja syarat pendaftaran?
                                <i class="bi bi-plus-circle" style="color: #f4b400; font-size: 20px;"></i>
                            </summary>
                            <p style="color: #555; font-size: 14px; line-height: 1.8; margin: 15px 0 0 0; padding-left: 15px; border-left: 3px solid #f4b400;">Syarat umum meliputi: lulusan SMA/SMK/MA, nilai rapor minimal 75, dan melengkapi dokumen seperti ijazah/SKL, KK, KTP, dan pas foto. Lihat detail di halaman <a href="/persyaratan-pendaftaran" style="color: #1a3a6b; font-weight: 700;">Persyaratan Pendaftaran</a>.</p>
                        </details>

                        <details style="padding: 20px 0; border-bottom: 1px solid #f0f0f0;">
                            <summary style="font-size: 16px; font-weight: 700; color: #1a3a6b; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                                Kapan jadwal pendaftaran dibuka?
                                <i class="bi bi-plus-circle" style="color: #f4b400; font-size: 20px;"></i>
                            </summary>
                            <p style="color: #555; font-size: 14px; line-height: 1.8; margin: 15px 0 0 0; padding-left: 15px; border-left: 3px solid #f4b400;">Pendaftaran gelombang 1 dibuka mulai November hingga Februari. Gelombang 2 dibuka Maret hingga Juni, dan gelombang 3 dibuka Juli hingga September. Cek halaman <a href="/alur-pendaftaran" style="color: #1a3a6b; font-weight: 700;">Alur Pendaftaran</a>.</p>
                        </details>

                        <details style="padding: 20px 0; border-bottom: 1px solid #f0f0f0;">
                            <summary style="font-size: 16px; font-weight: 700; color: #1a3a6b; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                                Bagaimana cara mengecek hasil seleksi?
                                <i class="bi bi-plus-circle" style="color: #f4b400; font-size: 20px;"></i>
                            </summary>
                            <p style="color: #555; font-size: 14px; line-height: 1.8; margin: 15px 0 0 0; padding-left: 15px; border-left: 3px solid #f4b400;">Hasil seleksi dapat dilihat di halaman <a href="/hasil" style="color: #1a3a6b; font-weight: 700;">Hasil Pendaftaran</a> setelah Anda melakukan pendaftaran dan verifikasi.</p>
                        </details>

                        <details style="padding: 20px 0;">
                            <summary style="font-size: 16px; font-weight: 700; color: #1a3a6b; cursor: pointer; list-style: none; display: flex; justify-content: space-between; align-items: center;">
                                Apakah ada program beasiswa?
                                <i class="bi bi-plus-circle" style="color: #f4b400; font-size: 20px;"></i>
                            </summary>
                            <p style="color: #555; font-size: 14px; line-height: 1.8; margin: 15px 0 0 0; padding-left: 15px; border-left: 3px solid #f4b400;">Ya, tersedia 6 program beasiswa: SNBP, Prestasi, Subsidi Pendidikan, Abdi Negara, KIP, dan Elektro. Detail lengkap cek di halaman <a href="/beasiswa" style="color: #1a3a6b; font-weight: 700;">Beasiswa</a>.</p>
                        </details>

                    </div>
                </div>

                <!-- Tombol Daftar -->
                <div style="text-align: center; margin-top: 50px;">
                    <a href="/daftar" style="display: inline-block; padding: 15px 45px; background: #1a3a6b; color: #ffffff; text-decoration: none; border-radius: 50px; font-weight: 700; font-size: 16px; box-shadow: 0 8px 20px rgba(26, 58, 107, 0.25); transition: all 0.3s;">
                        Daftar Sekarang →
                    </a>
                </div>

            </div>
        </div>
    </section>

    <style>
        details summary::-webkit-details-marker {
            display: none;
        }
        details summary::marker {
            display: none;
        }
        details[open] summary i {
            transform: rotate(45deg);
            transition: transform 0.3s ease;
        }
        details summary i {
            transition: transform 0.3s ease;
        }
        .pengumuman-item:hover {
            transform: translateX(5px);
            transition: all 0.3s ease;
        }
        a[href="/daftar"]:hover {
            background: #f4b400 !important;
            color: #1a3a6b !important;
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(244, 180, 0, 0.4) !important;
        }
    </style>

@endsection