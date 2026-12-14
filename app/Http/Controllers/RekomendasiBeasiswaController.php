<?php

namespace App\Http\Controllers;

use App\Services\BeasiswaRecommenderService;
use App\Services\SawService;
use Illuminate\Http\Request;

class RekomendasiBeasiswaController extends Controller
{
    /**
     * Hitung rekomendasi beasiswa dari C1-C4 (dipakai panel AJAX di formulir).
     */
    public function hitung(
        Request $request,
        BeasiswaRecommenderService $recommender,
        SawService $saw
    ) {
        $validated = $request->validate([
            'c1_rapor'       => 'required|numeric|between:0,100',
            'c2_penghasilan' => 'required|numeric|min:1',
            'c3_tanggungan'  => 'required|integer|min:0|max:20',
            'c4_prestasi'    => 'required|integer|between:1,5',
            'program_studi'  => 'nullable|string|max:255',
            'desil_dtks'     => 'nullable|integer|between:1,10',
        ], [
            'c1_rapor.required'       => 'Rata-rata nilai rapor wajib diisi.',
            'c1_rapor.between'        => 'Rata-rata nilai rapor harus antara 0 sampai 100.',
            'c2_penghasilan.required' => 'Penghasilan orang tua wajib diisi.',
            'c3_tanggungan.required'  => 'Jumlah tanggungan wajib diisi.',
            'c4_prestasi.required'    => 'Prestasi wajib dipilih.',
            'c4_prestasi.between'     => 'Prestasi harus skala 1 sampai 5.',
            'desil_dtks.between'      => 'Desil DTKS harus antara 1 sampai 10.',
        ]);

        $nilai = [
            'C1' => $validated['c1_rapor'],
            'C2' => $validated['c2_penghasilan'],
            'C3' => $validated['c3_tanggungan'],
            'C4' => $validated['c4_prestasi'],
        ];

        $konteks = [
            'program_studi' => $validated['program_studi'] ?? null,
            'desil_dtks'    => $validated['desil_dtks'] ?? null,
        ];

        $pembagi = $saw->pembagi();
        $hasil   = $recommender->rekomendasi($nilai, $konteks, $pembagi);

        if (empty($hasil)) {
            return response()->json([
                'success' => false,
                'message' => 'Data beasiswa belum tersedia. Hubungi panitia PMB.',
            ], 422);
        }

        $terbaik = $recommender->terbaik($hasil);

        return response()->json([
            'success'     => true,
            'pembagi'     => $pembagi,
            'rekomendasi' => array_map(fn ($h) => [
                'peringkat'  => $h['peringkat'],
                'kode'       => $h['kode'],
                'nama'       => $h['nama'],
                'skor'       => $h['skor'],
                'persentase' => $h['persentase'],
                'deskripsi'  => $h['deskripsi'],
                'memenuhi'   => $h['memenuhi'],
                'alasan'     => $h['alasan'],
                'syarat'     => $h['syarat'],
                'rincian'    => array_map(fn ($r) => [
                    'label'      => $r['label'],
                    'atribut'    => $r['atribut'],
                    'r'          => $r['r'],
                    'bobot'      => $r['bobot'],
                    'kontribusi' => $r['kontribusi'],
                ], $h['rincian']),
            ], $hasil),
            'teratas' => $terbaik ? [
                'kode' => $terbaik['kode'],
                'nama' => $terbaik['nama'],
                'skor' => $terbaik['skor'],
            ] : null,
        ]);
    }
}
