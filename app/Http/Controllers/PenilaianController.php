<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index()
    {
        $kriterias   = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::orderBy('id')->get();

        $nilaiMap = [];
        foreach (Penilaian::all() as $p) {
            $nilaiMap[$p->alternatif_id][$p->kriteria_id] = $p->nilai;
        }

        return view('penilaian.index', compact('kriterias', 'alternatifs', 'nilaiMap'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nilai'     => 'required|array',
            'nilai.*.*' => 'required|numeric|gt:0',
        ], [
            'nilai.*.*.required' => 'Semua sel penilaian wajib diisi.',
            'nilai.*.*.numeric'  => 'Nilai penilaian harus berupa angka.',
            'nilai.*.*.gt'       => 'Semua nilai penilaian wajib lebih besar dari 0.',
        ]);

        foreach ($request->input('nilai', []) as $altId => $kritList) {
            foreach ($kritList as $kritId => $val) {
                Penilaian::updateOrCreate(
                    ['alternatif_id' => (int) $altId, 'kriteria_id' => (int) $kritId],
                    ['nilai' => (float) $val]
                );
            }
        }

        return redirect()->route('penilaian.index')
            ->with('success', 'Seluruh nilai Matriks Keputusan (X) berhasil disimpan.');
    }
}
