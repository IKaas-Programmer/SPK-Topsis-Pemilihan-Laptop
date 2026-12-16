<?php

namespace App\Http\Controllers;

use App\Services\TopsisService;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request, TopsisService $topsis)
    {
        $hasil    = $topsis->hitung();
        $penyusun = trim((string) $request->query('penyusun', 'I Ketut Agus Arta Suteja'));
        $nim      = trim((string) $request->query('nim', '2355201007'));
        $instansi = trim((string) $request->query('instansi', 'Program Studi Informatika — Universitas Triatma Mulya'));

        return view('laporan.index', compact('hasil', 'penyusun', 'nim', 'instansi'));
    }

    public function exportCsv(TopsisService $topsis)
    {
        $hasil = $topsis->hitung();
        if ($hasil['error']) {
            return redirect()->route('laporan.index')->with('error', $hasil['error']);
        }

        $filename = 'laporan_spk_topsis_laptop_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($hasil) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar terbaca rapi di Microsoft Excel
            fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($out, ['Peringkat', 'Kode', 'Nama Laptop', 'Merek', 'Jarak Positif (D+)', 'Jarak Negatif (D-)', 'Nilai Preferensi (V)']);

            foreach ($hasil['ranking'] as $r) {
                fputcsv($out, [
                    $r['peringkat'],
                    $r['kode'],
                    $r['nama'],
                    $r['merek'],
                    number_format($r['d_plus'], 4, '.', ''),
                    number_format($r['d_minus'], 4, '.', ''),
                    number_format($r['nilai_v'], 4, '.', ''),
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
