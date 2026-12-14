@extends('layouts.main')

@section('content')

    <!-- Page Header -->
    <section style="padding: 130px 0 60px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <!-- Dekorasi -->
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>
        <div style="position: absolute; top: 50%; left: 5%; font-size: 200px; color: rgba(255,255,255,0.03); font-weight: 900; line-height: 1;">🎓</div>
        
        <div class="container position-relative">
            <div style="display: inline-block; padding: 6px 18px; background: #f4b400; color: #1a3a6b; border-radius: 20px; font-size: 12px; font-weight: 800; letter-spacing: 1px; margin-bottom: 20px;">PROGRAM BEASISWA</div>
            <h1 style="font-size: 42px; font-weight: 800; color: #ffffff; margin: 0 0 15px 0; line-height: 1.2;">Daftar Beasiswa Mahasiswa Baru</h1>
            <!-- Teks Header Diubah -->
            <p style="color: #ffffff; opacity: 0.8; font-size: 16px; margin: 0; max-width: 500px;">5 program beasiswa untuk mendukung studi Anda di STT Pati</p>
        </div>
    </section>

    <!-- Konten -->
    <section style="padding: 70px 0; background: #f8f9fa; position: relative;">
        <div class="container">
            <div style="max-width: 1150px; margin: 0 auto;">

                <!-- Grid 2 Kolom -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(500px, 1fr)); gap: 25px;">

                    <!-- 1. Beasiswa SNBP -->
                    <div class="beasiswa-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; position: relative; transition: all 0.4s;">
                        <div style="position: absolute; top: -20px; right: -10px; font-size: 140px; font-weight: 900; color: #f0f4f8; line-height: 1; pointer-events: none;">01</div>
                        
                        <div style="padding: 35px; position: relative;">
                            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                                <div style="width: 65px; height: 65px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0; box-shadow: 0 8px 20px rgba(26, 58, 107, 0.25);">
                                    <i class="bi bi-award-fill" style="font-size: 32px; color: #f4b400;"></i>
                                </div>
                                <div>
                                    <h4 style="font-size: 20px; font-weight: 800; color: #1a3a6b; margin: 0 0 4px 0;">Beasiswa SNBP</h4>
                                    <span style="font-size: 12px; color: #f4b400; font-weight: 700; letter-spacing: 0.5px;">SELEKSI NASIONAL BERBASIS PRESTASI</span>
                                </div>
                            </div>
                            <p style="color: #555; font-size: 14px; margin: 0; line-height: 1.8;">Bagi siswa yang pernah mengikuti seleksi SNBP berhak mendapatkan beasiswa ini.</p>
                        </div>
                    </div>

                    <!-- 2. Beasiswa Prestasi (POPULER) -->
                    <div class="beasiswa-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; position: relative; transition: all 0.4s; border: 2px solid #f4b400;">
                        <span style="position: absolute; top: 20px; right: 20px; background: #f4b400; color: #1a3a6b; padding: 6px 16px; border-radius: 20px; font-size: 10px; font-weight: 900; letter-spacing: 1px; z-index: 2;">⭐ POPULER</span>
                        <div style="position: absolute; top: -20px; right: -10px; font-size: 140px; font-weight: 900; color: #fff8e1; line-height: 1; pointer-events: none;">02</div>
                        
                        <div style="padding: 35px; position: relative;">
                            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                                <div style="width: 65px; height: 65px; background: linear-gradient(135deg, #f4b400 0%, #ffc107 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0; box-shadow: 0 8px 20px rgba(244, 180, 0, 0.3);">
                                    <i class="bi bi-trophy-fill" style="font-size: 32px; color: #1a3a6b;"></i>
                                </div>
                                <div>
                                    <h4 style="font-size: 20px; font-weight: 800; color: #1a3a6b; margin: 0 0 4px 0;">Beasiswa Prestasi</h4>
                                    <span style="font-size: 12px; color: #f4b400; font-weight: 700; letter-spacing: 0.5px;">3 KATEGORI PRESTASI</span>
                                </div>
                            </div>
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                <li style="padding: 6px 0; display: flex; align-items: flex-start;">
                                    <span style="color: #f4b400; font-weight: 800; margin-right: 10px; font-size: 14px;">A.</span>
                                    <span style="color: #555; font-size: 13px; line-height: 1.7;"><strong style="color: #1a3a6b;">Prestasi:</strong> Sertifikat prestasi tingkat Kabupaten, Provinsi, atau Nasional.</span>
                                </li>
                                <li style="padding: 6px 0; display: flex; align-items: flex-start;">
                                    <span style="color: #f4b400; font-weight: 800; margin-right: 10px; font-size: 14px;">B.</span>
                                    <span style="color: #555; font-size: 13px; line-height: 1.7;"><strong style="color: #1a3a6b;">Organisasi:</strong> Pengalaman organisasi sebagai pengurus (min. 1 tahun).</span>
                                </li>
                                <li style="padding: 6px 0; display: flex; align-items: flex-start;">
                                    <span style="color: #f4b400; font-weight: 800; margin-right: 10px; font-size: 14px;">C.</span>
                                    <span style="color: #555; font-size: 13px; line-height: 1.7;"><strong style="color: #1a3a6b;">Tahfidz Qur'an:</strong> Minimal hafal 10 Juz.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- 3. Beasiswa Subsidi Pendidikan -->
                    <div class="beasiswa-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; position: relative; transition: all 0.4s;">
                        <div style="position: absolute; top: -20px; right: -10px; font-size: 140px; font-weight: 900; color: #f0f4f8; line-height: 1; pointer-events: none;">03</div>
                        
                        <div style="padding: 35px; position: relative;">
                            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                                <div style="width: 65px; height: 65px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0; box-shadow: 0 8px 20px rgba(26, 58, 107, 0.25);">
                                    <i class="bi bi-wallet2" style="font-size: 32px; color: #f4b400;"></i>
                                </div>
                                <div>
                                    <h4 style="font-size: 20px; font-weight: 800; color: #1a3a6b; margin: 0 0 4px 0;">Beasiswa Subsidi Pendidikan</h4>
                                    <span style="font-size: 12px; color: #f4b400; font-weight: 700; letter-spacing: 0.5px;">BANTUAN BIAYA PENDIDIKAN</span>
                                </div>
                            </div>
                            <p style="color: #555; font-size: 14px; margin: 0; line-height: 1.8;">Bantuan biaya pendidikan up to <strong style="color: #1a3a6b; font-size: 18px;">50%</strong> sampai lulus.</p>
                        </div>
                    </div>

                    <!-- 4. Beasiswa KIP (FULL 100%) -->
                    <div class="beasiswa-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; position: relative; transition: all 0.4s; border: 2px solid #f4b400;">
                        <span style="position: absolute; top: 20px; right: 20px; background: #f4b400; color: #1a3a6b; padding: 6px 16px; border-radius: 20px; font-size: 10px; font-weight: 900; letter-spacing: 1px; z-index: 2;">🔥 FULL 100%</span>
                        <div style="position: absolute; top: -20px; right: -10px; font-size: 140px; font-weight: 900; color: #fff8e1; line-height: 1; pointer-events: none;">04</div>
                        
                        <div style="padding: 35px; position: relative;">
                            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                                <div style="width: 65px; height: 65px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0; box-shadow: 0 8px 20px rgba(26, 58, 107, 0.25);">
                                    <i class="bi bi-patch-check-fill" style="font-size: 32px; color: #f4b400;"></i>
                                </div>
                                <div>
                                    <h4 style="font-size: 20px; font-weight: 800; color: #1a3a6b; margin: 0 0 4px 0;">Beasiswa KIP</h4>
                                    <span style="font-size: 12px; color: #f4b400; font-weight: 700; letter-spacing: 0.5px;">KARTU INDONESIA PINTAR</span>
                                </div>
                            </div>
                            <p style="color: #555; font-size: 14px; margin: 0; line-height: 1.8;">Beasiswa <strong style="color: #1a3a6b; font-size: 18px;">Full 100%</strong> dan mendapatkan uang saku sampai lulus.</p>
                        </div>
                    </div>

                    <!-- 5. Beasiswa Elektro -->
                    <div class="beasiswa-card" style="background: #ffffff; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.06); overflow: hidden; position: relative; transition: all 0.4s;">
                        <div style="position: absolute; top: -20px; right: -10px; font-size: 140px; font-weight: 900; color: #f0f4f8; line-height: 1; pointer-events: none;">05</div>
                        
                        <div style="padding: 35px; position: relative;">
                            <div style="display: flex; align-items: center; margin-bottom: 20px;">
                                <div style="width: 65px; height: 65px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 16px; display: flex; align-items: center; justify-content: center; margin-right: 20px; flex-shrink: 0; box-shadow: 0 8px 20px rgba(26, 58, 107, 0.25);">
                                    <i class="bi bi-lightning-charge-fill" style="font-size: 32px; color: #f4b400;"></i>
                                </div>
                                <div>
                                    <h4 style="font-size: 20px; font-weight: 800; color: #1a3a6b; margin: 0 0 4px 0;">Beasiswa Elektro</h4>
                                    <span style="font-size: 12px; color: #f4b400; font-weight: 700; letter-spacing: 0.5px;">KHUSUS PRODI TEKNIK ELEKTRO</span>
                                </div>
                            </div>
                            <p style="color: #555; font-size: 14px; margin: 0; line-height: 1.8;">Beasiswa khusus untuk prodi Teknik Elektro sampai lulus.</p>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>

    <style>
        .beasiswa-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12) !important;
        }
        @media (max-width: 768px) {
            div[style*="grid-template-columns: repeat(auto-fit, minmax(500px"] {
                grid-template-columns: 1fr !important;
            }
        }
    </style>

@endsection