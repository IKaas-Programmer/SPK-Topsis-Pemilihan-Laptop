@extends('layouts.app')
@section('title', 'Penilaian Matriks X — SPK TOPSIS')

@section('content')
<h3 class="fw-bold mb-1">Pengelolaan Penilaian — Matriks Keputusan (X)</h3>
<p class="text-muted mb-3">Masukkan nilai kuantitatif setiap alternatif pada seluruh kriteria aktif (wajib angka positif &gt; 0).</p>

<form action="{{ route('penilaian.store') }}" method="POST" class="card border-0 shadow-sm p-3">
    @csrf
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th class="text-start">Alternatif Laptop</th>
                    @foreach ($kriterias as $k)
                        <th>
                            <div>{{ $k->kode }} — {{ $k->nama }}</div>
                            <span class="badge bg-{{ $k->tipe === 'benefit' ? 'success' : 'danger' }} fw-normal">
                                {{ strtoupper($k->tipe) }} ({{ $k->satuan }})
                            </span>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
            @foreach ($alternatifs as $a)
                <tr>
                    <td class="fw-semibold text-nowrap">{{ $a->kode }} — {{ $a->nama }}</td>
                    @foreach ($kriterias as $k)
                        @php $val = old("nilai.{$a->id}.{$k->id}", $nilaiMap[$a->id][$k->id] ?? ''); @endphp
                        <td>
                            <input type="number" step="0.01" min="0.01" required
                                   class="form-control form-control-sm text-center"
                                   name="nilai[{{ $a->id }}][{{ $k->id }}]"
                                   value="{{ $val !== '' ? (float)$val : '' }}">
                        </td>
                    @endforeach
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-between align-items-center mt-2">
        <small class="text-muted"><i class="bi bi-info-circle"></i> Perubahan nilai akan langsung memperbarui perhitungan TOPSIS & Dashboard.</small>
        <button type="submit" class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Semua Penilaian
        </button>
    </div>
</form>
@endsection
