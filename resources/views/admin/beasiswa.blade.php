@extends('admin.layouts.main')
@section('content')
    <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
                <h1 class="h3 mb-0">Bobot Kriteria Beasiswa (SAW)</h1>
                <p class="mb-0" style="color: #7b8a9e; font-size: 13.5px;">
                    Setiap beasiswa punya bobot kriteria sendiri. Total bobot sebaiknya 1.00.
                </p>
            </div>
            <div>
                <a href="/admin/kategori" class="btn btn-warning btn-sm">
                    <i class="fas fa-sliders-h"></i> Kriteria
                </a>
                <a href="/admin/perhitungan" class="btn btn-info btn-sm">
                    <i class="fas fa-calculator"></i> Perhitungan
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="alert alert-light border" style="font-size: 13px;">
            <strong>Rumus:</strong> nilai tiap kriteria dinormalisasi
            (<code>Benefit: r = nilai / max</code>, <code>Cost: r = min / nilai</code>),
            lalu dikalikan bobot beasiswa dan dijumlahkan &mdash;
            <code>V = &Sigma; (bobot_beasiswa &times; r_kriteria)</code>.
            Beasiswa dengan skor tertinggi <strong>yang memenuhi syarat mutlak</strong> menjadi rekomendasi.
        </div>

        <div class="row">
            @foreach ($beasiswas as $b)
                @php
                    $bobot    = $b->bobotMap();
                    $total    = $b->totalBobot();
                    $totalOk  = abs($total - 1.0) < 0.0001;
                @endphp
                <div class="col-xl-6">
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">{{ $b->nama }}</h6>
                            <div>
                                @if ($b->aktif)
                                    <span class="badge badge-success">Aktif</span>
                                @else
                                    <span class="badge badge-secondary">Nonaktif</span>
                                @endif
                                <span class="badge badge-{{ $totalOk ? 'info' : 'danger' }} ml-1">
                                    Total {{ number_format($total, 2) }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">

                            @if ($b->teksSyarat())
                                <div class="alert alert-warning py-2 mb-3" style="font-size: 12.5px;">
                                    <i class="fas fa-exclamation-circle"></i>
                                    <strong>Syarat mutlak:</strong> {!! $b->teksSyarat() !!}
                                </div>
                            @endif

                            {{-- Form bobot --}}
                            <form action="/admin/beasiswa/{{ $b->id }}" method="POST">
                                @method('PUT')
                                @csrf
                                <table class="table table-sm mb-2">
                                    <thead>
                                        <tr>
                                            <th>Kriteria</th>
                                            <th>Atribut</th>
                                            <th style="width: 110px;">Bobot</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kriteria as $kode => $meta)
                                            <tr>
                                                <td>{{ $kode }} &middot; {{ $meta['label'] }}</td>
                                                <td>
                                                    <span class="badge badge-{{ strtolower($meta['atribut']) === 'cost' ? 'warning' : 'success' }}">
                                                        {{ $meta['atribut'] }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <input type="text" inputmode="decimal"
                                                        name="bobot_{{ $kode }}"
                                                        class="form-control form-control-sm"
                                                        value="{{ $bobot[$kode] ?? 0 }}" required>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="font-weight-bold">
                                            <td colspan="2" class="text-right">Total</td>
                                            <td style="color: {{ $totalOk ? '#0f9b6c' : '#c53030' }};">
                                                {{ number_format($total, 2) }}
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                                <button class="btn btn-primary btn-sm btn-block" type="submit">
                                    <i class="fas fa-save"></i> Simpan Bobot
                                </button>
                            </form>

                            <hr>

                            {{-- Form data & syarat --}}
                            <form action="/admin/beasiswa/{{ $b->id }}/syarat" method="POST">
                                @method('PUT')
                                @csrf
                                <div class="form-group mb-2">
                                    <label style="font-size: 13px; font-weight: 600;">Nama Beasiswa</label>
                                    <input type="text" name="nama" class="form-control form-control-sm"
                                        value="{{ $b->nama }}" required>
                                </div>
                                <div class="form-group mb-2">
                                    <label style="font-size: 13px; font-weight: 600;">Deskripsi</label>
                                    <textarea name="deskripsi" rows="2" class="form-control form-control-sm">{{ $b->deskripsi }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6 mb-2">
                                        <label style="font-size: 13px; font-weight: 600;">Syarat Prodi (opsional)</label>
                                        <input type="text" name="syarat_prodi" class="form-control form-control-sm"
                                            value="{{ $b->syarat_prodi }}" placeholder="Contoh: S1 Teknik Elektro">
                                    </div>
                                    <div class="form-group col-md-6 mb-2">
                                        <label style="font-size: 13px; font-weight: 600;">Maks. Desil DTKS (opsional)</label>
                                        <input type="number" name="syarat_desil_max" class="form-control form-control-sm"
                                            value="{{ $b->syarat_desil_max }}" min="1" max="10" placeholder="Contoh: 4">
                                    </div>
                                </div>
                                <div class="custom-control custom-switch mb-3">
                                    <input type="checkbox" class="custom-control-input" id="aktif{{ $b->id }}"
                                        name="aktif" value="1" {{ $b->aktif ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="aktif{{ $b->id }}"
                                        style="font-size: 13px;">Tampilkan di fitur rekomendasi</label>
                                </div>
                                <button class="btn btn-outline-primary btn-sm btn-block" type="submit">
                                    <i class="fas fa-edit"></i> Simpan Data &amp; Syarat
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
