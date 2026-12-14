@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Dashboard</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Ringkasan penerimaan mahasiswa baru &middot; rekomendasi beasiswa dengan metode SAW
                </p>
            </div>
            <div>
                <a href="/admin/mendaftar" class="btn btn-primary btn-sm mt-2 mt-sm-0">
                    <i class="fas fa-users"></i> Lihat Data Pendaftar
                </a>
            </div>
        </div>

        <!-- Kartu Ringkasan Utama -->
        <div class="row">
            <!-- Total Pendaftar -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7b8a9e;">
                                    Total Pendaftar
                                </div>
                                <div class="h4 mb-0 font-weight-bold" style="color: #1a3a6b;">{{ $semua }}</div>
                                <a href="/admin/mendaftar" style="font-size: 12px; color: #7b8a9e; text-decoration: none;">
                                    Lihat detail <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                                </a>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-graduate fa-2x" style="color: #1a3a6b;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Lengkap -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7b8a9e;">
                                    Data Nilai Lengkap
                                </div>
                                <div class="h4 mb-0 font-weight-bold" style="color: #0f9b6c;">{{ $diterima }}</div>
                                <a href="/admin/diterima" style="font-size: 12px; color: #7b8a9e; text-decoration: none;">
                                    Lihat detail <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                                </a>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x" style="color: #1cc88a;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Belum Lengkap -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7b8a9e;">
                                    Data Belum Lengkap
                                </div>
                                <div class="h4 mb-0 font-weight-bold" style="color: #c53030;">{{ $gagal }}</div>
                                <a href="/admin/gagal" style="font-size: 12px; color: #7b8a9e; text-decoration: none;">
                                    Lihat detail <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                                </a>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-clock fa-2x" style="color: #e74a3b;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Beasiswa Aktif -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7b8a9e;">
                                    Beasiswa Aktif
                                </div>
                                <div class="h4 mb-0 font-weight-bold" style="color: #1a3a6b;">
                                    {{ $jumlahBeasiswa }} beasiswa
                                </div>
                                <a href="/admin/beasiswa" style="font-size: 12px; color: #7b8a9e; text-decoration: none;">
                                    Atur bobot <i class="fas fa-arrow-right" style="font-size: 10px;"></i>
                                </a>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-award fa-2x" style="color: #1a3a6b;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Baris Statistik Pembayaran -->
        <div class="row mb-4">
            <div class="col-xl-6 col-md-6">
                <div class="card border-left-success h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7b8a9e;">
                                    Pembayaran Lunas
                                </div>
                                <div class="h5 mb-0 font-weight-bold" style="color: #0f9b6c;">
                                    {{ \App\Models\SiswaCalon::where('status_pembayaran', 'Lunas')->count() }} Mahasiswa
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-wallet fa-2x" style="color: #1cc88a;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6">
                <div class="card border-left-warning h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-uppercase mb-1" style="color: #7b8a9e;">
                                    Menunggu Verifikasi Pembayaran
                                </div>
                                <div class="h5 mb-0 font-weight-bold" style="color: #b8860b;">
                                    {{ \App\Models\SiswaCalon::where('status_pembayaran', 'Menunggu Verifikasi')->count() }} Mahasiswa
                                </div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-hourglass-half fa-2x" style="color: #f4b400;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Pendaftar Terbaru -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Pendaftar Terbaru</h6>
                <a href="/admin/rank" class="btn btn-info btn-sm">
                    <i class="fas fa-trophy"></i> Ranking
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>No HP</th>
                                <th>Email</th>
                                <th>Prodi Pilihan</th>
                                <th>Asal Sekolah</th>
                                <th>N. Rapor</th>
                                <th>Rekomendasi Beasiswa (SAW)</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil as $hsl)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $hsl->siswacalon->name ?? '-' }}</td>
                                    <td>{{ $hsl->siswacalon->no_telp ?? '-' }}</td>
                                    <td>{{ $hsl->siswacalon->email ?? '-' }}</td>
                                    <td>{{ $hsl->siswacalon->program_studi ?? '-' }}</td>
                                    <td>{{ $hsl->siswacalon->asal_sekolah ?? '-' }}</td>
                                    <td>{{ $hsl->siswacalon->nilai_rata_rata ?? '-' }}</td>
                                    <td>
                                        @if ($hsl->siswacalon->beasiswa_rekomendasi ?? null)
                                            <span style="color:#0f9b6c; font-weight:600;">
                                                {{ $hsl->siswacalon->beasiswa_rekomendasi }}
                                            </span>
                                            <br><small class="text-muted">
                                                skor {{ number_format((float) $hsl->siswacalon->skor_beasiswa, 6) }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($hsl->siswacalon)
                                            <form action="/admin/detail/{{ $hsl->siswacalon->id }}">
                                                @csrf
                                                <button type="submit" class="btn btn-info btn-sm">Detail</button>
                                            </form>
                                        @else
                                            <span class="text-muted">Data tidak ditemukan</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted">Belum ada data pendaftar.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('add-scripts')
    <script src="{{ asset('sbadmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('sbadmin/js/demo/datatables-demo.js') }}"></script>
@endpush