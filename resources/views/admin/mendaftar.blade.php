@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Daftar Semua Pendaftar</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Data calon mahasiswa beserta rekomendasi beasiswanya.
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
                <h6 class="m-0 font-weight-bold text-primary">Daftar Calon Mahasiswa</h6>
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
                                <th>C4 Prestasi</th>
                                <th>Rekomendasi Beasiswa (SAW)</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($siswacalons as $siswa)
                                @php $s = $siswa->siswacalon; @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ optional($s)->name ?? '-' }}</td>
                                    <td>{{ $s->no_telp ?? '-' }}</td>
                                    <td>{{ $s->email ?? '-' }}</td>
                                    <td>{{ $s->program_studi ?? '-' }}</td>
                                    <td>{{ $s->asal_sekolah ?? '-' }}</td>
                                    <td>{{ $s->nilai_rata_rata ?? '-' }}</td>
                                    <td>
                                        @if ($s->prestasi ?? null)
                                            <span class="badge badge-info">{{ $s->prestasi }}</span>
                                            <small class="text-muted d-block">
                                                {{ \App\Services\BeasiswaRecommenderService::labelPrestasi($s->prestasi) }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($s->beasiswa_rekomendasi ?? null)
                                            <span style="color:#0f9b6c; font-weight:600;">
                                                {{ $s->beasiswa_rekomendasi }}
                                            </span>
                                            <br><small class="text-muted">
                                                skor {{ number_format((float) $s->skor_beasiswa, 6) }}
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="/admin/detail/{{ $siswa->id_siswacalon }}" class="btn btn-info btn-sm mb-1">
                                            Detail
                                        </a>
                                        <form action="/admin/editdata/{{ $siswa->id_siswacalon }}" method="POST" class="d-inline">
                                            @method('put')
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-sm mb-1">Edit</button>
                                        </form>
                                        <form action="/admin/hapusdata/{{ $siswa->id_siswacalon }}" method="get" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm mb-1 show_confirm"
                                                data-toggle="tooltip" title="Hapus">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center text-muted">Belum ada data pendaftar.</td>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.0/sweetalert.min.js"></script>
    <script type="text/javascript">
        $('.show_confirm').click(function (event) {
            var form = $(this).closest("form");
            event.preventDefault();
            swal({
                title: "Yakin ingin menghapus data ini?",
                text: "Data yang dihapus tidak dapat dikembalikan.",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) { form.submit(); }
            });
        });
    </script>
@endpush
