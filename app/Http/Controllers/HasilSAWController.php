<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\Hasilspk;
use App\Models\Kriteria;
use App\Models\Normalisasi;
use App\Services\SawService;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class HasilSAWController extends Controller
{
    /**
     * Ranking berdasarkan skor SAW beasiswa terbaik.
     */
    public function index()
    {
        return view('admin.rank', [
            'hasil' => Hasilspk::whereHas('siswacalon')
                ->with('siswacalon')
                ->orderByDesc('hasil')
                ->get(),
        ]);
    }

    /**
     * Matriks keputusan C1-C4 + nilai normalisasi.
     */
    public function normalisasi()
    {
        return view('admin.perhitungan', [
            'normalisasi' => Normalisasi::orderByDesc('hasil')->get(),
            'kriterias'   => Kriteria::orderBy('kode_kriteria')->get(),
            'pembagi'     => app(SawService::class)->pembagi(),
        ]);
    }

    /**
     * Ketentuan penilaian: kriteria C1-C4 + ringkasan bobot tiap beasiswa.
     */
    public function kategori()
    {
        return view('admin.kategori.index', [
            'kriteria'  => Kriteria::orderBy('kode_kriteria')->get(),
            'beasiswas' => Beasiswa::with('kriterias')->orderBy('id')->get(),
        ]);
    }

    public function kategoriEdit($id)
    {
        return view('admin.kategori.edit', [
            'kriteria' => Kriteria::findOrFail($id),
        ]);
    }

    /**
     * Update atribut/keterangan kriteria. Bobot TIDAK diatur di sini
     * karena bobot berbeda untuk setiap beasiswa (/admin/beasiswa).
     */
    public function kategoriStore(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name'       => 'required|string|max:255',
            'atribut'    => 'required|in:Cost,Benefit',
            'satuan'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string|max:500',
        ]);

        try {
            $data = Kriteria::findOrFail($id);
            $data->update($validatedData);

            // Atribut bisa berubah (Cost/Benefit) -> normalisasi dihitung ulang
            app(SawService::class)->hitungSemua();

            Alert::success('Berhasil', 'Data kriteria berhasil di update!');
            return redirect('/admin/kategori');
        } catch (\Throwable $th) {
            return back()->withErrors(['name' => 'Gagal menyimpan: ' . $th->getMessage()]);
        }
    }
}
