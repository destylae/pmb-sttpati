@extends('admin.layouts.main')
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Calon Siswa</h1>
        <p class="mb-4">
            Tambah Data Calon Siswa
        </p>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Form Data Calon Siswa</h6>
            </div>
            <div class="card-body">
                <a href="/admin/mendaftar" class="btn btn-warning mb-2">Back</a>
                <form action="/admin/mendaftar/store" method="POST">
                    @method('POST')
                    @csrf
                    <div class="row">
                        <div class="col-6 mb-3">
                            <div class="form-group">
                                <label class="form-label">Nama</label>
                                <input type="text" name="name" class="form-control" autocomplete="off" autofocus
                                    required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="form-group">
                                <label class="form-label">NISN</label>
                                <input type="number" name="nisn" class="form-control" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="form-group">
                                <label class="form-label">No Telepon</label>
                                <input type="number" name="no_telp" class="form-control" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="form-group">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" autocomplete="off" required>
                            </div>
                        </div>
                        <div class="col-md-1 mb-3">
                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jk" class="form-control">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">Agama</label>
                                <select name="agama" class="form-control">
                                    <option value="islam">Islam</option>
                                    <option value="kristen">Kristen</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-4 mb-3">
                            <div class="form-group">
                                <label class="form-label">Asal Sekolah</label>
                                <input type="text" name="asal_sekolah" class="form-control" autocomplete="off">
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label class="form-label">Jurusan</label>
                                <select name="jurusan" class="form-control">
                                    <option value="ipa">IPA</option>
                                    <option value="ips">IPS</option>
                                    <option value="bahasa">Bahasa</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label class="form-label font-weight-bold">Kriteria Penilaian SAW (C1 - C4)</label>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">C1 Rata-rata Rapor</label>
                                <input type="number" name="nilai_rata_rata" class="form-control" autocomplete="off"
                                    min="0" max="100" step="0.01" placeholder="Contoh: 85.5" required>
                                <small class="text-muted">Benefit &middot; skala 0-100.</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">C2 Penghasilan Orang Tua</label>
                                <input type="number" name="penghasilan_orang_tua" class="form-control" autocomplete="off"
                                    min="1" placeholder="Contoh: 2500000" required>
                                <small class="text-muted">Cost &middot; rupiah per bulan.</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">C3 Jumlah Tanggungan</label>
                                <input type="number" name="jumlah_tanggungan" class="form-control" autocomplete="off"
                                    min="0" max="20" step="1" placeholder="Contoh: 3" required>
                                <small class="text-muted">Benefit &middot; angka bulat.</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">C4 Prestasi</label>
                                <select name="prestasi" class="form-control" required>
                                    <option value="">-- Pilih Prestasi --</option>
                                    @foreach (\App\Services\BeasiswaRecommenderService::PRESTASI as $skala => $label)
                                        <option value="{{ $skala }}">{{ $skala }} - {{ $label }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Benefit &middot; skala 1-5.</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">Desil DTKS</label>
                                <input type="number" name="desil_dtks" class="form-control" autocomplete="off"
                                    min="1" max="10" step="1" placeholder="Contoh: 4" required>
                                <small class="text-muted">Syarat Beasiswa KIP: &le; 4.</small>
                            </div>
                        </div>
                        <div class="col-md-3 mb-3">
                            <div class="form-group">
                                <label class="form-label">Sumber Nilai</label>
                                <select name="sumber_nilai" class="form-control" required>
                                    <option value="Nilai Rapor Terakhir">Nilai Rapor Terakhir</option>
                                    <option value="Nilai Akhir Ujian Sekolah">Nilai Akhir Ujian Sekolah</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="form-group">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" rows="6" class="form-control"></textarea>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <button class="btn btn-primary w-100" type="submit">Kirim</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
