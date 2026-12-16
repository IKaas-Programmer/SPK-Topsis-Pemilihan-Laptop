<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;

class TopsisService
{
    public function hitung(): array
    {
        $kriterias   = Kriteria::orderBy('id')->get();
        $alternatifs = Alternatif::orderBy('id')->get();

        if ($kriterias->count() < 2 || $alternatifs->count() < 2) {
            return ['error' => 'Minimal dibutuhkan 2 kriteria dan 2 alternatif untuk menjalankan perhitungan TOPSIS.'];
        }

        // Ambil matriks keputusan X
        $X = [];
        foreach (Penilaian::all() as $p) {
            $X[$p->alternatif_id][$p->kriteria_id] = (float) $p->nilai;
        }

        // Validasi kelengkapan & nilai > 0
        foreach ($alternatifs as $a) {
            foreach ($kriterias as $k) {
                $val = $X[$a->id][$k->id] ?? 0;
                if ($val <= 0) {
                    return [
                        'error' => "Nilai penilaian untuk {$a->kode} ({$a->nama}) pada kriteria {$k->kode} belum lengkap atau <= 0. Silakan isi di menu Penilaian.",
                    ];
                }
            }
        }

        // Tahap 1: Normalisasi Bobot (W)
        $totalBobot = (float) $kriterias->sum('bobot');
        if ($totalBobot <= 0) {
            return ['error' => 'Total bobot kriteria harus lebih dari 0.'];
        }

        $W = [];
        foreach ($kriterias as $k) {
            $W[$k->id] = (float) $k->bobot / $totalBobot;
        }

        // Tahap 2: Pembagi Akar Kuadrat & Matriks Ternormalisasi (R)
        $pembagi = [];
        $R = [];
        foreach ($kriterias as $k) {
            $sumSq = 0.0;
            foreach ($alternatifs as $a) {
                $sumSq += pow($X[$a->id][$k->id], 2);
            }
            $pembagi[$k->id] = sqrt($sumSq);

            foreach ($alternatifs as $a) {
                $R[$a->id][$k->id] = $X[$a->id][$k->id] / $pembagi[$k->id];
            }
        }

        // Tahap 3: Matriks Normalisasi Terbobot (Y)
        $Y = [];
        foreach ($alternatifs as $a) {
            foreach ($kriterias as $k) {
                $Y[$a->id][$k->id] = $W[$k->id] * $R[$a->id][$k->id];
            }
        }

        // Tahap 4: Solusi Ideal Positif (A+) & Negatif (A-)
        $A_plus  = [];
        $A_minus = [];
        foreach ($kriterias as $k) {
            $kolom = [];
            foreach ($alternatifs as $a) {
                $kolom[] = $Y[$a->id][$k->id];
            }
            if ($k->tipe === 'benefit') {
                $A_plus[$k->id]  = max($kolom);
                $A_minus[$k->id] = min($kolom);
            } else {
                $A_plus[$k->id]  = min($kolom);
                $A_minus[$k->id] = max($kolom);
            }
        }

        // Tahap 5 & 6: Jarak Euclidean (D+, D-) & Nilai Preferensi (V)
        $D_plus  = [];
        $D_minus = [];
        $ranking = [];

        foreach ($alternatifs as $a) {
            $sumPlus  = 0.0;
            $sumMinus = 0.0;
            foreach ($kriterias as $k) {
                $sumPlus  += pow($A_plus[$k->id] - $Y[$a->id][$k->id], 2);
                $sumMinus += pow($Y[$a->id][$k->id] - $A_minus[$k->id], 2);
            }

            $D_plus[$a->id]  = sqrt($sumPlus);
            $D_minus[$a->id] = sqrt($sumMinus);
            $denom           = $D_minus[$a->id] + $D_plus[$a->id];
            $nilaiV          = $denom > 0 ? ($D_minus[$a->id] / $denom) : 0.0;

            $ranking[] = [
                'id'        => $a->id,
                'kode'      => $a->kode,
                'nama'      => $a->nama,
                'merek'     => $a->merek,
                'deskripsi' => $a->deskripsi,
                'd_plus'    => $D_plus[$a->id],
                'd_minus'   => $D_minus[$a->id],
                'nilai_v'   => $nilaiV,
            ];
        }

        usort($ranking, fn ($a, $b) => $b['nilai_v'] <=> $a['nilai_v']);
        foreach ($ranking as $idx => &$item) {
            $item['peringkat'] = $idx + 1;
        }

        return [
            'error'       => null,
            'kriterias'   => $kriterias,
            'alternatifs' => $alternatifs,
            'X'           => $X,
            'W'           => $W,
            'pembagi'     => $pembagi,
            'R'           => $R,
            'Y'           => $Y,
            'A_plus'      => $A_plus,
            'A_minus'     => $A_minus,
            'D_plus'      => $D_plus,
            'D_minus'     => $D_minus,
            'ranking'     => $ranking,
        ];
    }
}
