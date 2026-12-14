@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Perhitungan SAW (Normalisasi)</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Matriks keputusan C1-C4 dan nilai normalisasinya.
                </p>
            </div>
            <div>
                <a href="/admin/kategori" class="btn btn-warning btn-sm">
                    <i class="fas fa-sliders-h"></i> Kriteria
                </a>
                <a href="/admin/beasiswa" class="btn btn-primary btn-sm">
                    <i class="fas fa-award"></i> Bobot Beasiswa
                </a>
            </div>
        </div>

        <div class="alert alert-light border" style="font-size: 13px;">
            <strong>Pembagi</strong> diambil dari seluruh pendaftar &mdash;
            nilai <em>tertinggi</em> untuk atribut Benefit dan nilai <em>terendah</em> untuk atribut Cost:
            @foreach ($pembagi as $kode => $nilai)
                <span class="badge badge-light border ml-1">{{ $kode }} = {{ number_format((float) $nilai, 0, ',', '.') }}</span>
            @endforeach
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Matriks Keputusan &amp; Nilai Normalisasi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th rowspan="2" class="align-middle">No</th>
                                <th rowspan="2" class="align-middle">Nama</th>
                                <th colspan="4" class="text-center">Nilai Asli (C1 - C4)</th>
                                <th colspan="4" class="text-center">Nilai Normalisasi (r)</th>
                                <th rowspan="2" class="align-middle">Beasiswa Terbaik</th>
                                <th rowspan="2" class="align-middle text-center">Skor</th>
                            </tr>
                            <tr>
                                @foreach ($kriterias as $k)
                                    <th>{{ $k->kode_kriteria }}</th>
                                @endforeach
                                @foreach ($kriterias as $k)
                                    <th>r{{ $k->kode_kriteria }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($normalisasi as $n)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $n->name }}</td>
                                    <td>{{ $n->nilai_c1 !== null ? number_format((float) $n->nilai_c1, 2) : '-' }}</td>
                                    <td>Rp {{ number_format((float) $n->nilai_c2, 0, ',', '.') }}</td>
                                    <td>{{ $n->nilai_c3 ?? '-' }}</td>
                                    <td>{{ $n->nilai_c4 ?? '-' }}</td>
                                    <td>{{ number_format((float) $n->r_c1, 6) }}</td>
                                    <td>{{ number_format((float) $n->r_c2, 6) }}</td>
                                    <td>{{ number_format((float) $n->r_c3, 6) }}</td>
                                    <td>{{ number_format((float) $n->r_c4, 6) }}</td>
                                    <td>
                                        @if ($n->beasiswa_terbaik)
                                            <span style="color:#0f9b6c; font-weight:600;">{{ $n->beasiswa_terbaik }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="font-weight-bold">{{ number_format((float) $n->hasil, 6) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center text-muted">
                                        Belum ada data pendaftar yang dihitung.
                                    </td>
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
