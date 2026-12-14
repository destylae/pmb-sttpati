@extends('layouts.main')

@section('content')

    <!-- Page Header -->
    <section style="padding: 130px 0 50px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <!-- Dekorasi -->
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>
        
        <div class="container position-relative">
            <h1 style="font-size: 38px; font-weight: 800; color: #ffffff; margin: 0 0 10px 0;">Pemberkasan Mahasiswa Baru</h1>
        </div>
    </section>

    <!-- Konten -->
    <section style="padding: 50px 0 60px 0; background: #f8f9fa;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <!-- Card 1: Prasyarat -->
                    <div style="background: #ffffff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden;">
                        <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                            <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                                <i class="bi bi-info-circle" style="font-size: 26px; color: #1a3a6b;"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Prasyarat Pemberkasan</h3>
                                <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Syarat wajib sebelum melakukan pemberkasan</p>
                            </div>
                        </div>
                        <div style="padding: 35px;">
                            <div style="padding: 25px 30px; background: #fff8e1; border-left: 5px solid #f4b400; border-radius: 10px;">
                                <p style="color: #1a3a6b; font-size: 16px; line-height: 1.9; margin: 0; font-weight: 600;">
                                    Mahasiswa yang melakukan pemberkasan <strong style="color: #d32f2f;">wajib telah melakukan pembayaran registrasi</strong> dan <strong style="color: #d32f2f;">memiliki NIM (Nomor Induk Mahasiswa)</strong> yang tertera pada kwitansi registrasi (dicetak melalui menu Pembayaran).
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Syarat & Dokumen -->
                    <div style="background: #ffffff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden; margin-top: 30px;">
                        <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center; justify-content: space-between;">
                            <div style="display: flex; align-items: center;">
                                <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                                    <i class="bi bi-file-earmark-text" style="font-size: 26px; color: #1a3a6b;"></i>
                                </div>
                                <div>
                                    <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Syarat &amp; Dokumen Pemberkasan</h3>
                                </div>
                            </div>
                            <span style="background: #f4b400; color: #1a3a6b; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 700;">7 DOKUMEN</span>
                        </div>
                        <div style="padding: 35px;">
                            <ul style="list-style: none; padding: 0; margin: 0;">
                                <li style="padding: 16px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">1</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Formulir Pemberkasan <em style="color: #999; font-weight: 400;">(form terlampir)</em></span>
                                </li>
                                <li style="padding: 16px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">2</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Surat Kesanggupan Mengumpulkan Ijazah <em style="color: #999; font-weight: 400;">(jika ijazah belum tersedia)</em></span>
                                </li>
                                <li style="padding: 16px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">3</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Fotokopi legalisir Surat Keterangan Lulus (SKL) atau file SKL dicetak berwarna</span>
                                </li>
                                <li style="padding: 16px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">4</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Fotokopi legalisir Ijazah SMA/SMK atau file ijazah dicetak berwarna</span>
                                </li>
                                <li style="padding: 16px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">5</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Fotokopi Kartu Keluarga (KK)</span>
                                </li>
                                <li style="padding: 16px 0; border-bottom: 1px solid #f0f0f0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">6</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Fotokopi KTP berwarna atau file KTP dicetak berwarna</span>
                                </li>
                                <li style="padding: 16px 0; display: flex; align-items: flex-start;">
                                    <div style="width: 30px; height: 30px; background: #1a3a6b; color: #ffffff; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px; flex-shrink: 0; margin-right: 15px; margin-top: 2px;">7</div>
                                    <span style="color: #1a3a6b; font-size: 16px; line-height: 1.7; font-weight: 600;">Surat Pernyataan Bebas Narkoba <em style="color: #999; font-weight: 400;">(form terlampir)</em></span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Card 3: Waktu Pengumpulan -->
                    <div style="background: #ffffff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden; margin-top: 30px;">
                        <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                            <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                                <i class="bi bi-calendar-event" style="font-size: 26px; color: #1a3a6b;"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Waktu Pengumpulan Pemberkasan</h3>
                                <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Jadwal berdasarkan gelombang pendaftaran</p>
                            </div>
                        </div>
                        <div style="padding: 35px;">
                            
                            <!-- Jadwal Gelombang -->
                            <table style="width: 100%; border-collapse: collapse; margin-bottom: 30px;">
                                <tbody>
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td style="padding: 15px 0; font-weight: 700; color: #1a3a6b; font-size: 16px; width: 40%;">Gelombang 1</td>
                                        <td style="padding: 15px 0; color: #1a3a6b; font-size: 16px; font-weight: 600;">01 November – 28 Februari 2027</td>
                                    </tr>
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td style="padding: 15px 0; font-weight: 700; color: #1a3a6b; font-size: 16px;">Gelombang 2</td>
                                        <td style="padding: 15px 0; color: #1a3a6b; font-size: 16px; font-weight: 600;">01 Maret – 30 Juni 2027</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 15px 0; font-weight: 700; color: #1a3a6b; font-size: 16px;">Gelombang 3</td>
                                        <td style="padding: 15px 0; color: #1a3a6b; font-size: 16px; font-weight: 600;">01 Juli – 30 September 2027</td>
                                    </tr>
                                </tbody>
                            </table>

                            <!-- Jam Pelayanan -->
                            <h5 style="font-size: 16px; font-weight: 700; color: #1a3a6b; margin: 0 0 15px 0; padding-top: 25px; border-top: 2px dashed #e0e0e0;">
                                Jam Pelayanan
                            </h5>

                            <table style="width: 100%; border-collapse: collapse;">
                                <tbody>
                                    <tr style="border-bottom: 1px solid #f0f0f0;">
                                        <td style="padding: 15px 0; font-weight: 700; color: #1a3a6b; font-size: 16px; width: 40%;">Senin – Minggu</td>
                                        <td style="padding: 15px 0; color: #1a3a6b; font-size: 16px; font-weight: 600;">08.00 – 16.00 WIB</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 15px 0; font-weight: 700; color: #1a3a6b; font-size: 16px;">Hari Libur Nasional</td>
                                        <td style="padding: 15px 0; color: #d32f2f; font-weight: 700; font-size: 16px;">Tutup</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Card 4: Tempat Pengumpulan -->
                    <div style="background: #ffffff; border-radius: 15px; box-shadow: 0 8px 30px rgba(0,0,0,0.08); overflow: hidden; margin-top: 30px;">
                        <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                            <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                                <i class="bi bi-geo-alt" style="font-size: 26px; color: #1a3a6b;"></i>
                            </div>
                            <div>
                                <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Tempat Pengumpulan Pemberkasan</h3>
                            </div>
                        </div>
                        <div style="padding: 35px;">
                            <div style="padding: 25px 30px; background: #f8f9fa; border-left: 5px solid #1a3a6b; border-radius: 10px;">
                                <p style="color: #1a3a6b; font-size: 16px; margin: 0; line-height: 1.9; font-weight: 600;">
                                    Ruang Administrasi Akademik<br>
                                    Sekolah Tinggi Teknik Pati
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

@endsection