@extends('layouts.mainDaftar')

@section('title', 'Pendaftaran')

@section('hide-navbar', 'true')

@section('content')

    <!-- Page Header -->
    <section style="padding: 70px 0 50px 0; background: linear-gradient(135deg, #1a3a6b 0%, #2c5282 100%); position: relative; overflow: hidden;">
        <div style="position: absolute; top: -80px; right: -80px; width: 250px; height: 250px; background: rgba(244, 180, 0, 0.12); border-radius: 50%;"></div>
        <div style="position: absolute; bottom: -50px; left: -50px; width: 180px; height: 180px; background: rgba(244, 180, 0, 0.08); border-radius: 50%;"></div>

        <div class="container position-relative text-center">
            <h1 style="font-size: 38px; font-weight: 800; color: #ffffff; margin: 0 0 10px 0;">Formulir Pendaftaran Mahasiswa Baru</h1>
            <p style="color: #ffffff; opacity: 0.8; font-size: 16px; margin: 0;">Lengkapi data diri Anda untuk mendaftar di STT Pati</p>
        </div>
    </section>

    <!-- Konten -->
    <section style="padding: 60px 0; background: #f8f9fa;">
        <div class="container" style="max-width: 1000px;">

            <!-- Form Pendaftaran -->
            <div style="background: #ffffff; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.06); overflow: hidden;">
                <div style="padding: 25px 35px; background: #1a3a6b; display: flex; align-items: center;">
                    <div style="width: 50px; height: 50px; background: #f4b400; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 18px;">
                        <i class="bi bi-pencil-square" style="font-size: 26px; color: #1a3a6b;"></i>
                    </div>
                    <div>
                        <h3 style="font-size: 20px; font-weight: 700; margin: 0; color: #ffffff;">Biodata Calon Mahasiswa</h3>
                        <p style="margin: 4px 0 0 0; color: #f4b400; font-size: 14px; font-weight: 500;">Lengkapi semua dengan benar</p>
                    </div>
                </div>

                <div style="padding: 35px;">
                    @if ($draft ?? false)
                        <div style="background: #e8f4ff; border: 1px solid #b6dcff; color: #0b4f8a; padding: 14px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                            <i class="bi bi-info-circle-fill"></i>
                            {{ $draft->status === 'submitted' ? 'Data pendaftaran Anda sudah pernah dikirim.' : 'Data formulir draft Anda berhasil dimuat.' }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div style="background: #fdecea; border: 1px solid #f5c6cb; color: #a12622; padding: 14px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 14px;">
                            @foreach ($errors->all() as $error)
                                <div><i class="bi bi-exclamation-triangle-fill"></i> {{ $error }}</div>
                            @endforeach
                        </div>
                    @endif

                    <form action="/daftar" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- ====================== 1. DATA DIRI ====================== -->
                        <h5 style="font-size: 15px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">1. Data Diri</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Nama Lengkap <span style="color: red;">*</span></label>
                                <input type="text" name="name" class="form-control" autocomplete="off" required
                                    value="{{ old('name', $draft->name ?? Auth::user()->name) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">NIK <span style="color: red;">*</span></label>
                                <input type="text" inputmode="numeric" name="nik" class="form-control" autocomplete="off" required
                                    maxlength="16" pattern="[0-9]{16}" title="NIK harus 16 digit angka"
                                    value="{{ old('nik', $draft->nik ?? '') }}">
                                <small class="text-muted">16 digit angka sesuai KTP.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">No. Telepon / WhatsApp <span style="color: red;">*</span></label>
                                <input type="text" inputmode="numeric" name="no_telp" class="form-control" autocomplete="off" required
                                    value="{{ old('no_telp', $draft->no_telp ?? Auth::user()->no_hp) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Email <span style="color: red;">*</span></label>
                                <input type="email" name="email" class="form-control" autocomplete="off" required
                                    value="{{ old('email', $draft->email ?? Auth::user()->email) }}">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Agama <span style="color: red;">*</span></label>
                                <select name="agama" class="form-control" required>
                                    <option value="">-- Pilih Agama --</option>
                                    @foreach (['islam' => 'Islam', 'kristen' => 'Kristen', 'katolik' => 'Katolik', 'hindu' => 'Hindu', 'buddha' => 'Buddha', 'konghucu' => 'Konghucu'] as $value => $label)
                                        <option value="{{ $value }}" {{ old('agama', $draft->agama ?? '') == $value ? 'selected' : '' }}>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Jenis Kelamin <span style="color: red;">*</span></label>
                                <select name="jenis_kelamin" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin', $draft->jenis_kelamin ?? '') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin', $draft->jenis_kelamin ?? '') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Tanggal Lahir <span style="color: red;">*</span></label>
                                <input type="date" name="tanggal_lahir" class="form-control" required
                                    value="{{ old('tanggal_lahir', optional($draft)->tanggal_lahir) }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Tempat Lahir <span style="color: red;">*</span></label>
                                <input type="text" name="tempat_lahir" class="form-control" autocomplete="off" required
                                    placeholder="Contoh: Pati"
                                    value="{{ old('tempat_lahir', $draft->tempat_lahir ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Alamat Lengkap <span style="color: red;">*</span></label>
                                <input type="text" name="alamat" class="form-control" autocomplete="off" required
                                    placeholder="Jalan, RT/RW, Desa, Kecamatan, Kabupaten"
                                    value="{{ old('alamat', $draft->alamat ?? '') }}">
                            </div>
                            
                            <!-- TAMBAHAN: SUMBER INFORMASI -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Sumber Informasi <span style="color: red;">*</span></label>
                                <select name="sumber_informasi" class="form-control" required>
                                    <option value="">-- Pilih Sumber Informasi --</option>
                                    <option value="Media Sosial (Instagram/Facebook/TikTok)" {{ old('sumber_informasi', $draft->sumber_informasi ?? '') == 'Media Sosial' ? 'selected' : '' }}>Media Sosial</option>
                                    <option value="Website Resmi STT Pati" {{ old('sumber_informasi', $draft->sumber_informasi ?? '') == 'Website Resmi STT Pati' ? 'selected' : '' }}>Website Resmi STT Pati</option>
                                    <option value="Teman / Alumni" {{ old('sumber_informasi', $draft->sumber_informasi ?? '') == 'Teman / Alumni' ? 'selected' : '' }}>Teman / Alumni</option>
                                    <option value="Sosialisasi ke Sekolah (termasuk Guru BK)" {{ old('sumber_informasi', $draft->sumber_informasi ?? '') == 'Sosialisasi Sekolah (termasuk Guru BK)' ? 'selected' : '' }}>Sosialisasi Sekolah (termasuk Guru BK)</option>
                                    <option value="Lainnya" {{ old('sumber_informasi', $draft->sumber_informasi ?? '') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>

                        </div>

                        <!-- ====================== OPSI PENDAFTARAN BEASISWA ====================== -->
                        <h5 style="font-size: 15px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin: 30px 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">
                            Opsi Pendaftaran Beasiswa
                        </h5>

                        <p style="font-weight: 700; color: #1a3a6b; font-size: 15px; margin-bottom: 14px;">
                            Apakah Anda ingin mendaftar beasiswa?
                        </p>

                        {{-- Pilihan besar: Tidak / Ya --}}
                        <div class="row" id="pilihanBeasiswa">
                            <div class="col-md-6 mb-3">
                                <div class="card-opsi {{ old('daftar_beasiswa', $draft->daftar_beasiswa ?? '0') === '0' ? 'aktif-abu' : '' }}"
                                    data-pilihan="0" role="button" tabindex="0">
                                    <div class="card-opsi-ikon" style="background:#e8eef7; color:#1a3a6b;">
                                        <i class="bi bi-journal-check"></i>
                                    </div>
                                    <div>
                                        <div class="card-opsi-judul">Tidak, Saya Daftar Biasa</div>
                                        <div class="card-opsi-desc">Lanjutkan mengisi formulir pendaftaran</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card-opsi {{ old('daftar_beasiswa', $draft->daftar_beasiswa ?? '0') === '1' ? 'aktif-emas' : '' }}"
                                    data-pilihan="1" role="button" tabindex="0">
                                    <div class="card-opsi-ikon" style="background:#fff4d6; color:#b8860b;">
                                        <i class="bi bi-award"></i>
                                    </div>
                                    <div>
                                        <div class="card-opsi-judul">Ya, Saya Ingin Mendaftar Beasiswa</div>
                                        <div class="card-opsi-desc">Dapatkan rekomendasi beasiswa sesuai kriteria Anda</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <input type="hidden" name="daftar_beasiswa" id="daftarBeasiswa"
                            value="{{ old('daftar_beasiswa', $draft->daftar_beasiswa ?? '0') }}">
                        <input type="hidden" name="beasiswa_pilihan" id="beasiswaPilihan"
                            value="{{ old('beasiswa_pilihan', $draft->beasiswa_pilihan ?? '') }}">

                        {{-- Pilih beasiswa (muncul jika pilih "Ya") --}}
                        <div id="blokPilihBeasiswa"
                            style="display: {{ old('daftar_beasiswa', $draft->daftar_beasiswa ?? '0') === '1' ? 'block' : 'none' }}; margin-top: 6px;">
                            <p style="font-weight: 700; color: #1a3a6b; font-size: 15px; margin-bottom: 12px;">
                                Pilih Beasiswa Anda:
                            </p>
                            <div class="row" id="daftarPilihanBeasiswa">
                                @foreach (\App\Models\Beasiswa::where('aktif', true)->orderBy('id')->get() as $b)
                                    <div class="col-md-4 col-6 mb-3">
                                        <div class="card-beasiswa {{ old('beasiswa_pilihan', $draft->beasiswa_pilihan ?? '') === $b->kode ? 'aktif' : '' }}"
                                            data-kode="{{ $b->kode }}" role="button" tabindex="0">
                                            <i class="bi bi-patch-check-fill"></i>
                                            <span>{{ $b->nama }}</span>
                                            @if ($b->teksSyarat())
                                                <small style="display:block; font-size:10.5px; opacity:.8; margin-top:4px;">
                                                    Syarat: {{ strip_tags(html_entity_decode($b->teksSyarat())) }}
                                                </small>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <!-- ====================== 2. DATA AKADEMIK ====================== -->
                        <h5 style="font-size: 15px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin: 30px 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">2. Data Akademik</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Nama Sekolah Asal <span style="color: red;">*</span></label>
                                <input type="text" name="asal_sekolah" class="form-control" autocomplete="off" required
                                    placeholder="Contoh: SMA Negeri 1 Pati"
                                    value="{{ old('asal_sekolah', $draft->asal_sekolah ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Jurusan Sekolah <span style="color: red;">*</span></label>
                                <input type="text" name="jurusan" class="form-control" autocomplete="off" required
                                    placeholder="Contoh: IPA / IPS / Teknik Komputer"
                                    value="{{ old('jurusan', $draft->jurusan ?? '') }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Sumber Nilai<span style="color: red;">*</span></label>
                                <select name="sumber_nilai" class="form-control" required>
                                    <option value="">-- Pilih Sumber Nilai --</option>
                                    @foreach (['Nilai Rapor Terakhir', 'Nilai Akhir Ujian Sekolah'] as $sumber)
                                        <option value="{{ $sumber }}" {{ old('sumber_nilai', $draft->sumber_nilai ?? '') == $sumber ? 'selected' : '' }}>{{ $sumber }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Nilai Rata-rata <span style="color: red;">*</span></label>
                                <input type="text" inputmode="decimal" name="nilai_rata_rata" id="nilai_rata_rata"
                                    class="form-control" autocomplete="off"
                                    placeholder="Contoh: 85.5" required disabled
                                    value="{{ old('nilai_rata_rata', $draft->nilai_rata_rata ?? '') }}">
                                <small class="text-muted" id="info_nilai_rata_rata">Pilih sumber nilai terlebih dahulu.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Pilihan Program Studi <span style="color: red;">*</span></label>
                                <select name="program_studi" id="program_studi" class="form-control" required>
                                    <option value="">-- Pilih Program Studi --</option>
                                    @foreach (['S1 Informatika', 'S1 Teknik Elektro', 'S1 Manajemen'] as $prodi)
                                        <option value="{{ $prodi }}" {{ old('program_studi', $draft->program_studi ?? '') == $prodi ? 'selected' : '' }}>{{ $prodi }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- ====================== KRITERIA SAW BEASISWA (C1 - C4) ====================== -->
                        <div id="blokPenilaianSaw" style="display: none;">
                        <h5 style="font-size: 15px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin: 30px 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">Data Penilaian Beasiswa</h5>

                        <div class="row">
                            <div class="col-md-3 col-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Penghasilan Orang Tua <span style="color: red;">*</span></label>
                                <input type="number" name="penghasilan_orang_tua" id="rek_c2"
                                    class="form-control no-spinner" min="1" placeholder="2500000" required
                                    value="{{ old('penghasilan_orang_tua', $draft->penghasilan_orang_tua ?? '') }}">
                                <small class="text-muted">Cost &middot; rupiah per bulan</small>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Jumlah Tanggungan <span style="color: red;">*</span></label>
                                <input type="number" name="jumlah_tanggungan" id="rek_c3"
                                    class="form-control no-spinner" min="0" max="20" step="1"
                                    placeholder="3" required
                                    value="{{ old('jumlah_tanggungan', $draft->jumlah_tanggungan ?? '') }}">
                                <small class="text-muted">Benefit &middot; jumlah orang</small>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Prestasi <span style="color: red;">*</span></label>
                                <select name="prestasi" id="rek_c4" class="form-control" required>
                                    <option value="">-- Pilih Prestasi --</option>
                                    @foreach (\App\Services\BeasiswaRecommenderService::PRESTASI as $skala => $label)
                                        <option value="{{ $skala }}" {{ (string) old('prestasi', $draft->prestasi ?? '') === (string) $skala ? 'selected' : '' }}>
                                            {{ $skala }} - {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Benefit &middot; skala 1-5</small>
                            </div>
                            <div class="col-md-3 col-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Desil DTKS <span style="color: red;">*</span></label>
                                <input type="number" name="desil_dtks" id="rek_desil"
                                    class="form-control no-spinner" min="1" max="10" step="1"
                                    placeholder="4" required
                                    value="{{ old('desil_dtks', $draft->desil_dtks ?? '') }}">
                                <small class="text-muted">Syarat Beasiswa KIP: &le; 4</small>
                            </div>
                        </div>

                        <button type="button" id="btnRekomendasi" class="btn btn-warning mb-3"
                            style="font-weight: 800; color: #1a3a6b;">
                            <i class="bi bi-award"></i> Cek Rekomendasi Beasiswa
                        </button>

                        <div id="hasilRekomendasi" style="margin-bottom: 10px; display: none;"></div>
                        </div><!-- /#blokPenilaianSaw -->

                        <h5 style="font-size: 15px; font-weight: 800; color: #1a3a6b; text-transform: uppercase; letter-spacing: 1px; margin: 30px 0 20px 0; padding-bottom: 10px; border-bottom: 2px solid #f4b400; display: inline-block;">Upload Berkas Persyaratan</h5>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Upload Scan Nilai Akhir Ujian Sekolah <span style="color: red;">*</span></label>
                                <input type="file" name="foto" class="form-control file-input" accept=".jpg,.jpeg,.png" required style="padding: 9px;">
                                <small class="text-muted file-info"></small>
                                <small class="text-muted d-block">Format JPG/PNG, maks 2MB.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Scan Ijazah / SKL <span style="color: red;">*</span></label>
                                <input type="file" name="ijazah" class="form-control file-input" accept=".jpg,.jpeg,.png,.pdf" required style="padding: 9px;">
                                <small class="text-muted file-info"></small>
                                <small class="text-muted d-block">Format JPG/PNG/PDF, maks 2MB.</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label" style="font-weight: 600; color: #1a3a6b;">Upload Scan Rapor Terakhir <span style="color: red;">*</span></label>
                                <input type="file" name="rapor" class="form-control file-input" accept=".jpg,.jpeg,.png,.pdf" required style="padding: 9px;">
                                <small class="text-muted file-info"></small>
                                <small class="text-muted d-block">Format JPG/PNG/PDF, maks 2MB.</small>
                            </div>
                        </div>

                        <!-- ====================== TOMBOL AKSI ====================== -->
                        <div style="margin-top: 40px; display: flex; gap: 15px; flex-wrap: wrap;">
                            <button type="submit" formaction="/simpan-draft" formnovalidate
                                style="flex: 1; min-width: 200px; padding: 16px; background: #ffffff; color: #1a3a6b; border: 2px solid #1a3a6b; border-radius: 10px; font-weight: 800; font-size: 16px; cursor: pointer; transition: all 0.3s; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                                <i class="bi bi-save" style="margin-right: 8px;"></i> Simpan Draft
                            </button>

                            <button type="submit"
                                style="flex: 2; min-width: 250px; padding: 16px; background: #1a3a6b; color: #ffffff; border: none; border-radius: 10px; font-weight: 800; font-size: 16px; cursor: pointer; transition: all 0.3s; box-shadow: 0 8px 20px rgba(26, 58, 107, 0.25);">
                                Kirim Pendaftaran Sekarang <i class="bi bi-send-fill" style="margin-left: 8px;"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </section>

    <style>
        .form-control {
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 14px;
            transition: all 0.3s;
        }
        .form-control:focus {
            border-color: #f4b400;
            box-shadow: 0 0 0 3px rgba(244, 180, 0, 0.15);
            outline: none;
        }
        button[type="submit"]:hover {
            background: #f4b400 !important;
            color: #1a3a6b !important;
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(244, 180, 0, 0.4) !important;
        }

        /* Sembunyikan panah naik/turun pada input angka */
        .no-spinner::-webkit-outer-spin-button,
        .no-spinner::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .no-spinner {
            -moz-appearance: textfield;
            appearance: textfield;
        }

        /* ============================================================
           KARTU OPSI PENDAFTARAN BEASISWA
           ============================================================ */
        .card-opsi {
            display: flex;
            align-items: center;
            gap: 14px;
            background: #ffffff;
            border: 2px solid #e0e6ef;
            border-radius: 12px;
            padding: 18px 16px;
            cursor: pointer;
            transition: all 0.25s ease;
            height: 100%;
        }
        .card-opsi:hover {
            border-color: #b9c8dc;
            transform: translateY(-3px);
            box-shadow: 0 8px 22px rgba(26, 58, 107, 0.10);
        }
        .card-opsi-ikon {
            width: 46px;
            height: 46px;
            min-width: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }
        .card-opsi-judul {
            font-weight: 800;
            font-size: 14.5px;
            color: #1a3a6b;
            line-height: 1.3;
        }
        .card-opsi-desc {
            font-size: 12px;
            color: #7b8a9e;
            margin-top: 3px;
            line-height: 1.4;
        }
        .card-opsi.aktif-abu {
            border-color: #1a3a6b;
            background: #f4f7fc;
            box-shadow: 0 0 0 3px rgba(26, 58, 107, 0.12);
        }
        .card-opsi.aktif-emas {
            border-color: #f4b400;
            background: #fffdf5;
            box-shadow: 0 0 0 3px rgba(244, 180, 0, 0.18);
        }

        .card-beasiswa {
            background: #ffffff;
            border: 1.5px solid #e0e6ef;
            border-radius: 10px;
            padding: 14px 12px;
            text-align: center;
            cursor: pointer;
            font-size: 13px;
            font-weight: 700;
            color: #1a3a6b;
            transition: all 0.22s ease;
            height: 100%;
        }
        .card-beasiswa i {
            display: block;
            font-size: 20px;
            color: #c3ccd9;
            margin-bottom: 6px;
            transition: color 0.22s ease;
        }
        .card-beasiswa:hover {
            border-color: #f4b400;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(244, 180, 0, 0.18);
        }
        .card-beasiswa:hover i {
            color: #f4b400;
        }
        .card-beasiswa.aktif {
            border-color: #f4b400;
            background: #fff8e1;
            box-shadow: 0 0 0 3px rgba(244, 180, 0, 0.20);
        }
        .card-beasiswa.aktif i {
            color: #b8860b;
        }

        /* Animasi munculnya form SAW */
        .anim-slide {
            animation: slideDown 0.4s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-14px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Tampilan input yang terkunci */
        .form-control:disabled {
            background: #f1f3f5;
            cursor: not-allowed;
            opacity: 0.75;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ---------- Nilai Rata-rata aktif setelah Sumber Nilai dipilih ---------- */
            var sumberNilai = document.querySelector('select[name="sumber_nilai"]');
            var nilaiRata = document.getElementById('nilai_rata_rata');
            var infoNilai = document.getElementById('info_nilai_rata_rata');

            if (sumberNilai && nilaiRata) {
                function sinkronNilaiRata() {
                    var terisi = sumberNilai.value !== '';

                    if (terisi) {
                        nilaiRata.disabled = false;
                        nilaiRata.style.background = '';
                        nilaiRata.style.cursor = '';
                        if (infoNilai) {
                            infoNilai.textContent = 'Masukkan nilai sesuai sumber yang dipilih.';
                            infoNilai.style.color = '';
                        }
                    } else {
                        nilaiRata.disabled = true;
                        if (infoNilai) {
                            infoNilai.textContent = 'Pilih sumber nilai terlebih dahulu.';
                            infoNilai.style.color = '#e0a800';
                        }
                    }
                }

                sumberNilai.addEventListener('change', sinkronNilaiRata);
                sinkronNilaiRata();

                // Input disabled tidak ikut terkirim. Aktifkan sebentar sebelum kirim
                // supaya nilai rata-rata tetap tersimpan, lalu validasi server yang menentukan.
                nilaiRata.closest('form').addEventListener('submit', function () {
                    nilaiRata.disabled = false;
                });
            }

            /* ==========================================================
               OPSI PENDAFTARAN BEASISWA (show/hide bertahap)
               Tahap 1: pilih Tidak / Ya
               Tahap 2: jika Ya -> pilih beasiswa
               Tahap 3: jika beasiswa dipilih -> form SAW muncul
               ========================================================== */
            (function () {
                var hiddenDaftar   = document.getElementById('daftarBeasiswa');
                var hiddenPilihan  = document.getElementById('beasiswaPilihan');
                var kartuPilihan   = document.querySelectorAll('#pilihanBeasiswa .card-opsi');
                var blokPilih      = document.getElementById('blokPilihBeasiswa');
                var kartuBeasiswa  = document.querySelectorAll('#daftarPilihanBeasiswa .card-beasiswa');
                var blokSaw        = document.getElementById('blokPenilaianSaw');

                if (!hiddenDaftar || !blokSaw) {
                    return;
                }

                // Input SAW yang wajib hanya saat jalur beasiswa dipilih
                var inputSaw = blokSaw.querySelectorAll('#rek_c2, #rek_c3, #rek_c4, #rek_desil');

                function setWajibSaw(wajib) {
                    inputSaw.forEach(function (el) {
                        if (wajib) {
                            el.setAttribute('required', 'required');
                        } else {
                            el.removeAttribute('required');
                        }
                    });
                }

                function tampilkan(el, animasi) {
                    if (!el) return;
                    el.style.display = 'block';
                    if (animasi) {
                        el.classList.remove('anim-slide');
                        void el.offsetWidth; // paksa reflow agar animasi dapat diputar ulang
                        el.classList.add('anim-slide');
                    }
                }

                function sembunyikan(el) {
                    if (!el) return;
                    el.style.display = 'none';
                    el.classList.remove('anim-slide');
                }

                /**
                 * Sinkronkan seluruh tampilan berdasarkan state tersimpan.
                 */
                function render(animasi) {
                    var daftar = hiddenDaftar.value;
                    var pilih  = hiddenPilihan.value;

                    // Tahap 2: blok pilih beasiswa
                    if (daftar === '1') {
                        tampilkan(blokPilih, animasi);
                    } else {
                        sembunyikan(blokPilih);
                        hiddenPilihan.value = '';
                        pilih = '';
                    }

                    // Tahap 3: form SAW
                    if (daftar === '1' && pilih !== '') {
                        tampilkan(blokSaw, animasi);
                        setWajibSaw(true);
                    } else {
                        sembunyikan(blokSaw);
                        setWajibSaw(false);
                    }

                    // Penanda kartu beasiswa
                    kartuBeasiswa.forEach(function (k) {
                        k.classList.toggle('aktif', k.dataset.kode === hiddenPilihan.value);
                    });
                }

                // Klik kartu Tidak / Ya
                kartuPilihan.forEach(function (kartu) {
                    function pilihKartu() {
                        hiddenDaftar.value = kartu.dataset.pilihan;

                        kartuPilihan.forEach(function (k) {
                            k.classList.remove('aktif-abu', 'aktif-emas');
                        });
                        kartu.classList.add(kartu.dataset.pilihan === '1' ? 'aktif-emas' : 'aktif-abu');

                        // Kalau pilih "Tidak", beasiswa ikut direset
                        if (kartu.dataset.pilihan === '0') {
                            hiddenPilihan.value = '';
                        }

                        render(true);
                    }

                    kartu.addEventListener('click', pilihKartu);
                    kartu.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            pilihKartu();
                        }
                    });
                });

                // Klik salah satu beasiswa
                kartuBeasiswa.forEach(function (kartu) {
                    function pilihBeasiswa() {
                        // klik ulang pada kartu yang sama -> batalkan pilihan
                        hiddenPilihan.value = (hiddenPilihan.value === kartu.dataset.kode)
                            ? ''
                            : kartu.dataset.kode;

                        render(true);
                    }

                    kartu.addEventListener('click', pilihBeasiswa);
                    kartu.addEventListener('keydown', function (e) {
                        if (e.key === 'Enter' || e.key === ' ') {
                            e.preventDefault();
                            pilihBeasiswa();
                        }
                    });
                });

                // Kondisi awal (mis. saat memuat draft)
                render(false);
            })();

            /* ---------- Cek Rekomendasi Beasiswa (SAW) ---------- */
            var btnRek = document.getElementById('btnRekomendasi');
            if (btnRek) {
                var kotak = document.getElementById('hasilRekomendasi');

                function ambilNilai() {
                    function v(id) {
                        var el = document.getElementById(id);
                        return el ? el.value : '';
                    }
                    return {
                        c1_rapor:       v('nilai_rata_rata'),
                        c2_penghasilan: v('rek_c2'),
                        c3_tanggungan:  v('rek_c3'),
                        c4_prestasi:    v('rek_c4'),
                        desil_dtks:     v('rek_desil'),
                        program_studi:  v('program_studi')
                    };
                }

                btnRek.addEventListener('click', function () {
                    var nilai = ambilNilai();
                    var wajib = ['c1_rapor', 'c2_penghasilan', 'c3_tanggungan', 'c4_prestasi', 'desil_dtks'];
                    var kosong = wajib.filter(function (k) { return nilai[k] === ''; });

                    if (kosong.length > 0) {
                        kotak.style.display = 'block';
                        kotak.innerHTML = '<div class="alert alert-warning mb-0" style="font-size:13px;">' +
                            'Mohon lengkapi C1 Rapor, C2 Penghasilan, C3 Tanggungan, C4 Prestasi, dan Desil DTKS terlebih dahulu.</div>';
                        return;
                    }

                    btnRek.disabled = true;
                    btnRek.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Menghitung...';

                    function pulihkanTombol() {
                        btnRek.disabled = false;
                        btnRek.innerHTML = '<i class="bi bi-award"></i> Cek Rekomendasi Beasiswa';
                    }

                    function tampilkanPesan(isi, jenis) {
                        kotak.style.display = 'block';
                        kotak.innerHTML = '<div class="alert alert-' + (jenis || 'danger') +
                            ' mb-0" style="font-size:13px;">' + isi + '</div>';
                    }

                    var tokenInput = document.querySelector('input[name="_token"]');

                    if (!tokenInput) {
                        pulihkanTombol();
                        tampilkanPesan('Sesi formulir tidak ditemukan. Muat ulang halaman lalu coba lagi.');
                        return;
                    }

                    fetch('{{ route('rekomendasi.beasiswa') }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': tokenInput.value,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify(nilai)
                    })
                    .then(function (r) {
                        return r.text().then(function (teks) {
                            var data = null;
                            try { data = JSON.parse(teks); } catch (e) { data = null; }
                            return { status: r.status, ok: r.ok, data: data };
                        });
                    })
                    .then(function (res) {
                        pulihkanTombol();

                        if (res.data) {
                            if (!res.ok || !res.data.success) {
                                var msg = res.data.message || 'Gagal menghitung rekomendasi.';
                                if (res.data.errors) {
                                    msg = Object.values(res.data.errors).flat().join(' ');
                                }
                                tampilkanPesan(msg);
                                return;
                            }
                        } else {
                            var pesan = 'Server membalas dengan status ' + res.status + '.';
                            if (res.status === 419) {
                                pesan = 'Sesi Anda sudah berakhir. Muat ulang halaman lalu coba lagi.';
                            } else if (res.status >= 500) {
                                pesan = 'Terjadi kesalahan di server (status ' + res.status + '). Hubungi panitia PMB.';
                            }
                            tampilkanPesan(pesan);
                            return;
                        }

                        var data = res.data;
                        var teratas = data.teratas;
                        var html = '<div style="font-size:13.5px;">';

                        html += '<div style="background:#e8f8f1; border:1px solid #b7ebd4; border-radius:10px; padding:14px 16px; margin-bottom:14px;">';
                        if (teratas) {
                            html += '<div style="font-size:11.5px; color:#0f9b6c; font-weight:700; text-transform:uppercase; letter-spacing:.5px; margin-bottom:4px;">Rekomendasi Utama</div>';
                            html += '<div style="font-size:17px; font-weight:800; color:#1a3a6b;">' + teratas.nama + '</div>';
                            html += '<div style="font-size:12.5px; color:#5a6b82;">Skor SAW ' + teratas.skor.toFixed(6) + '</div>';
                        } else {
                            html += '<div style="font-size:13px; color:#8a6400;">Belum ada beasiswa yang memenuhi syarat mutlak berdasarkan data Anda.</div>';
                        }
                        html += '</div>';

                        data.rekomendasi.forEach(function (r) {
                            var warna = r.memenuhi ? (r.peringkat === 1 ? '#1cc88a' : '#4e73df') : '#adb5bd';
                            var label = r.memenuhi
                                ? (r.peringkat === 1 ? '<span class="badge badge-success ml-2">Paling Cocok</span>' : '')
                                : '<span class="badge badge-secondary ml-2">Tidak memenuhi syarat</span>';

                            html += '<div style="border:1px solid #e3e6f0; border-left:4px solid ' + warna +
                                    '; border-radius:8px; padding:12px 14px; margin-bottom:10px; background:#fff;">' +
                                    '<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap;">' +
                                        '<strong style="color:#1a3a6b;">' + r.peringkat + '. ' + r.nama + label + '</strong>' +
                                        '<span style="font-weight:800; color:' + warna + ';">' + (r.skor * 100).toFixed(2) + '%</span>' +
                                    '</div>' +
                                    '<div style="margin-top:6px; height:8px; background:#eef1f6; border-radius:4px; overflow:hidden;">' +
                                        '<div style="width:' + Math.min(100, r.skor * 100) + '%; height:100%; background:' + warna + ';"></div>' +
                                    '</div>';

                            if (r.deskripsi) {
                                html += '<div style="font-size:12.5px; color:#666; margin-top:8px;">' + r.deskripsi + '</div>';
                            }

                            if (r.syarat) {
                                html += '<div style="font-size:12px; color:#8a6400; margin-top:6px;">' +
                                    '<i class="bi bi-info-circle"></i> Syarat: ' + r.syarat + '</div>';
                            }

                            if (!r.memenuhi && r.alasan && r.alasan.length) {
                                html += '<div style="font-size:12px; color:#c53030; margin-top:4px;">' +
                                    '<i class="bi bi-exclamation-circle"></i> ' + r.alasan.join('; ') + '</div>';
                            }

                            html += '<div style="margin-top:8px; font-size:11.5px; color:#888;">' +
                                Object.values(r.rincian || {}).map(function (d) {
                                    return d.label + ' &rarr; r ' + d.r.toFixed(4) + ' &times; ' + d.bobot +
                                        ' = ' + d.kontribusi.toFixed(4);
                                }).join('<br>') +
                                '</div>';

                            html += '</div>';
                        });

                        html += '</div>';
                        kotak.style.display = 'block';
                        kotak.innerHTML = html;
                    })
                    .catch(function (err) {
                        pulihkanTombol();
                        tampilkanPesan('Gagal menghubungi server: ' + (err && err.message ? err.message : 'tidak diketahui') +
                            '. Periksa koneksi Anda lalu coba lagi.');
                    });
                });
            }

            /* ---------- Preview nama file upload ---------- */            document.querySelectorAll('.file-input').forEach(function (el) {
                el.addEventListener('change', function () {
                    var infoEl = this.parentElement.querySelector('.file-info');
                    if (!infoEl) return;
                    if (this.files && this.files.length > 0) {
                        var file = this.files[0];
                        var sizeKB = (file.size / 1024).toFixed(0);
                        infoEl.textContent = '📎 ' + file.name + ' (' + sizeKB + ' KB)';
                        infoEl.style.color = '#0b4f8a';
                    } else {
                        infoEl.textContent = '';
                    }
                });
            });

            /* ---------- Sanitasi angka (NIK, No Telp) ---------- */
            ['nik', 'no_telp'].forEach(function (name) {
                var el = document.querySelector('input[name="' + name + '"]');
                if (el) {
                    el.addEventListener('input', function () {
                        this.value = this.value.replace(/[^0-9]/g, '');
                    });
                }
            });
        });
    </script>

@endsection