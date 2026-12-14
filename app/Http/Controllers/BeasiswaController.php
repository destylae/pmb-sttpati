<?php

namespace App\Http\Controllers;

use App\Models\Beasiswa;
use App\Models\BeasiswaKriteria;
use App\Services\SawService;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class BeasiswaController extends Controller
{
    /**
     * Halaman kelola bobot kriteria & syarat tiap beasiswa.
     */
    public function index()
    {
        return view('admin.beasiswa', [
            'beasiswas' => Beasiswa::with('kriterias')->orderBy('id')->get(),
            'kriteria'  => SawService::KRITERIA,
        ]);
    }

    /**
     * Simpan bobot C1-C4 untuk satu beasiswa.
     */
    public function update(Request $request, $id)
    {
        $kodeKriteria = array_keys(SawService::KRITERIA);

        $rules = [];
        foreach ($kodeKriteria as $kode) {
            $rules['bobot_' . $kode] = 'required|numeric|min:0|max:1';
        }

        $validated = $request->validate($rules, [
            'bobot_*.required' => 'Semua bobot kriteria wajib diisi.',
            'bobot_*.max'      => 'Bobot maksimal 1 (contoh 0.40).',
        ]);

        $beasiswa = Beasiswa::findOrFail($id);
        $total    = 0;

        foreach ($kodeKriteria as $kode) {
            $bobot = (float) $validated['bobot_' . $kode];
            $total += $bobot;

            BeasiswaKriteria::updateOrCreate(
                ['beasiswa_id' => $beasiswa->id, 'kode_kriteria' => $kode],
                ['bobot' => $bobot]
            );
        }

        // Bobot berubah -> hitung ulang seluruh rekomendasi
        app(SawService::class)->hitungSemua();

        if (abs($total - 1.0) > 0.0001) {
            Alert::warning(
                'Bobot Tersimpan',
                'Total bobot ' . number_format($total, 2) . ' (sebaiknya 1.00 agar skor pada skala 0-1).'
            );
        } else {
            Alert::success('Berhasil', 'Bobot ' . $beasiswa->nama . ' diperbarui & skor dihitung ulang.');
        }

        return redirect('/admin/beasiswa');
    }

    /**
     * Simpan nama, deskripsi, status aktif, dan syarat mutlak.
     */
    public function syarat(Request $request, $id)
    {
        $validated = $request->validate([
            'nama'             => 'required|string|max:255',
            'deskripsi'        => 'nullable|string|max:1000',
            'syarat_prodi'     => 'nullable|string|max:255',
            'syarat_desil_max' => 'nullable|integer|min:1|max:10',
            'aktif'            => 'nullable|boolean',
        ], [
            'syarat_desil_max.min' => 'Desil DTKS minimal 1.',
            'syarat_desil_max.max' => 'Desil DTKS maksimal 10.',
        ]);

        $beasiswa = Beasiswa::findOrFail($id);

        $beasiswa->update([
            'nama'             => $validated['nama'],
            'deskripsi'        => $validated['deskripsi'] ?? null,
            'syarat_prodi'     => $validated['syarat_prodi'] ?: null,
            'syarat_desil_max' => $validated['syarat_desil_max'] ?? null,
            'aktif'            => $request->boolean('aktif'),
        ]);

        app(SawService::class)->hitungSemua();

        Alert::success('Berhasil', 'Data ' . $beasiswa->nama . ' berhasil diperbarui.');
        return redirect('/admin/beasiswa');
    }
}
