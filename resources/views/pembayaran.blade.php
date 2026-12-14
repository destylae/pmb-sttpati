@extends('layouts.mainDaftar')

@section('title', 'Upload Bukti Pembayaran')

@section('content')
    <style>
        body { background-color: #f4f6f9; }
        .payment-wrapper {
            max-width: 700px;
            margin: 50px auto;
        }
        .payment-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .payment-header {
            background: #1a3a6b; /* Warna Biru Gelap STT Pati */
            color: white;
            padding: 20px 25px;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: 0.5px;
            text-align: center; /* Membuat teks judul berada di tengah */
        }
        .payment-body {
            padding: 30px;
        }
        .form-label {
            font-weight: 700;
            color: #333;
            font-size: 15px;
            margin-bottom: 8px;
        }
        .form-control {
            border: 1px solid #ced4da;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 15px;
        }
        .form-control:focus {
            border-color: #1a3a6b;
            box-shadow: 0 0 0 0.2rem rgba(26, 58, 107, 0.15);
        }
        .input-group-text {
            background: #f8f9fa;
            font-weight: 700;
            color: #555;
        }
        .notes-list {
            list-style: none;
            padding-left: 0;
            margin-top: 10px;
            font-size: 13px;
            color: #dc3545; /* Warna merah peringatan */
            font-weight: 600;
            line-height: 1.8;
        }
        .notes-list li::before {
            content: "• ";
        }
        .btn-upload {
            background: #1a3a6b; /* Tombol biru gelap STT Pati */
            color: white;
            border: none;
            border-radius: 6px;
            padding: 15px;
            font-size: 16px;
            font-weight: 800;
            width: 100%;
            transition: all 0.3s;
        }
        .btn-upload:hover {
            background: #f4b400; /* Warna kuning saat di-hover */
            color: #1a3a6b;
        }
    </style>

    <div class="payment-wrapper">
        <div class="payment-card">
            <!-- Header -->
            <div class="payment-header">
                UPLOAD BUKTI TRANSFER BIAYA PENDAFTARAN
            </div>

            <!-- Body Form -->
            <div class="payment-body">
                <form action="/upload-bukti-bayar" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Tanggal Pembayaran -->
                    <div class="mb-4">
                        <label class="form-label">Tanggal Pembayaran</label>
                        <input type="date" name="tanggal_pembayaran" class="form-control" required>
                    </div>

                    <!-- Nominal Pembayaran -->
                    <div class="mb-4">
                        <label class="form-label">Nominal Pembayaran</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="nominal_pembayaran" class="form-control" placeholder="200000" required>
                        </div>
                    </div>

                    <!-- File Bukti Bayar -->
                    <div class="mb-4">
                        <label class="form-label">File Bukti Bayar</label>
                        <input type="file" name="file_bukti_bayar" class="form-control" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" required style="padding: 9px;">
                        
                        <!-- Catatan Penting -->
                        <ul class="notes-list">
                            <li>Nominal ditulis sesuai bukti transfer, tanpa biaya admin bank.</li>
                            <li>Bukti pembayaran diunggah per bukti transfer.</li>
                            <li>Ukuran file maksimal 4 MB.</li>
                            <li>Format yang didukung: Gambar (*.jpg, *.png) dan dokumen (*.doc, *.docx, *.pdf).</li>
                            <li>Verifikasi pembayaran diproses maksimal 3 hari kerja.</li>
                        </ul>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit" class="btn-upload mt-3">
                        UPLOAD DATA
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection