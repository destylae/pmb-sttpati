@extends('admin.layouts.main')
@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-2">Edit Kriteria</h1>
        <p class="mb-4" style="color: #7b8a9e; font-size: 13.5px;">
            Ubah atribut, satuan, dan keterangan kriteria.
            <strong>Bobot tidak diatur di sini</strong> karena bobot berbeda untuk setiap beasiswa.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    Form Edit Kriteria {{ $kriteria->kode_kriteria }}
                </h6>
            </div>
            <div class="card-body">
                <a href="/admin/kategori" class="btn btn-warning mb-3">Back</a>

                <form action="/admin/kategori/store/{{ $kriteria->id }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Kode Kriteria</label>
                            <input type="text" class="form-control" value="{{ $kriteria->kode_kriteria }}" disabled>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold">Nama Kriteria</label>
                            <input type="text" name="name" class="form-control"
                                value="{{ $kriteria->name }}" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label font-weight-bold">Atribut</label>
                            <select name="atribut" class="form-control" required>
                                <option value="Benefit" {{ $kriteria->atribut == 'Benefit' ? 'selected' : '' }}>
                                    Benefit (semakin besar semakin baik)</option>
                                <option value="Cost" {{ $kriteria->atribut == 'Cost' ? 'selected' : '' }}>
                                    Cost (semakin kecil semakin baik)</option>
                            </select>
                            <small class="text-muted">Mengubah atribut akan menghitung ulang semua skor.</small>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label font-weight-bold">Satuan Input</label>
                            <input type="text" name="satuan" class="form-control"
                                value="{{ $kriteria->satuan }}" placeholder="Contoh: Angka 0-100">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label font-weight-bold">&nbsp;</label>
                            <div style="font-size: 12.5px; color: #7b8a9e;">
                                Bobot diatur per beasiswa di menu
                                <a href="/admin/beasiswa">Bobot Beasiswa</a>.
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label font-weight-bold">Keterangan</label>
                            <textarea name="keterangan" rows="3" class="form-control"
                                placeholder="Penjelasan singkat kriteria">{{ $kriteria->keterangan }}</textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">
                                <i class="fas fa-save"></i> Simpan &amp; Hitung Ulang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection
