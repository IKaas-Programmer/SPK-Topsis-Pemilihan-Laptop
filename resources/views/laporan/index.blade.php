@extends('layouts.app')
@section('title', 'Laporan Resmi A4 — SPK TOPSIS')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <div>
        <h3 class="fw-bold mb-0">Laporan Hasil SPK Pemilihan Laptop</h3>
        <small class="text-muted">Pratinjau dokumen cetak kertas A4 & ekspor data Excel (CSV)</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.export-csv') }}" class="btn btn-success">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel (CSV)
        </a>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
        </button>
    </div>
</div>

{{-- Form Identitas Penyusun --}}
<form method="GET" action="{{ route('laporan.index') }}" class="card border-0 shadow-sm p-3 mb-4 no-print">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Nama Penyusun</label>
            <input type="text" name="penyusun" class="form-control form-control-sm" value="{{ $penyusun }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">NIM</label>
            <input type="text" name="nim" class="form-control form-control-sm" value="{{ $nim }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold mb-1">Program Studi / Instansi</label>
            <input type="text" name="instansi" class="form-control form-control-sm" value="{{ $instansi }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-sm btn-outline-primary w-100">Terapkan Identitas</button>
        </div>
    </div>
</form>

@if ($hasil['error'])
    <div class="alert alert-warning">{{ $hasil['error'] }}</div>
@else
    @php $juara = $hasil['ranking'][0]; @endphp
    <div class="card border-0 shadow-sm p-4 bg-white print-sheet">
        <div class="text-center border-bottom border-2 border-dark pb-3 mb-4">
            <h5 class="fw-bold mb-1">LAPORAN SISTEM PENGAMBILAN KEPUTUSAN</h5>
            <div class="fw-semibold">PEMILIHAN LAPTOP TERBAIK MENGGUNAKAN METODE TOPSIS</div>
            <div class="small text-muted">{{ $instansi }}</div>
        </div>

        <table class="table table-borderless table-sm w-auto mb-3">
            <tr><td class="fw-semibold pe-3">Penyusun</td><td>: {{ $penyusun }} (NIM: {{ $nim }})</td></tr>
            <tr><td class="fw-semibold pe-3">Tanggal Cetak</td><td>: {{ now()->translatedFormat('d F Y') }}</td></tr>
            <tr>
                <td class="fw-semibold pe-3">Rekomendasi #1</td>
                <td>: <strong>{{ $juara['nama'] }}</strong> (Skor Preferensi V = {{ number_format($juara['nilai_v'], 4) }})</td>
            </tr>
        </table>

        <h6 class="fw-bold mt-2">1. Kriteria Penilaian & Bobot Ternormalisasi</h6>
        <table class="table table-bordered table-sm mb-4">
            <thead class="table-light text-center">
                <tr><th>Kode</th><th class="text-start">Kriteria</th><th>Atribut</th><th>Satuan</th><th>Bobot (w)</th><th>Normalisasi (W)</th></tr>
            </thead>
            <tbody>
                @foreach ($hasil['kriterias'] as $k)
                <tr class="text-center">
                    <td>{{ $k->kode }}</td>
                    <td class="text-start">{{ $k->nama }}</td>
                    <td>{{ strtoupper($k->tipe) }}</td>
                    <td>{{ $k->satuan }}</td>
                    <td>{{ number_format($k->bobot, 2) }}</td>
                    <td>{{ number_format($hasil['W'][$k->id], 4) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <h6 class="fw-bold">2. Hasil Akhir Perangkingan Metode TOPSIS</h6>
        <table class="table table-bordered table-sm mb-4">
            <thead class="table-light text-center">
                <tr><th>Peringkat</th><th>Kode</th><th class="text-start">Alternatif Laptop</th><th>Merek</th><th>D<sup>+</sup></th><th>D<sup>-</sup></th><th>Nilai V<sub>i</sub></th></tr>
            </thead>
            <tbody>
                @foreach ($hasil['ranking'] as $r)
                <tr class="text-center {{ $r['peringkat'] === 1 ? 'table-success fw-bold' : '' }}">
                    <td>#{{ $r['peringkat'] }}</td>
                    <td>{{ $r['kode'] }}</td>
                    <td class="text-start">{{ $r['nama'] }}</td>
                    <td>{{ $r['merek'] }}</td>
                    <td>{{ number_format($r['d_plus'], 4) }}</td>
                    <td>{{ number_format($r['d_minus'], 4) }}</td>
                    <td>{{ number_format($r['nilai_v'], 4) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <p class="small mb-4">
            <strong>Kesimpulan:</strong> Berdasarkan evaluasi terhadap {{ $hasil['alternatifs']->count() }} alternatif laptop
            menggunakan {{ $hasil['kriterias']->count() }} kriteria dengan metode TOPSIS, perangkat yang paling direkomendasikan
            adalah <strong>{{ $juara['nama'] }} ({{ $juara['kode'] }})</strong> dengan nilai preferensi tertinggi
            sebesar <strong>{{ number_format($juara['nilai_v'], 4) }}</strong>.
        </p>

        <div class="row mt-5">
            <div class="col-7"></div>
            <div class="col-5 text-center">
                <div>Jembrana, {{ now()->translatedFormat('d F Y') }}</div>
                <div>Penyusun,</div>
                <div style="height: 65px;"></div>
                <div class="fw-bold text-decoration-underline">{{ $penyusun }}</div>
                <div>NIM. {{ $nim }}</div>
            </div>
        </div>
    </div>
@endif
@endsection
