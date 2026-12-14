@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Data Nilai Kriteria</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Nilai C1-C4 tiap pendaftar beserta rekomendasi beasiswanya.
                </p>
            </div>
            <div class="mt-2 mt-sm-0">
                <a href="{{ route('admin.export') }}" class="btn btn-sm"
                    style="background:#1cc88a; border-color:#1cc88a; color:#fff; font-weight:600;">
                    <i class="fas fa-file-excel"></i> Download Excel
                </a>
                <a href="/admin/tambahdata" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah Data
                </a>
            </div>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Nilai Kriteria SAW (C1 - C4)</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>C1 Rapor</th>
                                <th>C2 Penghasilan</th>
                                <th>C3 Tanggungan</th>
                                <th>C4 Prestasi</th>
                                <th>Desil DTKS</th>
                                <th>Rekomendasi Beasiswa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($penilaian as $p)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->nilai_rata_rata ?? '-' }}</td>
                                    <td>Rp {{ number_format($p->penghasilan_orang_tua ?? 0, 0, ',', '.') }}</td>
                                    <td>{{ $p->jumlah_tanggungan ?? '-' }}</td>
                                    <td>
                                        @if ($p->prestasi)
                                            <span class="badge badge-info">{{ $p->prestasi }}</span>
                                            <small class="text-muted d-block">
                                                {{ \App\Services\BeasiswaRecommenderService::labelPrestasi($p->prestasi) }}
                                            </small>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($p->desil_dtks)
                                            <span class="badge badge-{{ $p->desil_dtks <= 4 ? 'success' : 'secondary' }}">
                                                {{ $p->desil_dtks }}
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if ($p->beasiswa_rekomendasi)
                                            <span style="color:#0f9b6c; font-weight:600;">{{ $p->beasiswa_rekomendasi }}</span>
                                            <br><small class="text-muted">
                                                skor {{ number_format((float) $p->skor_beasiswa, 6) }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted">Belum ada data pendaftar.</td>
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