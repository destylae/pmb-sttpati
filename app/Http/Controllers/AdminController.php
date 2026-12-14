<?php

namespace App\Http\Controllers;

use App\Exports\PendaftarExport;
use App\Exports\PembayaranExport; // <-- TAMBAHAN
use App\Models\Hasilspk;
use App\Models\PassingScore;
use App\Models\SiswaCalon;
use App\Services\BeasiswaRecommenderService;
use App\Services\SawService;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class AdminController extends Controller
{
    public function index()
    {
        $lengkap = fn ($q) => $q->whereNotNull('nilai_rata_rata')
            ->whereNotNull('penghasilan_orang_tua')
            ->whereNotNull('jumlah_tanggungan')
            ->whereNotNull('prestasi');

        $diterima = SiswaCalon::where($lengkap)->count();
        $gagal = SiswaCalon::where(function ($sub) {
            $sub->whereNull('nilai_rata_rata')
                ->orWhereNull('penghasilan_orang_tua')
                ->orWhereNull('jumlah_tanggungan')
                ->orWhereNull('prestasi');
        })->count();
        $semua = SiswaCalon::count();

        return view('admin.index', [
            'gagal'           => $gagal,
            'diterima'        => $diterima,
            'semua'           => $semua,
            'kriteria'        => \App\Models\Kriteria::count(),
            'jumlahBeasiswa'  => \App\Models\Beasiswa::where('aktif', true)->count(),
            'hasil'           => Hasilspk::with('siswacalon')->get(),
        ]);
    }

    public function detail($id)
    {
        $data = SiswaCalon::find($id);

        if (!$data) {
            Alert::error('Data Tidak Ditemukan', 'Data pendaftar sudah tidak tersedia.');
            return redirect('/admin/mendaftar');
        }

        return view('admin.detail', [
            'detailsiswa' => $data,
            'rekomendasi' => $this->rekomendasiBeasiswa($data),
        ]);
    }

    protected function rekomendasiBeasiswa(SiswaCalon $siswa): array
    {
        $saw = app(\App\Services\SawService::class);

        return app(\App\Services\BeasiswaRecommenderService::class)->rekomendasi(
            $saw->nilaiMentah($siswa),
            [
                'program_studi' => $siswa->program_studi,
                'desil_dtks'    => $siswa->desil_dtks,
            ]
        );
    }

    public function editData($id, Request $request)
    {
        $data = SiswaCalon::find($id);

        if (!$data) {
            Alert::error('Data Tidak Ditemukan', 'Data pendaftar sudah tidak tersedia.');
            return redirect('/admin/mendaftar');
        }

        return view('admin.editdata', [
            'detailsiswa' => $data
        ]);
    }

    public function mendaftar()
    {
        return view('admin.mendaftar', [
            'siswacalons' => Hasilspk::with('siswacalon')->get()
        ]);
    }

    public function mendaftarStore(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'no_telp' => ['required', 'max:15', Rule::unique('siswa_calons', 'no_telp')],
            'email' => ['required', 'email', Rule::unique('siswa_calons', 'email')],
            'agama' => 'required',
            'tanggal_lahir' => 'required',
            'tempat_lahir' => 'required',
            'asal_sekolah' => 'required',
            'jurusan' => 'required',
            'jk' => 'required|in:L,P',
            'alamat' => 'required|max:255',
            'nilai_rata_rata' => 'required|numeric|between:0,100',
            'penghasilan_orang_tua' => 'required|numeric|min:1',
            'jumlah_tanggungan' => 'required|integer|min:0|max:20',
            'prestasi' => 'required|integer|between:1,5',
            'desil_dtks' => 'required|integer|between:1,10',
            'sumber_nilai' => 'required',
        ], [
            'no_telp.unique' => 'Nomor telepon sudah dipakai pendaftar lain.',
            'email.unique' => 'Email sudah dipakai pendaftar lain.',
        ]);

        $validatedData['jenik_kelamin'] = $validatedData['jk'];
        unset($validatedData['jk']);

        $siswa = SiswaCalon::create($validatedData);

        $hasil = Hasilspk::firstOrNew(['id_siswacalon' => $siswa->id]);
        if (!$hasil->exists) {
            $hasil->status = 'Diproses';
        }
        $hasil->save();

        app(SawService::class)->hitungSemua();

        Alert::success('Berhasil', 'Data anda sudah terekap, Silahkan tunggu info pengumuman!');
        return redirect('/admin/mendaftar');
    }

    public function dataUpdate(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|max:255',
            'no_telp' => ['required', 'max:15', Rule::unique('siswa_calons', 'no_telp')->ignore($id)],
            'email' => ['required', 'email', Rule::unique('siswa_calons', 'email')->ignore($id)],
            'agama' => 'required',
            'tanggal_lahir' => 'required',
            'tempat_lahir' => 'required',
            'asal_sekolah' => 'required',
            'jurusan' => 'required',
            'jk' => 'required|in:L,P',
            'alamat' => 'required|max:255',
            'nilai_rata_rata' => 'required|numeric|between:0,100',
            'penghasilan_orang_tua' => 'required|numeric|min:1',
            'jumlah_tanggungan' => 'required|integer|min:0|max:20',
            'prestasi' => 'required|integer|between:1,5',
            'desil_dtks' => 'required|integer|between:1,10',
            'sumber_nilai' => 'required',
        ], [
            'no_telp.unique' => 'Nomor telepon sudah dipakai pendaftar lain.',
            'email.unique' => 'Email sudah dipakai pendaftar lain.',
        ]);

        $validatedData['jenik_kelamin'] = $validatedData['jk'];
        unset($validatedData['jk']);

        try {
            $data = SiswaCalon::findOrFail($id);
            $data->update($validatedData);

            app(SawService::class)->hitungSemua();

            Alert::success('Berhasil', 'Data berhasil di update!');
            return redirect('/admin/mendaftar');
        } catch (\Throwable $th) {
            return back()->withErrors(['name' => 'Gagal menyimpan: ' . $th->getMessage()]);
        }
    }

    public function diterima()
    {
        $diterima = Hasilspk::with('siswacalon')
            ->whereHas('siswacalon', function ($q) {
                $q->whereNotNull('nilai_rata_rata')
                    ->whereNotNull('penghasilan_orang_tua')
                    ->whereNotNull('jumlah_tanggungan')
                    ->whereNotNull('prestasi');
            })
            ->orderByDesc('hasil')
            ->get();

        return view('admin.diterima', [
            'siswacalons' => $diterima
        ]);
    }

    public function gagal()
    {
        $gagal = Hasilspk::with('siswacalon')
            ->whereHas('siswacalon', function ($q) {
                $q->where(function ($sub) {
                    $sub->whereNull('nilai_rata_rata')
                        ->orWhereNull('penghasilan_orang_tua')
                        ->orWhereNull('jumlah_tanggungan')
                        ->orWhereNull('prestasi');
                });
            })
            ->get();

        return view('admin.gagal', [
            'siswacalons' => $gagal
        ]);
    }

    public function hapusData($id)
    {
        $data = SiswaCalon::find($id);

        if ($data) {
            foreach (['foto', 'ijazah', 'kk'] as $berkas) {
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

    public function tambahData()
    {
        return view('admin.tambahdata');
    }

    public function penilaian()
    {
        return view('admin.penilaian', [
            'penilaian' => SiswaCalon::all()
        ]);
    }

    public function exportPendaftar()
    {
        $namaFile = 'data-pendaftar-pmb-stt-pati-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new PendaftarExport(), $namaFile);
    }

    // ==========================================
    // FITUR VERIFIKASI PEMBAYARAN
    // ==========================================

    public function pembayaran()
    {
        $pembayaran = SiswaCalon::whereNotNull('file_bukti_bayar')
                        ->orderByRaw("FIELD(status_pembayaran, 'Menunggu Verifikasi', 'Lunas', 'Ditolak')")
                        ->orderBy('updated_at', 'desc')
                        ->get();
        
        return view('admin.pembayaran', compact('pembayaran'));
    }

    public function verifikasiPembayaran(Request $request, $id)
    {
        $siswa = SiswaCalon::findOrFail($id);
        
        $request->validate([
            'status_pembayaran' => 'required|in:Lunas,Menunggu Verifikasi,Ditolak'
        ]);

        $siswa->status_pembayaran = $request->status_pembayaran;
        $siswa->save();

        return redirect('/admin/pembayaran')->with('toast_success', 'Status pembayaran ' . $siswa->name . ' berhasil diubah menjadi ' . $request->status_pembayaran);
    }

    // ==========================================
    // FITUR EXPORT PEMBAYARAN
    // ==========================================

    public function exportPembayaran()
    {
        $namaFile = 'data-pembayaran-pmb-stt-pati-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new PembayaranExport(), $namaFile);
    }
}