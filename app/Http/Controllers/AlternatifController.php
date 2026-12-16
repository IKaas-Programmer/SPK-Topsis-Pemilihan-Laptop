<?php

namespace App\Http\Controllers;

use App\Models\Alternatif;
use Illuminate\Http\Request;

class AlternatifController extends Controller
{
    public function index(Request $request)
    {
        $cari  = trim((string) $request->query('cari', ''));
        $query = Alternatif::orderBy('id');

        if ($cari !== '') {
            $query->where(function ($q) use ($cari) {
                $q->where('kode', 'like', "%{$cari}%")
                  ->orWhere('nama', 'like', "%{$cari}%")
                  ->orWhere('merek', 'like', "%{$cari}%");
            });
        }

        $alternatifs = $query->get();
        $editData    = $request->filled('edit') ? Alternatif::find($request->edit) : null;

        return view('alternatif.index', compact('alternatifs', 'cari', 'editData'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'      => 'required|string|max:10|unique:alternatifs,kode',
            'nama'      => 'required|string|max:120',
            'merek'     => 'nullable|string|max:60',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        Alternatif::create($validated);

        return redirect()->route('alternatif.index')
            ->with('success', 'Alternatif laptop berhasil ditambahkan. Lengkapi nilainya di menu Penilaian.');
    }

    public function update(Request $request, Alternatif $alternatif)
    {
        $validated = $request->validate([
            'kode'      => 'required|string|max:10|unique:alternatifs,kode,' . $alternatif->id,
            'nama'      => 'required|string|max:120',
            'merek'     => 'nullable|string|max:60',
            'deskripsi' => 'nullable|string',
        ]);

        $validated['kode'] = strtoupper(trim($validated['kode']));
        $alternatif->update($validated);

        return redirect()->route('alternatif.index')
            ->with('success', 'Data alternatif laptop berhasil diperbarui.');
    }

    public function destroy(Alternatif $alternatif)
    {
        if (Alternatif::count() <= 2) {
            return redirect()->route('alternatif.index')
                ->with('error', 'Minimal harus tersisa 2 alternatif laptop untuk perhitungan TOPSIS.');
        }

        $alternatif->delete();

        return redirect()->route('alternatif.index')
            ->with('success', 'Alternatif laptop beserta nilai terkait berhasil dihapus.');
    }
}
