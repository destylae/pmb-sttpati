<?php

namespace App\Http\Controllers;

use App\Models\Hasilspk;
use App\Models\SiswaCalon;
use App\Models\User; 
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; 
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Services\SawService;
use RealRashid\SweetAlert\Facades\Alert;
use Barryvdh\DomPDF\Facade\Pdf;

class PendaftaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $draft = $this->cariDataPendaftar($user->id, $user->email);

        if ($draft && $draft->user_id === null) {
            $draft->user_id = $user->id;
            $draft->save();
        }

        if ($draft && $draft->status !== 'submitted') {
            $this->hapusBerkasDraft($draft);
            if ($draft->foto || $draft->ijazah || $draft->rapor) {
                $this->kosongkanBerkas($draft);
                $draft->save();
            }
        }

        return view('pendaftaran', ['draft' => $draft]);
    }

    private function cariDataPendaftar($userId, $email): ?SiswaCalon
    {
        return SiswaCalon::where('user_id', $userId)->latest('id')->first()
            ?? SiswaCalon::where('email', $email)->latest('id')->first();
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $existing = $this->cariDataPendaftar($user->id, $request->input('email') ?: $user->email);
        $this->gabungkanJenisKelamin($request);

        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'nik' => 'required|max:16', 
            'no_telp' => ['required', 'max:15', Rule::unique('siswa_calons', 'no_telp')->ignore($existing?->id)],
            'email' => ['required', 'email', Rule::unique('siswa_calons', 'email')->ignore($existing?->id)],
            'agama' => 'required',
            'jk' => 'required|in:L,P',
            'tanggal_lahir' => 'required',
            'tempat_lahir' => 'required',
            'alamat' => 'required|max:255',
            'sumber_informasi' => 'required|string|max:255',
            'program_studi' => 'required', 
            'asal_sekolah' => 'required',
            'jurusan' => 'required',
            'sumber_nilai' => 'required',
            'nilai_rata_rata' => 'required|numeric|between:0,100',
            'daftar_beasiswa' => 'nullable|in:0,1',
            'beasiswa_pilihan' => [
                'nullable',
                'string',
                Rule::exists('beasiswas', 'kode')->where('aktif', true),
                Rule::requiredIf(fn () => $request->input('daftar_beasiswa') === '1'),
            ],
            'penghasilan_orang_tua' => [Rule::requiredIf(fn () => $request->input('daftar_beasiswa') === '1'), 'nullable', 'numeric', 'min:1'],
            'jumlah_tanggungan' => [Rule::requiredIf(fn () => $request->input('daftar_beasiswa') === '1'), 'nullable', 'integer', 'min:0', 'max:20'],
            'prestasi' => [Rule::requiredIf(fn () => $request->input('daftar_beasiswa') === '1'), 'nullable', 'integer', 'between:1,5'],
            'desil_dtks' => [Rule::requiredIf(fn () => $request->input('daftar_beasiswa') === '1'), 'nullable', 'integer', 'between:1,10'],
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'ijazah' => 'required|mimes:jpeg,png,jpg,pdf|max:2048',
            'rapor' => 'required|mimes:jpeg,png,jpg,pdf|max:2048',
        ], [
            'no_telp.unique' => 'Nomor telepon sudah dipakai pendaftar lain.',
            'email.unique' => 'Email sudah dipakai pendaftar lain.',
            'sumber_informasi.required' => 'Sumber informasi wajib dipilih.',
            'foto.required' => 'Scan Nilai Akhir Ujian Sekolah wajib diunggah.',
            'ijazah.required' => 'Scan ijazah wajib diunggah.',
            'rapor.required' => 'Scan nilai rapor wajib diunggah.',
            'nilai_rata_rata.required' => 'Nilai rata-rata rapor wajib diisi.',
            'nilai_rata_rata.between' => 'Nilai rata-rata rapor harus antara 0 sampai 100.',
            'beasiswa_pilihan.required' => 'Silakan pilih beasiswa yang ingin Anda daftar.',
            'beasiswa_pilihan.exists' => 'Beasiswa yang dipilih tidak tersedia.',
            'penghasilan_orang_tua.required' => 'Penghasilan orang tua wajib diisi untuk pendaftar beasiswa.',
            'penghasilan_orang_tua.min' => 'Penghasilan orang tua harus lebih dari 0.',
            'jumlah_tanggungan.required' => 'Jumlah tanggungan keluarga wajib diisi untuk pendaftar beasiswa.',
            'prestasi.required' => 'Prestasi wajib dipilih untuk pendaftar beasiswa.',
            'prestasi.between' => 'Prestasi harus skala 1 sampai 5.',
            'desil_dtks.required' => 'Desil DTKS wajib diisi untuk pendaftar beasiswa.',
            'desil_dtks.between' => 'Desil DTKS harus antara 1 sampai 10.',
        ]);

        $validatedData['daftar_beasiswa'] = $request->input('daftar_beasiswa') === '1' ? '1' : '0';

        if ($validatedData['daftar_beasiswa'] === '0') {
            $validatedData['beasiswa_pilihan'] = null;
        }

        if (isset($validatedData['penghasilan_orang_tua'])) {
            $validatedData['penghasilan_orang_tua'] = (int) preg_replace('/[^0-9]/', '', (string) $validatedData['penghasilan_orang_tua']);
        }

        $validatedData = $this->mapJenisKelamin($validatedData);

        foreach (['foto', 'ijazah', 'rapor'] as $berkas) {
            if ($request->hasFile($berkas)) {
                $validatedData[$berkas] = $request->file($berkas)->store('post-images');
            }
        }

        try {
            $siswa = $existing ?: new SiswaCalon();
            $siswa->fill($validatedData);
            $siswa->user_id = $user->id;
            $siswa->status = 'submitted';
            $siswa->save();

            $hasil = Hasilspk::firstOrNew(['id_siswacalon' => $siswa->id]);
            if (!$hasil->exists) {
                $hasil->status = 'Diproses';
            }
            $hasil->save();

            app(SawService::class)->hitungSemua();
        } catch (QueryException $e) {
            return back()->withInput()->withErrors([
                'email' => 'Data gagal disimpan. Periksa kembali email/nomor telepon Anda.',
            ]);
        }

        Alert::success('Berhasil', 'Data pendaftaran Anda sudah terekap, Silahkan tunggu info pengumuman!');
        return redirect('/hasil');
    }

    public function simpanDraft(Request $request)
    {
        $user = Auth::user();

        $kolomDraft = [
            'name', 'nik', 'no_telp', 'email', 'agama', 'jk', 'jenis_kelamin', 'tanggal_lahir',
            'tempat_lahir', 'alamat', 'sumber_informasi', 
            'program_studi', 'asal_sekolah', 'jurusan',
            'jarak', 'sumber_nilai', 'nilai_rata_rata',
            'penghasilan_orang_tua', 'jumlah_tanggungan', 'penerima_kip',
            'prestasi', 'desil_dtks',
            'daftar_beasiswa', 'beasiswa_pilihan',
        ];

        $data = $this->mapJenisKelamin($request->only($kolomDraft));

        if (!isset($data['jenik_kelamin'])) {
            $nilai = $request->input('jenis_kelamin') ?? $request->input('jk');
            if ($nilai !== null) {
                $data['jenik_kelamin'] = $nilai;
            }
        }

        if (isset($data['penghasilan_orang_tua'])) {
            $data['penghasilan_orang_tua'] = (int) preg_replace('/[^0-9]/', '', (string) $data['penghasilan_orang_tua']);
        }

        $email = $data['email'] ?? $user->email;
        $existingDraft = $this->cariDataPendaftar($user->id, $email);

        try {
            if ($existingDraft) {
                if ($existingDraft->status !== 'submitted') {
                    $this->hapusBerkasDraft($existingDraft);
                    $this->kosongkanBerkas($existingDraft);
                    $existingDraft->status = 'draft';
                } else {
                    unset($data['foto'], $data['ijazah'], $data['rapor']);
                }

                $existingDraft->fill(array_filter($data, fn ($value) => $value !== null));
                $existingDraft->user_id = $user->id;
                $existingDraft->save();
            } else {
                $data['email'] = $email;
                $data['user_id'] = $user->id;
                $data['status'] = 'draft';
                $existingDraft = SiswaCalon::create($data);
            }
        } catch (QueryException $e) {
            return back()->withInput()->withErrors([
                'no_telp' => 'Draft gagal disimpan. Nomor telepon mungkin sudah dipakai pendaftar lain.',
            ]);
        }

        Alert::success('Draft Tersimpan', 'Data formulir berhasil disimpan. Berkas (foto, ijazah, rapor) perlu diunggah ulang saat mengirim pendaftaran.');
        return back(); 
    }

    private function gabungkanJenisKelamin(Request $request): void
    {
        if (!$request->filled('jk') && $request->filled('jenis_kelamin')) {
            $request->merge(['jk' => $request->input('jenis_kelamin')]);
        }

        if (!$request->filled('jenis_kelamin') && $request->filled('jk')) {
            $request->merge(['jenis_kelamin' => $request->input('jk')]);
        }
    }

    private function mapJenisKelamin(array $data): array
    {
        $nilai = $data['jk'] ?? $data['jenis_kelamin'] ?? null;

        if ($nilai !== null) {
            $data['jenik_kelamin'] = $nilai;
        }

        unset($data['jk'], $data['jenis_kelamin']);

        return $data;
    }

    private function kosongkanBerkas(SiswaCalon $siswa): void
    {
        foreach (['foto', 'ijazah', 'rapor'] as $berkas) {
            $siswa->{$berkas} = null;
        }
    }

    private function hapusBerkasDraft(SiswaCalon $siswa): void
    {
        if ($siswa->status === 'submitted') {
            return;
        }

        foreach (['foto', 'ijazah', 'rapor'] as $berkas) {
            $path = $siswa->{$berkas};
            if ($path && Storage::exists($path)) {
                Storage::delete($path);
            }
        }
    }

    public function hasil()
    {
        $user = Auth::user();
        
        $pendaftaran = SiswaCalon::where('user_id', $user->id)->first();
        
        $hasil = null;
        if ($pendaftaran) {
            $hasil = Hasilspk::where('id_siswacalon', $pendaftaran->id)->first();
        }

        return view('hasilpendaftaran', [
            'pendaftaran' => $pendaftaran,
            'hasil' => $hasil
        ]);
    }

    public function detailPendaftaran()
    {
        $user = Auth::user();
        $pendaftaran = SiswaCalon::where('user_id', $user->id)->first();

        if (!$pendaftaran) {
            Alert::warning('Perhatian', 'Anda belum melakukan pendaftaran.');
            return redirect('/hasil');
        }

        return view('detail-pendaftaran', [
            'pendaftaran' => $pendaftaran
        ]);
    }

    public function cetakFormulir()
    {
        $user = Auth::user();
        $pendaftaran = SiswaCalon::where('user_id', $user->id)->first();
        $hasil = Hasilspk::where('id_siswacalon', $pendaftaran->id ?? null)->first();

        if (!$pendaftaran) {
            Alert::error('Gagal', 'Data pendaftaran tidak ditemukan.');
            return redirect('/hasil');
        }

        $pdf = Pdf::loadView('pdf.formulir_pdf', [
            'pendaftaran' => $pendaftaran,
            'hasil' => $hasil,
            'user' => $user
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('Formulir_Pendaftaran_' . str_replace(' ', '_', $user->name) . '.pdf');
    }

    /**
     * Menampilkan Halaman Upload Bukti Pembayaran
     */
    public function halamanPembayaran()
    {
        $user = Auth::user();
        $pendaftaran = SiswaCalon::where('user_id', $user->id)->first();
        
        return view('pembayaran', [
            'pendaftaran' => $pendaftaran
        ]);
    }

    /**
     * Memproses Upload Bukti Pembayaran
     */
    public function uploadBuktiBayar(Request $request)
    {
        $request->validate([
            'tanggal_pembayaran' => 'required|date',
            'nominal_pembayaran' => 'required|numeric|min:1',
            'file_bukti_bayar' => 'required|mimes:jpg,jpeg,png,pdf,doc,docx|max:4096',
        ], [
            'file_bukti_bayar.mimes' => 'Format file harus JPG, PNG, PDF, DOC, atau DOCX.',
            'file_bukti_bayar.max' => 'Ukuran file maksimal 4 MB.',
        ]);

        $user = Auth::user();
        $pendaftaran = SiswaCalon::where('user_id', $user->id)->first();

        if ($pendaftaran) {
            // Hapus file lama jika ada (tambahkan disk 'public' saat mengecek)
            if ($pendaftaran->file_bukti_bayar && Storage::disk('public')->exists($pendaftaran->file_bukti_bayar)) {
                Storage::disk('public')->delete($pendaftaran->file_bukti_bayar);
            }

            // Simpan file baru ke disk 'public' agar bisa diakses dari browser
            $path = $request->file('file_bukti_bayar')->store('bukti-bayar', 'public');
            
            $pendaftaran->tanggal_pembayaran = $request->tanggal_pembayaran;
            $pendaftaran->nominal_pembayaran = $request->nominal_pembayaran;
            $pendaftaran->file_bukti_bayar = $path;
            $pendaftaran->status_pembayaran = 'Menunggu Verifikasi';
            $pendaftaran->save();

            Alert::success('Berhasil', 'Bukti pembayaran berhasil diunggah. Mohon tunggu verifikasi panitia maksimal 3 hari kerja.');
        } else {
            Alert::error('Gagal', 'Data pendaftaran tidak ditemukan.');
        }

        return redirect('/hasil');
    }

    public function hapusData($id)
    {
        $data = SiswaCalon::find($id);
        if ($data) {
            foreach (['foto', 'ijazah', 'rapor'] as $berkas) {
                $path = $data->{$berkas};
                if ($path && Storage::exists($path)) {
                    Storage::delete($path);
                }
            }
            $data->delete();
            app(SawService::class)->hitungSemua();
        }
        return redirect('/admin/mendaftar')->with('toast_success', 'Data berhasil dihapus');
    }

    public function storeAkun(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'no_hp' => 'required|string|max:20',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp, 
            'password' => Hash::make($request->password),
            'role' => 'pendaftar',
        ]);

        Auth::login($user);

        Alert::success('Berhasil', 'Akun berhasil dibuat! Silakan lengkapi formulir pendaftaran.');
        return redirect('/daftar'); 
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/daftar');
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }
}