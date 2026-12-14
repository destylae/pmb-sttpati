<footer id="footer" style="background: #0f2647; color: #ffffff; padding: 60px 0 0 0;">

    <div class="container">

        <!-- 3 Kolom -->
        <div class="row" style="padding-bottom: 40px;">

            <!-- KOLOM 1: Alamat + Logo -->
            <div class="col-lg-5 col-md-12 mb-4">
                <h4 style="font-size: 17px; font-weight: 700; color: #ffffff; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 3px solid #f4b400; display: inline-block;">PMB SEKOLAH TINGGI TEKNIK PATI</h4>

                <p style="color: #ffffff; font-size: 14px; font-weight: 600; line-height: 1.8; margin: 0 0 20px 0;">
                    <i class="bi bi-geo-alt-fill" style="color: #f4b400; margin-right: 10px;"></i>
                    Jl. Raya Pati Trangkil KM.4,5 Ngepungrojo,<br>
                    <span style="margin-left: 25px;">Kec. Pati, Kabupaten Pati, Jawa Tengah</span>
                </p>

                <!-- Logo Row -->
                <div style="display: flex; align-items: center; gap: 20px; flex-wrap: wrap; margin-top: 20px;">
                    <img src="{{ asset('assets/img/logo-stt.png') }}" alt="STT Pati" style="height: 55px;">
                    <img src="{{ asset('assets/img/akreditasi.png') }}" alt="Akreditasi BAIK" style="height: 55px;" onerror="this.style.display='none'">
                    <img src="{{ asset('assets/img/slogan.png') }}" alt="To Be Technopreneur" style="height: 40px;" onerror="this.style.display='none'">
                </div>
            </div>

            <!-- KOLOM 2: Kontak -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h4 style="font-size: 17px; font-weight: 700; color: #ffffff; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 3px solid #f4b400; display: inline-block;">Hubungi Kami</h4>
                
                <!-- BAGIAN YANG DIUBAH: Tautan Email ke Yahoo Mail -->
                <p style="color: #b8c5d6; font-size: 14px; line-height: 1.8; margin-bottom: 15px;">
                    <i class="bi bi-envelope-fill" style="color: #f4b400; margin-right: 10px;"></i>
                    <a href="https://compose.mail.yahoo.com/?to=sttpati@yahoo.com" target="_blank" style="color: #b8c5d6; text-decoration: none;">sttpati@yahoo.com</a>
                </p>
                
                <p style="color: #b8c5d6; font-size: 14px; line-height: 1.8; margin-bottom: 15px;">
                    <i class="bi bi-whatsapp" style="color: #f4b400; margin-right: 10px;"></i>
                    <a href="https://wa.me/628971329888" target="_blank" style="color: #b8c5d6; text-decoration: none;">0897-1329-888</a>
                </p>

                <p style="color: #b8c5d6; font-size: 14px; line-height: 1.8; margin-bottom: 0;">
                    <i class="bi bi-globe" style="color: #f4b400; margin-right: 10px;"></i>
                    <a href="https://sttp.ac.id/" target="_blank" style="color: #b8c5d6; text-decoration: none;">sttp.ac.id</a>
                </p>
            </div>

            <!-- KOLOM 3: Sosmed Card -->
            <div class="col-lg-4 col-md-6 mb-4">
                <h4 style="font-size: 17px; font-weight: 700; color: #ffffff; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 3px solid #f4b400; display: inline-block;">Social Media</h4>
                
                <div class="row g-2">
                    
                    <!-- Instagram -->
                    <div class="col-6 mb-2">
                        <a href="https://www.instagram.com/pmb.sttpati?fqnt=MTlteW14NzBiZ21k" target="_blank" style="text-decoration: none; display: block;">
                            <div class="sosmed-card">
                                <div class="sosmed-icon">
                                    <i class="bi bi-instagram"></i>
                                </div>
                                <span class="sosmed-name">pmb.sttpati</span>
                            </div>
                        </a>
                    </div>

                    <!-- TikTok -->
                    <div class="col-6 mb-2">
                        <a href="https://www.tiktok.com/@sttpati.pmb?_r=1&_t=ZS-9CD2nOwr1zI" target="_blank" style="text-decoration: none; display: block;">
                            <div class="sosmed-card">
                                <div class="sosmed-icon">
                                    <i class="bi bi-tiktok"></i>
                                </div>
                                <span class="sosmed-name">sttpati.pmb</span>
                            </div>
                        </a>
                    </div>

                    <!-- Facebook -->
                    <div class="col-6 mb-2">
                        <a href="https://facebook.com/sttpati" target="_blank" style="text-decoration: none; display: block;">
                            <div class="sosmed-card">
                                <div class="sosmed-icon">
                                    <i class="bi bi-facebook"></i>
                                </div>
                                <span class="sosmed-name">sttpati</span>
                            </div>
                        </a>
                    </div>

                    <!-- YouTube -->
                    <div class="col-6 mb-2">
                        <a href="https://youtube.com/@sttpati?si=LunGvOMBJw6z5lGv" target="_blank" style="text-decoration: none; display: block;">
                            <div class="sosmed-card">
                                <div class="sosmed-icon">
                                    <i class="bi bi-youtube"></i>
                                </div>
                                <span class="sosmed-name">sttpati</span>
                            </div>
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- Copyright Bar -->
    <div style="background: #0a1d36; padding: 20px 0; border-top: 1px solid #1a3a6b;">
        <div class="container">
            <div class="text-center" style="color: #8fa3bf; font-size: 13px;">
                &copy; Copyright 2026 <strong style="color: #ffffff;">PMB Sekolah Tinggi Teknik Pati</strong>. All Rights Reserved.
            </div>
        </div>
    </div>

</footer>

<style>
    /* Sosmed Card Style */
    .sosmed-card {
        background: rgba(244, 180, 0, 0.08);
        border: 1px solid rgba(244, 180, 0, 0.2);
        border-radius: 50px;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        transition: all 0.3s ease;
    }
    .sosmed-icon {
        width: 32px;
        height: 32px;
        background: #f4b400;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }
    .sosmed-icon i {
        font-size: 16px;
        color: #1a3a6b;
    }
    .sosmed-name {
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
    }
    .sosmed-card:hover {
        background: rgba(244, 180, 0, 0.15);
        border-color: rgba(244, 180, 0, 0.5);
        transform: translateY(-3px);
    }
    .sosmed-card:hover .sosmed-icon {
        background: #ffc107;
    }
    
    /* Link hover */
    #footer a:hover {
        color: #f4b400 !important;
    }
</style>