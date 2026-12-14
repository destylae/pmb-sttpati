@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Kriteria Penilaian SAW</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Kriteria C1-C4 dipakai untuk menghitung rekomendasi beasiswa.
                </p>
            </div>
            <a href="/admin/beasiswa" class="btn btn-primary btn-sm">
                <i class="fas fa-award"></i> Bobot per Beasiswa
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="row">
            <!-- Tabel Kriteria -->
            <div class="col-xl-8">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Kriteria (C1 - C4)</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Kriteria</th>
                                        <th>Atribut</th>
                                        <th>Satuan Input</th>
                                        <th>Keterangan</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($kriteria as $k)
                                        <tr>
                                            <td><strong>{{ $k->kode_kriteria }}</strong></td>
                                            <td>{{ $k->name }}</td>
                                            <td>
                                                @if (strtolower($k->atribut) === 'cost')
                                                    <span class="badge badge-warning">Cost</span>
                                                @else
                                                    <span class="badge badge-success">Benefit</span>
                                                @endif
                                            </td>
                                            <td><small>{{ $k->satuan }}</small></td>
                                            <td><small class="text-muted">{{ $k->keterangan }}</small></td>
                                            <td>
                                                <a href="/admin/kategori/edit/{{ $k->id }}" class="btn btn-info btn-sm">
                                                    <i class="fas fa-edit"></i> Ubah
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">
                                                Belum ada kriteria. Jalankan
                                                <code>php artisan db:seed --class=KriteriaSeeder</code>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="alert alert-light border mt-3 mb-0" style="font-size: 13px;">
                            <strong>Rumus normalisasi:</strong><br>
                            Benefit &mdash; <code>r = nilai / max(nilai)</code><br>
                            Cost &mdash; <code>r = min(nilai) / nilai</code>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringkasan bobot beasiswa -->
            <div class="col-xl-4">
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Ringkasan Bobot Beasiswa</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th>Beasiswa</th>
                                    <th class="text-right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($beasiswas as $b)
                                    @php $total = $b->totalBobot(); $ok = abs($total - 1.0) < 0.0001; @endphp
                                    <tr>
                                        <td>
                                            {{ $b->nama }}
                                            @if (!$b->aktif)
                                                <span class="badge badge-secondary">nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="text-right font-weight-bold"
                                            style="color: {{ $ok ? '#0f9b6c' : '#c53030' }};">
                                            {{ number_format($total, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <a href="/admin/beasiswa" class="btn btn-outline-primary btn-sm btn-block mt-3">
                            <i class="fas fa-edit"></i> Atur Bobot
                        </a>
                    </div>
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
