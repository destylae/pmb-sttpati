@extends('layouts.main')

@section('content')

    <!-- Page Header -->
    <section style="padding: 130px 0 50px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <!-- Dekorasi -->
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>
        
        <div class="container position-relative">
            <h1 style="font-size: 38px; font-weight: 800; color: #ffffff; margin: 0 0 10px 0;">Biaya Pendidikan</h1>
        </div>
    </section>

    <!-- Konten -->
    <section style="padding: 50px 0 60px 0; background: #f8f9fa;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-11">

                    <!-- Card 1: Tabel Biaya -->
                    <div style="background: #ffffff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden;">
                        
                        <!-- Header Card -->
                        <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                                    <i class="bi bi-table" style="font-size: 26px; color: #1a3a6b;"></i>
                                </div>
                                <div>
                                    <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Rincian Biaya per Program Studi</h3>
                                    <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Biaya kuliah berdasarkan program studi dan kelas</p>
                                </div>
                            </div>
                            <span style="background: #f4b400; color: #1a3a6b; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700;">TA 2027/2028</span>
                        </div>

                        <!-- Body Tabel -->
                        <div style="padding: 0; overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; min-width: 750px;">
                                <thead>
                                    <tr style="background: #f8f9fa; border-bottom: 2px solid #e5e5e5;">
                                        <th style="padding: 18px 20px; text-align: left; font-size: 13px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: 0.5px;">Program Studi</th>
                                        <th style="padding: 18px 20px; text-align: center; font-size: 13px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: 0.5px;">Kelas</th>
                                        <th style="padding: 18px 20px; text-align: center; font-size: 13px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: 0.5px;">SPI<br><span style="font-size: 10px; font-weight: 400; color: #888;">(semester 1-4)</span></th>
                                        <th style="padding: 18px 20px; text-align: center; font-size: 13px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: 0.5px;">Biaya Akademik</th>
                                        <th style="padding: 18px 20px; text-align: center; font-size: 13px; font-weight: 700; color: #1a3a6b; text-transform: uppercase; letter-spacing: 0.5px;">Total<br><span style="font-size: 10px; font-weight: 400; color: #888;">(semester pertama)</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Informatika -->
                                    <tr style="background: #ffffff;">
                                        <td rowspan="2" style="padding: 18px 20px; vertical-align: top; border-bottom: 2px solid #e5e5e5; border-right: 1px solid #f0f0f0;">
                                            <div style="font-weight: 700; color: #1a3a6b; font-size: 15px;">S1 - INFORMATIKA</div>
                                            <div style="color: #f4b400; font-size: 12px; font-weight: 600; margin-top: 4px;">Akreditasi Baik</div>
                                        </td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Reguler</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 4.400.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 5.400.000</td>
                                    </tr>
                                    <tr style="background: #fafafa; border-bottom: 2px solid #e5e5e5;">
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Khusus</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Rp 4.800.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center;">Rp 5.800.000</td>
                                    </tr>

                                    <!-- Teknik Elektro -->
                                    <tr style="background: #ffffff;">
                                        <td rowspan="2" style="padding: 18px 20px; vertical-align: top; border-bottom: 2px solid #e5e5e5; border-right: 1px solid #f0f0f0;">
                                            <div style="font-weight: 700; color: #1a3a6b; font-size: 15px;">S1 - TEKNIK ELEKTRO</div>
                                            <div style="color: #f4b400; font-size: 12px; font-weight: 600; margin-top: 4px;">Akreditasi Baik</div>
                                        </td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Reguler</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 4.300.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 5.300.000</td>
                                    </tr>
                                    <tr style="background: #fafafa; border-bottom: 2px solid #e5e5e5;">
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Khusus</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Rp 4.700.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center;">Rp 5.700.000</td>
                                    </tr>

                                    <!-- Manajemen -->
                                    <tr style="background: #ffffff;">
                                        <td rowspan="3" style="padding: 18px 20px; vertical-align: top; border-bottom: 2px solid #e5e5e5; border-right: 1px solid #f0f0f0;">
                                            <div style="font-weight: 700; color: #1a3a6b; font-size: 15px;">S1 - MANAJEMEN*</div>
                                            <div style="color: #f4b400; font-size: 12px; font-weight: 600; margin-top: 4px;">Akreditasi Baik Sekali</div>
                                        </td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Reguler</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 2.800.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 3.800.000</td>
                                    </tr>
                                    <tr style="background: #fafafa;">
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Khusus</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 3.300.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center; border-bottom: 1px solid #f0f0f0;">Rp 4.300.000</td>
                                    </tr>
                                    <tr style="background: #ffffff;">
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">RPL</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Rp 1.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 14px; font-weight: 600; text-align: center;">Rp 3.000.000</td>
                                        <td style="padding: 18px 20px; color: #1a3a6b; font-size: 15px; font-weight: 700; text-align: center;">Rp 4.000.000</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div style="padding: 15px 20px; background: #f8f9fa; border-top: 1px solid #e5e5e5;">
                                <p style="margin: 0; color: #999; font-size: 12px; font-style: italic;">
                                    *STIE Anindyaguna &nbsp;&nbsp; **untuk paket 20 SKS
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Diskon -->
                    <div style="background: #ffffff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden; margin-top: 30px;">
                        <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                            <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                                <i class="bi bi-gift" style="font-size: 26px; color: #1a3a6b;"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Diskon Pendaftaran</h3>
                                <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Potongan biaya untuk pendaftar awal</p>
                            </div>
                        </div>
                        <div style="padding: 35px;">
                            
                            <!-- Diskon Card Grid -->
                            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px;">
                                
                <!-- Gelombang 1 -->
                <div style="padding: 30px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 12px; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: rgba(244, 180, 0, 0.2); border-radius: 50%;"></div>
                    <div style="position: relative;">
                        <span style="display: inline-block; background: #f4b400; color: #1a3a6b; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 15px;">GELOMBANG 1</span>
                        <div style="color: #ffffff; font-size: 14px; font-weight: 500; margin-bottom: 10px;">1 Nov – 28 Feb</div>
                        <div style="color: #f4b400; font-size: 36px; font-weight: 800; line-height: 1; display: flex; align-items: flex-end; gap: 8px;">
                            DISKON 50%
                            <span style="color: #ffffff; opacity: 0.8; font-size: 14px; font-weight: 500; margin-bottom: 5px;">dari total biaya</span>
                        </div>
                    </div>
                </div>

                <!-- Gelombang 2 -->
                <div style="padding: 30px; background: linear-gradient(135deg, #f4b400 0%, #ffc107 100%); border-radius: 12px; position: relative; overflow: hidden;">
                    <div style="position: absolute; top: -30px; right: -30px; width: 100px; height: 100px; background: rgba(26, 58, 107, 0.15); border-radius: 50%;"></div>
                    <div style="position: relative;">
                        <span style="display: inline-block; background: #1a3a6b; color: #ffffff; padding: 5px 15px; border-radius: 20px; font-size: 12px; font-weight: 700; margin-bottom: 15px;">GELOMBANG 2</span>
                        <div style="color: #1a3a6b; font-size: 14px; font-weight: 500; margin-bottom: 10px;">1 Mar – 30 Jun</div>
                        <div style="color: #1a3a6b; font-size: 36px; font-weight: 800; line-height: 1; display: flex; align-items: flex-end; gap: 8px;">
                            DISKON 20%
                            <span style="color: #1a3a6b; opacity: 0.8; font-size: 14px; font-weight: 500; margin-bottom: 5px;">dari total biaya</span>
                        </div>
                    </div>
                </div>

                            </div>

                            <!-- BAGIAN YANG DIUBAH: Tautan WhatsApp -->
                            <div style="margin-top: 25px; padding: 20px 25px; background: #fff8e1; border-left: 4px solid #f4b400; border-radius: 8px;">
                                <p style="margin: 0; color: #1a3a6b; font-size: 16px; font-weight: 600; line-height: 1.7;">
                                    <strong>Biaya kuliah bisa dicicil!</strong> Konsultasi gratis via hotline 
                                    <a href="https://wa.me/628971329888" target="_blank" style="color: #1a3a6b; text-decoration: underline; font-weight: 800; transition: all 0.3s;" onmouseover="this.style.color='#25D366'" onmouseout="this.style.color='#1a3a6b'">
                                        <i class="bi bi-whatsapp" style="font-size: 18px;"></i> 0897-1329-888
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection