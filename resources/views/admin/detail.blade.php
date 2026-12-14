@extends('admin.layouts.main')
@push('style')
    <link href="{{ asset('sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
@endpush
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Detail Lengkap Calon Siswa</h1>
        </div>

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Detail Lengkap Calon Siswa</h6>
            </div>
            <div class="card-body">
                <a href="/admin/mendaftar" class="btn btn-warning mb-2">Back</a>
                <div class="row">
                    <div class="col-6 mb-3">
                        <div class="form-group">
                            <input type="hidden" name="id" id="id" class="form-control" required value="{{ $detailsiswa->id}}">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ $detailsiswa->name}}" required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="form-group">
                            <label class="form-label">NIK</label>
                            <input type="text" name="nik" class="form-control" value="{{ $detailsiswa->nik ?? '-'}}" required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="form-group">
                            <label class="form-label">No Telepon</label>
                            <input type="number" name="no_telp" class="form-control" value="{{ $detailsiswa->no_telp}}"  required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $detailsiswa->email}}" required>
                        </div>
                    </div>
                    <div class="col-md-2 mb-3">
                        <div class="form-group">
                            <label class="form-label">Jenis Kelamin</label>
                            <input type="text" name="jk" class="form-control" value="{{ $detailsiswa->jenik_kelamin }}" required>
                        </div>
                    </div>
                    <div class="col-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Agama</label>
                            <input type="text" name="agama" class="form-control" value="{{ $detailsiswa->agama}}" required>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="text" name="tanggal_lahir" class="form-control" value="{{ $detailsiswa->tanggal_lahir}}"  required>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Tempat Lahir</label>
                            <input type="text" name="tempat_lahir" class="form-control" value="{{ $detailsiswa->tempat_lahir}}" required>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <div class="form-group">
                            <label class="form-label">Asal Sekolah</label>
                            <input type="text" name="asal_sekolah" class="form-control" value="{{ $detailsiswa->asal_sekolah}}" required>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="form-group">
                            <label class="form-label">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control" value="{{ $detailsiswa->jurusan}}" required>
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
                            <input type="text" class="form-control" readonly value="{{ $detailsiswa->nilai_rata_rata ?? '-' }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">C2 Penghasilan Orang Tua</label>
                            <input type="text" class="form-control" readonly
                                value="Rp {{ number_format($detailsiswa->penghasilan_orang_tua ?? 0, 0, ',', '.') }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">C3 Jumlah Tanggungan</label>
                            <input type="text" class="form-control" readonly value="{{ $detailsiswa->jumlah_tanggungan ?? '-' }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">C4 Prestasi</label>
                            <input type="text" class="form-control" readonly
                                value="{{ $detailsiswa->prestasi ? $detailsiswa->prestasi . ' - ' . \App\Services\BeasiswaRecommenderService::labelPrestasi($detailsiswa->prestasi) : '-' }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Desil DTKS</label>
                            <input type="text" class="form-control" readonly
                                value="{{ $detailsiswa->desil_dtks ?? '-' }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Sumber Nilai</label>
                            <input type="text" class="form-control" readonly value="{{ $detailsiswa->sumber_nilai ?? '-' }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Skor SAW Terbaik</label>
                            <input type="text" class="form-control" readonly
                                value="{{ $detailsiswa->skor_beasiswa !== null ? number_format((float) $detailsiswa->skor_beasiswa, 6) : 'Belum dihitung' }}">
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="form-group">
                            <label class="form-label">Rekomendasi Beasiswa</label>
                            <input type="text" class="form-control" readonly
                                style="color:#0f9b6c; font-weight:700;"
                                value="{{ $detailsiswa->beasiswa_rekomendasi ?? 'Belum dihitung' }}">
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- TAMBAHAN: STATUS PEMBAYARAN & BUKTI TRANSFER -->
                    <!-- ========================================== -->
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label font-weight-bold" style="color: #1a3a6b;">
                                <i class="fas fa-money-check-alt"></i> Informasi Pembayaran Pendaftaran
                            </label>
                            <hr style="margin-top: 0;">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label class="form-label">Status Pembayaran</label>
                            <div>
                                @if($detailsiswa->status_pembayaran == 'Lunas')
                                    <span class="badge badge-success p-2" style="font-size: 14px;">LUNAS</span>
                                @elseif($detailsiswa->status_pembayaran == 'Menunggu Verifikasi')
                                    <span class="badge badge-warning p-2" style="font-size: 14px;">MENUNGGU VERIFIKASI</span>
                                @elseif($detailsiswa->status_pembayaran == 'Ditolak')
                                    <span class="badge badge-danger p-2" style="font-size: 14px;">DITOLAK</span>
                                @else
                                    <span class="badge badge-secondary p-2" style="font-size: 14px;">BELUM BAYAR</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label class="form-label">Tanggal Pembayaran</label>
                            <input type="text" class="form-control" readonly 
                                value="{{ $detailsiswa->tanggal_pembayaran ? \Carbon\Carbon::parse($detailsiswa->tanggal_pembayaran)->format('d F Y') : '-' }}">
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="form-group">
                            <label class="form-label">Nominal Pembayaran</label>
                            <input type="text" class="form-control" readonly 
                                value="{{ $detailsiswa->nominal_pembayaran ? 'Rp ' . number_format($detailsiswa->nominal_pembayaran, 0, ',', '.') : '-' }}">
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-group">
                            <label class="form-label">File Bukti Transfer</label>
                            <div>
                                @if($detailsiswa->file_bukti_bayar)
                                    <a href="{{ asset('storage/' . $detailsiswa->file_bukti_bayar) }}" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Lihat Bukti Pembayaran
                                    </a>
                                @else
                                    <span class="text-muted font-italic">Belum ada file bukti transfer yang diunggah.</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- ========================================== -->

                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label font-weight-bold">Rincian Skor Setiap Beasiswa</label>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        @php
                            $terpilih = null;
                            foreach ($rekomendasi ?? [] as $r) {
                                if ($r['memenuhi']) { $terpilih = $r['kode']; break; }
                            }
                        @endphp
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Beasiswa</th>
                                        @foreach ($kriteriaSaw ?? \App\Services\SawService::KRITERIA as $kode => $meta)
                                            <th class="text-center">{{ $kode }}</th>
                                        @endforeach
                                        <th class="text-center">Skor (V)</th>
                                        <th class="text-center">Syarat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($rekomendasi ?? [] as $r)
                                        <tr class="{{ $r['memenuhi'] ? '' : 'text-muted' }}">
                                            <td>
                                                {{ $r['nama'] }}
                                                @if ($r['kode'] === $terpilih)
                                                    <span class="badge badge-success ml-1">Terpilih</span>
                                                @endif
                                            </td>
                                            @foreach ($r['rincian'] as $kode => $d)
                                                <td class="text-center">
                                                    {{ number_format($d['r'], 4) }}
                                                    <br><small class="text-muted">bobot {{ $d['bobot'] }}</small>
                                                </td>
                                            @endforeach
                                            <td class="text-center font-weight-bold">
                                                {{ number_format($r['skor'], 6) }}
                                            </td>
                                            <td class="text-center">
                                                @if ($r['memenuhi'])
                                                    <span class="badge badge-success">Memenuhi</span>
                                                @else
                                                    <span class="badge badge-secondary">Tidak</span>
                                                    <br><small class="text-muted">{{ implode('; ', $r['alasan']) }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted">
                                                Belum ada data beasiswa.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-group">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" rows="6" class="form-control">{{ $detailsiswa->alamat}}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection