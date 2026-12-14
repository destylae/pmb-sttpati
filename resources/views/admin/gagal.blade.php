@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Daftar Data Nilai Belum Lengkap</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Pendaftar yang masih ada kriteria (C1-C4) belum terisi sehingga belum bisa dinilai penuh.
                </p>
            </div>
            <a href="/admin/mendaftar" class="btn btn-primary btn-sm">
                <i class="fas fa-users"></i> Semua Pendaftar
            </a>
        </div>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Data Nilai Belum Lengkap</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Prodi Pilihan</th>
                                <th>No HP</th>
                                <th>Email</th>
                                <th>C1 Rapor</th>
                                <th>C2 Penghasilan</th>
                                <th>C3 Tanggungan</th>
                                <th>C4 Prestasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswacalons as $siswa)
                                @php $s = $siswa->siswacalon; @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($s)->name ?? '-' }}</td>
                                    <td>{{ $s->program_studi ?? '-' }}</td>
                                    <td>{{ $s->no_telp ?? '-' }}</td>
                                    <td>{{ $s->email ?? '-' }}</td>
                                    <td>
                                        @if ($s->nilai_rata_rata !== null)
                                            {{ $s->nilai_rata_rata }}
                                        @else
                                            <span class="badge badge-danger">kosong</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($s->penghasilan_orang_tua !== null)
                                            Rp {{ number_format($s->penghasilan_orang_tua, 0, ',', '.') }}
                                        @else
                                            <span class="badge badge-danger">kosong</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($s->jumlah_tanggungan !== null)
                                            {{ $s->jumlah_tanggungan }}
                                        @else
                                            <span class="badge badge-danger">kosong</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($s->prestasi !== null)
                                            {{ $s->prestasi }}
                                        @else
                                            <span class="badge badge-danger">kosong</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($s)
                                            <a href="/admin/editdata/{{ $siswa->id_siswacalon }}" class="btn btn-warning btn-sm">
                                                Lengkapi
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">
                                        Semua data pendaftar sudah lengkap.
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
