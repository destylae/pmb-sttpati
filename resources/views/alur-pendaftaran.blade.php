@extends('layouts.main')

@section('title', 'Alur & Jadwal Pendaftaran')

@section('content')

    <!-- Page Header -->
    <section style="padding: 130px 0 50px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <!-- Dekorasi -->
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>
        
        <div class="container position-relative text-left">
            <h1 style="font-size: 38px; font-weight: 800; color: #ffffff; margin: 0 0 10px 0;">Alur Pendaftaran</h1>
        </div>
    </section>

<!-- Konten -->
<section style="padding: 80px 0; background: #f8f9fa; position: relative; overflow: hidden;">
    
    <!-- ========================================== -->
    <!-- HIASAN KIRI & KANAN (Menyala & Beranimasi) -->
    <!-- ========================================== -->
    
    <!-- KIRI: Lingkaran Bercahaya (Glow) -->
    <div class="d-none d-xl-block" style="position: absolute; top: 10%; left: -5%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(244, 180, 0, 0.25) 0%, rgba(244, 180, 0, 0) 70%); border-radius: 50%; z-index: 0;"></div>
    
    <!-- KIRI: Balok Kaca Berwarna Biru Tegas -->
    <div class="d-none d-xl-block animasi-mengambang" style="position: absolute; top: 30%; left: 3%; width: 120px; height: 250px; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); border-radius: 20px; transform: rotate(-12deg); z-index: 0; box-shadow: 20px 20px 50px rgba(26,58,107,0.3); opacity: 0.9;"></div>
    
    <!-- KIRI: Pola Titik-titik Menyala -->
    <div class="d-none d-lg-block" style="position: absolute; bottom: 15%; left: 8%; width: 120px; height: 120px; background-image: radial-gradient(#f4b400 3px, transparent 3px); background-size: 20px 20px; opacity: 0.6; z-index: 0;"></div>

    <!-- KANAN: Lingkaran Putus-putus Berputar (Warna Kuning) -->
    <div class="d-none d-xl-block animasi-putar" style="position: absolute; top: 15%; right: 2%; width: 220px; height: 220px; border: 4px dashed #f4b400; border-radius: 50%; z-index: 0; opacity: 0.8;"></div>
    
    <!-- KANAN: Balok Kaca Berwarna Kuning Tegas -->
    <div class="d-none d-xl-block animasi-mengambang" style="position: absolute; bottom: 20%; right: 4%; width: 150px; height: 150px; background: linear-gradient(135deg, #f4b400 0%, #ffc107 100%); border-radius: 30px; transform: rotate(15deg); z-index: 0; box-shadow: -20px 20px 50px rgba(244,180,0,0.4);"></div>

    <!-- KANAN: Efek Cahaya Bawah Kanan -->
    <div class="d-none d-xl-block" style="position: absolute; bottom: -10%; right: -5%; width: 350px; height: 350px; background: radial-gradient(circle, rgba(26, 58, 107, 0.15) 0%, rgba(26, 58, 107, 0) 70%); border-radius: 50%; z-index: 0;"></div>


    <!-- ========================================== -->
    <!-- KONTEN UTAMA POSTER                        -->
    <!-- ========================================== -->
    <div class="container position-relative" style="z-index: 1;">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                <!-- Poster 1: Alur Pendaftaran -->
                <div class="text-center" style="margin-bottom: 70px;">
                    
                    <!-- Bingkai dengan bayangan tebal menyala -->
                    <div style="background: #ffffff; padding: 15px; border-radius: 24px; box-shadow: 0 20px 50px rgba(26,58,107,0.15); display: inline-block; max-width: 100%; border: 1px solid #eaeaea; transition: transform 0.3s;">
                        <img src="{{ asset('assets/img/alur-pendaftaran.png') }}" 
                             alt="Poster Alur Pendaftaran PMB STT Pati" 
                             class="img-fluid" 
                             style="border-radius: 16px; display: block; max-width: 100%; height: auto;">
                    </div>
                </div>
                
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Animasi CSS -->
<style>
    /* Animasi Mengambang untuk Balok */
    @keyframes mengambang {
        0% { transform: translateY(0px) rotate(-12deg); }
        50% { transform: translateY(-15px) rotate(-12deg); }
        100% { transform: translateY(0px) rotate(-12deg); }
    }
    
    @keyframes mengambang-kuning {
        0% { transform: translateY(0px) rotate(15deg); }
        50% { transform: translateY(-15px) rotate(15deg); }
        100% { transform: translateY(0px) rotate(15deg); }
    }

    /* Animasi Berputar untuk Lingkaran */
    @keyframes putar {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Penerapan Animasi */
    .animasi-mengambang:nth-of-type(2) {
        animation: mengambang 6s ease-in-out infinite;
    }
    
    .animasi-mengambang:nth-of-type(5) {
        animation: mengambang-kuning 6s ease-in-out infinite 1s;
    }

    .animasi-putar {
        animation: putar 25s linear infinite;
    }
</style>