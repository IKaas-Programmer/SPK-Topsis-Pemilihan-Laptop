<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use Illuminate\Http\Request;

class KriteriaController extends Controller
{
    public function index(Request $request)
    {
        $kriterias  = Kriteria::orderBy('id')->get();
        $totalBobot = (float) $kriterias->sum('bobot');
        $editData   = $request->filled('edit') ? Kriteria::find($request->edit) : null;

        return view('kriteria.index', compact('kriterias', 'totalBobot', 'editData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'   => 'required|string|max:10|unique:kriterias,kode',
            'nama'   => 'required|string|max:100',
            'tipe'   => 'required|in:benefit,cost',
            'bobot'  => 'required|numeric|gt:0',
            'satuan' => 'nullable|string|max:50',
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        Kriteria::create($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria baru berhasil ditambahkan. Lengkapi nilainya di menu Penilaian.');
    }

    public function update(Request $request, Kriteria $kriteria)
    {
        $validated = $request->validate([
            'kode'   => 'required|string|max:10|unique:kriterias,kode,' . $kriteria->id,
            'nama'   => 'required|string|max:100',
            'tipe'   => 'required|in:benefit,cost',
            'bobot'  => 'required|numeric|gt:0',
            'satuan' => 'nullable|string|max:50',
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        $kriteria->update($validated);

        return redirect()->route('kriteria.index')
            ->with('success', 'Data kriteria berhasil diperbarui.');
    }

    public function destroy(Kriteria $kriteria)
    {
        if (Kriteria::count() <= 2) {
            return redirect()->route('kriteria.index')
                ->with('error', 'Minimal harus tersisa 2 kriteria aktif untuk perhitungan TOPSIS.');
        }

        $kriteria->delete();

        return redirect()->route('kriteria.index')
            ->with('success', 'Kriteria beserta nilai terkait berhasil dihapus.');
    }

    public function preset(string $type)
    {
        $presets = [
            'seimbang'  => ['C1' => 25, 'C2' => 25, 'C3' => 20, 'C4' => 15, 'C5' => 15],
            'budget'    => ['C1' => 40, 'C2' => 20, 'C3' => 20, 'C4' => 10, 'C5' => 10],
            'performa'  => ['C1' => 15, 'C2' => 40, 'C3' => 30, 'C4' => 10, 'C5' => 5],
            'mobilitas' => ['C1' => 15, 'C2' => 15, 'C3' => 15, 'C4' => 30, 'C5' => 25],
        ];

        if (!isset($presets[$type])) {
            return redirect()->route('kriteria.index')->with('error', 'Preset tidak ditemukan.');
        }

        foreach ($presets[$type] as $kode => $bobot) {
            Kriteria::where('kode', $kode)->update(['bobot' => $bobot]);
        }

        return redirect()->route('kriteria.index')
            ->with('success', 'Preset bobot "' . ucfirst($type) . '" berhasil diterapkan.');
    }
}
