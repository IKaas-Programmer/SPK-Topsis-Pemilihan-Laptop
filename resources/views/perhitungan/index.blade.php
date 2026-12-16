@extends('layouts.app')
@section('title', 'Perhitungan TOPSIS — SPK Pemilihan Laptop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h3 class="fw-bold mb-0">Detail Proses Perhitungan Metode TOPSIS</h3>
        <small class="text-muted">Seluruh 6 tahap matematis ditampilkan dengan presisi 4 angka di belakang koma</small>
    </div>
    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-printer me-1"></i> Cetak Laporan
    </a>
</div>

@if ($hasil['error'])
    <div class="alert alert-warning">{{ $hasil['error'] }}</div>
@else
    {{-- Tahap 1: Matriks Keputusan Awal (X) & Bobot Normalisasi (W) --}}
    <div class="card border-0 shadow-sm p-3 mb-4">
        <h6 class="fw-bold">Tahap 1: Matriks Keputusan Awal (X) & Normalisasi Bobot (W<sub>j</sub>)</h6>
        <div class="formula-box mb-3">Rumus Normalisasi Bobot: <code>W_j = w_j / Σw_j</code></div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-start">Alternatif</th>
                        @foreach ($hasil['kriterias'] as $k)
                            <th>{{ $k->kode }} ({{ strtoupper($k->tipe) }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil['alternatifs'] as $a)
                    <tr>
                        <td class="text-start fw-semibold">{{ $a->kode }} — {{ $a->nama }}</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ (float) $hasil['X'][$a->id][$k->id] }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                    <tr class="table-primary fw-bold">
                        <td class="text-start">Bobot Ternormalisasi (W<sub>j</sub>)</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ number_format($hasil['W'][$k->id], 4) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 2: Pembagi & Matriks Ternormalisasi (R) --}}
    <div class="card border-0 shadow-sm p-3 mb-4">
        <h6 class="fw-bold">Tahap 2: Pembagi Akar Kuadrat & Matriks Ternormalisasi (R)</h6>
        <div class="formula-box mb-3">Rumus: <code>r_ij = x_ij / √(Σ x_ij²)</code></div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-start">Alternatif</th>
                        @foreach ($hasil['kriterias'] as $k) <th>{{ $k->kode }}</th> @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-secondary fw-semibold">
                        <td class="text-start">Pembagi √(Σx²)</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ number_format($hasil['pembagi'][$k->id], 4) }}</td>
                        @endforeach
                    </tr>
                    @foreach ($hasil['alternatifs'] as $a)
                    <tr>
                        <td class="text-start fw-semibold">{{ $a->kode }} — {{ $a->nama }}</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ number_format($hasil['R'][$a->id][$k->id], 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 3 & 4: Matriks Terbobot (Y) & Solusi Ideal (A+, A-) --}}
    <div class="card border-0 shadow-sm p-3 mb-4">
        <h6 class="fw-bold">Tahap 3 & 4: Matriks Normalisasi Terbobot (Y) & Solusi Ideal (A<sup>+</sup>, A<sup>-</sup>)</h6>
        <div class="formula-box mb-3">
            Rumus: <code>y_ij = W_j × r_ij</code> | Benefit: <code>A+ = max(y), A- = min(y)</code> | Cost: <code>A+ = min(y), A- = max(y)</code>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-center mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-start">Alternatif / Solusi</th>
                        @foreach ($hasil['kriterias'] as $k)
                            <th>{{ $k->kode }} ({{ strtoupper($k->tipe) }})</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil['alternatifs'] as $a)
                    <tr>
                        <td class="text-start fw-semibold">{{ $a->kode }} — {{ $a->nama }}</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ number_format($hasil['Y'][$a->id][$k->id], 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                    <tr class="table-success fw-bold">
                        <td class="text-start">Solusi Ideal Positif (A<sup>+</sup>)</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ number_format($hasil['A_plus'][$k->id], 4) }}</td>
                        @endforeach
                    </tr>
                    <tr class="table-danger fw-bold">
                        <td class="text-start">Solusi Ideal Negatif (A<sup>-</sup>)</td>
                        @foreach ($hasil['kriterias'] as $k)
                            <td>{{ number_format($hasil['A_minus'][$k->id], 4) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tahap 5 & 6: Jarak Euclidean & Peringkat Akhir --}}
    <div class="card border-0 shadow-sm p-3">
        <h6 class="fw-bold">Tahap 5 & 6: Jarak Euclidean (D<sup>+</sup>, D<sup>-</sup>), Nilai Preferensi (V<sub>i</sub>), & Perangkingan</h6>
        <div class="formula-box mb-3">
            Rumus: <code>D_i+ = √Σ(y_j+ - y_ij)²</code> | <code>D_i- = √Σ(y_ij - y_j-)²</code> | <code>V_i = D_i- / (D_i- + D_i+)</code>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm text-center align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Peringkat</th>
                        <th>Kode</th>
                        <th class="text-start">Nama Alternatif</th>
                        <th>Jarak Positif (D<sup>+</sup>)</th>
                        <th>Jarak Negatif (D<sup>-</sup>)</th>
                        <th>Nilai Preferensi (V<sub>i</sub>)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($hasil['ranking'] as $r)
                    <tr class="{{ $r['peringkat'] === 1 ? 'table-success fw-bold' : '' }}">
                        <td>#{{ $r['peringkat'] }}</td>
                        <td>{{ $r['kode'] }}</td>
                        <td class="text-start">{{ $r['nama'] }}</td>
                        <td>{{ number_format($r['d_plus'], 4) }}</td>
                        <td>{{ number_format($r['d_minus'], 4) }}</td>
                        <td class="text-primary fw-bold">{{ number_format($r['nilai_v'], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
@endsection
