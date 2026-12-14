@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Ranking Penilaian SAW</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Peringkat berdasarkan skor SAW beasiswa terbaik.
                </p>
            </div>
            <div class="mt-2 mt-sm-0">
                <a href="{{ route('admin.export') }}" class="btn btn-sm"
                    style="background:#1cc88a; border-color:#1cc88a; color:#fff; font-weight:600;">
                    <i class="fas fa-file-excel"></i> Download Excel
                </a>
                <a href="/admin/perhitungan" class="btn btn-info btn-sm">
                    <i class="fas fa-calculator"></i> Lihat Perhitungan
                </a>
            </div>
        </div>

        <div class="alert alert-light border" style="font-size: 13px;">
            Skor akhir (V) dihitung dari empat kriteria:
            <strong>C1 Rapor</strong> &middot; <strong>C2 Penghasilan</strong> &middot;
            <strong>C3 Tanggungan</strong> &middot; <strong>C4 Prestasi</strong> &mdash;
            dengan bobot milik masing-masing beasiswa.
            Data dianggap <strong>lengkap</strong> bila keempat nilai terisi.
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Ranking Penilaian</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Asal Sekolah</th>
                                <th>Nilai (Skor SAW)</th>
                                <th>Rekomendasi Beasiswa</th>
                                <th>Status Data</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hasil as $h)
                                @php
                                    $s = $h->siswacalon;
                                    $lengkap = $s
                                        && $s->nilai_rata_rata !== null
                                        && $s->penghasilan_orang_tua !== null
                                        && $s->jumlah_tanggungan !== null
                                        && $s->prestasi !== null;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($s)->name ?? '-' }}</td>
                                    <td>{{ $s->asal_sekolah ?? '-' }}</td>
                                    <td>{{ $h->hasil !== null ? number_format((float) $h->hasil, 6) : '-' }}</td>
                                    <td>
                                        @if ($s->beasiswa_rekomendasi ?? null)
                                            <span style="color:#0f9b6c; font-weight:600;">
                                                {{ $s->beasiswa_rekomendasi }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($lengkap)
                                            <span class="btn btn-info btn-sm">Lengkap</span>
                                        @else
                                            <span class="btn btn-warning btn-sm">Belum Lengkap</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada data pendaftar.</td>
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