@extends('layouts.app')
@section('title', 'Dashboard — SPK TOPSIS Laptop')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Rekomendasi Laptop Terbaik</h3>
        <small class="text-muted">Ringkasan hasil evaluasi Sistem Pengambilan Keputusan metode TOPSIS</small>
    </div>
    <a href="{{ route('laporan.index') }}" class="btn btn-primary">
        <i class="bi bi-printer me-1"></i> Lihat Laporan A4
    </a>
</div>

@if ($hasil['error'])
    <div class="alert alert-warning">{{ $hasil['error'] }}</div>
@else
    @php
        $juara  = $hasil['ranking'][0];
        $labels = array_map(fn($r) => $r['kode'] . ' - ' . $r['nama'], $hasil['ranking']);
        $scores = array_map(fn($r) => round($r['nilai_v'], 4), $hasil['ranking']);
        $dPlus  = array_map(fn($r) => round($r['d_plus'], 4), $hasil['ranking']);
        $dMinus = array_map(fn($r) => round($r['d_minus'], 4), $hasil['ranking']);

        // Data Radar Chart (menggunakan nilai R ternormalisasi untuk Top 3)
        $kritLabels = $hasil['kriterias']->map(fn($k) => $k->kode . ' (' . $k->nama . ')')->values()->toArray();
        $top3 = array_slice($hasil['ranking'], 0, 3);
        $radarColors = [
            ['border' => '#2563eb', 'bg' => 'rgba(37, 99, 235, 0.20)'],
            ['border' => '#10b981', 'bg' => 'rgba(16, 185, 129, 0.20)'],
            ['border' => '#f59e0b', 'bg' => 'rgba(245, 158, 11, 0.20)'],
        ];
        $radarDatasets = [];
        foreach ($top3 as $i => $alt) {
            $vals = [];
            foreach ($hasil['kriterias'] as $k) {
                $vals[] = round($hasil['R'][$alt['id']][$k->id], 4);
            }
            $radarDatasets[] = [
                'label' => '#' . $alt['peringkat'] . ' ' . $alt['nama'],
                'data'  => $vals,
                'borderColor' => $radarColors[$i]['border'],
                'backgroundColor' => $radarColors[$i]['bg'],
                'borderWidth' => 2,
            ];
        }
    @endphp

    {{-- 4 Kartu KPI --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <small class="text-muted">Jumlah Kriteria</small>
                <h2 class="fw-bold mb-0 text-primary">{{ $hasil['kriterias']->count() }}</h2>
                <small class="text-muted">Benefit & Cost aktif</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 h-100">
                <small class="text-muted">Jumlah Alternatif</small>
                <h2 class="fw-bold mb-0 text-dark">{{ $hasil['alternatifs']->count() }}</h2>
                <small class="text-muted">Kandidat laptop dievaluasi</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 h-100 bg-primary text-white">
                <small class="opacity-75"><i class="bi bi-trophy-fill me-1"></i>Rekomendasi Terbaik #1</small>
                <h4 class="fw-bold mb-1">{{ $juara['nama'] }}</h4>
                <small class="opacity-75">{{ $juara['kode'] }} • {{ $juara['merek'] }}</small>
            </div>
        </div>
        <div class="col-md-2">
            <div class="card border-0 shadow-sm p-3 h-100 bg-success text-white">
                <small class="opacity-75">Skor Tertinggi (V1)</small>
                <h2 class="fw-bold mb-0">{{ number_format($juara['nilai_v'], 4) }}</h2>
                <small class="opacity-75">Skala 0 – 1</small>
            </div>
        </div>
    </div>

    {{-- Grafik Bar V & Grouped Bar D+/D- --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-3 h-100">
                <h6 class="fw-bold mb-3">Grafik Nilai Preferensi Akhir (V<sub>i</sub>)</h6>
                <canvas id="chartV" height="160"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm p-3 h-100">
                <h6 class="fw-bold mb-3">Perbandingan Jarak Solusi Ideal (D<sup>+</sup> vs D<sup>-</sup>)</h6>
                <canvas id="chartD" height="160"></canvas>
            </div>
        </div>
    </div>

    {{-- Radar Chart & Tabel Ringkas Peringkat --}}
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm p-3 h-100">
                <h6 class="fw-bold mb-3">Profil Kriteria Top 3 Laptop (Matriks R)</h6>
                <canvas id="chartRadar" height="220"></canvas>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm p-3 h-100">
                <h6 class="fw-bold mb-3">Peringkat Akhir Rekomendasi</h6>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Rank</th>
                                <th>Kode</th>
                                <th>Nama Laptop</th>
                                <th class="text-center">D<sup>+</sup></th>
                                <th class="text-center">D<sup>-</sup></th>
                                <th class="text-center">Nilai V<sub>i</sub></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($hasil['ranking'] as $r)
                            <tr class="{{ $r['peringkat'] === 1 ? 'table-success fw-bold' : '' }}">
                                <td>
                                    @if ($r['peringkat'] === 1)
                                        <span class="badge bg-success">#1 Terbaik</span>
                                    @else
                                        <span class="badge bg-secondary">#{{ $r['peringkat'] }}</span>
                                    @endif
                                </td>
                                <td>{{ $r['kode'] }}</td>
                                <td>
                                    <div>{{ $r['nama'] }}</div>
                                    <small class="text-muted fw-normal">{{ $r['merek'] }}</small>
                                </td>
                                <td class="text-center">{{ number_format($r['d_plus'], 4) }}</td>
                                <td class="text-center">{{ number_format($r['d_minus'], 4) }}</td>
                                <td class="text-center text-primary fw-bold">{{ number_format($r['nilai_v'], 4) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
@if (!$hasil['error'])
<script>
    const labels = @json($labels);

    new Chart(document.getElementById('chartV'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nilai Preferensi (V)',
                data: @json($scores),
                backgroundColor: ['#16a34a', '#2563eb', '#3b82f6', '#64748b', '#94a3b8'],
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            scales: { x: { min: 0, max: 1 } },
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('chartD'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                { label: 'Jarak Ideal Positif (D+)', data: @json($dPlus), backgroundColor: '#ef4444', borderRadius: 4 },
                { label: 'Jarak Ideal Negatif (D-)', data: @json($dMinus), backgroundColor: '#10b981', borderRadius: 4 }
            ]
        },
        options: { scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('chartRadar'), {
        type: 'radar',
        data: {
            labels: @json($kritLabels),
            datasets: @json($radarDatasets)
        },
        options: {
            scales: { r: { beginAtZero: true } }
        }
    });
</script>
@endif
@endpush
