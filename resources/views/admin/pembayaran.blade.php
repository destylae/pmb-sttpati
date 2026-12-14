@extends('admin.layouts.main')

@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Verifikasi Pembayaran Pendaftaran</h1>
        <a href="{{ route('admin.export.pembayaran') }}" class="btn btn-sm mt-2 mt-sm-0"
            style="background:#1cc88a; border-color:#1cc88a; color:#fff; font-weight:600;">
            <i class="fas fa-file-excel"></i> Download Excel
        </a>
    </div>

    @if(session('toast_success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('toast_success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Bukti Pembayaran</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Tgl Bayar</th>
                            <th>Nominal</th>
                            <th>Bukti</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembayaran as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->program_studi }}</td>
                            <td>{{ $p->tanggal_pembayaran ? \Carbon\Carbon::parse($p->tanggal_pembayaran)->format('d M Y') : '-' }}</td>
                            <td>Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</td>
                            <td>
                                @if($p->file_bukti_bayar)
                                    <a href="{{ asset('storage/' . $p->file_bukti_bayar) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($p->status_pembayaran == 'Lunas')
                                    <span class="badge badge-success">Lunas</span>
                                @elseif($p->status_pembayaran == 'Menunggu Verifikasi')
                                    <span class="badge badge-warning">Menunggu</span>
                                @elseif($p->status_pembayaran == 'Ditolak')
                                    <span class="badge badge-danger">Ditolak</span>
                                @else
                                    <span class="badge badge-secondary">Belum Bayar</span>
                                @endif
                            </td>
                            <td>
                                <form action="/admin/pembayaran/verifikasi/{{ $p->id }}" method="POST" style="display:inline;">
                                    @csrf
                                    <select name="status_pembayaran" class="form-control form-control-sm d-inline-block" style="width:auto;" onchange="this.form.submit()">
                                        <option value="" disabled selected>Ubah Status</option>
                                        <option value="Lunas">Lunas</option>
                                        <option value="Ditolak">Tolak</option>
                                        <option value="Menunggu Verifikasi">Menunggu</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script src="{{ asset('sbadmin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
    });
</script>
@endpush