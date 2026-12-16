@extends('layouts.app')
@section('title', 'Kriteria & Bobot — SPK TOPSIS')

@section('content')
<h3 class="fw-bold mb-1">Pengelolaan Data Kriteria & Bobot</h3>
<p class="text-muted mb-3">Kelola atribut Benefit/Cost dan bobot kepentingan (otomatis dinormalisasi menjadi total 1,0000).</p>

{{-- 4 Preset Skenario Bobot --}}
<div class="card border-0 shadow-sm p-3 mb-4">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <span class="fw-semibold me-2"><i class="bi bi-lightning-charge-fill text-warning"></i> Preset Skenario Bobot:</span>
        @foreach ([
            'seimbang'  => ['Seimbang (Default)', 'btn-outline-primary'],
            'budget'    => ['Budget Hemat', 'btn-outline-success'],
            'performa'  => ['Performa Maksimal', 'btn-outline-danger'],
            'mobilitas' => ['Mobilitas Ringan', 'btn-outline-dark'],
        ] as $key => [$label, $cls])
            <form action="{{ route('kriteria.preset', $key) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm {{ $cls }}">{{ $label }}</button>
            </form>
        @endforeach
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">{{ $editData ? 'Edit Kriteria (' . $editData->kode . ')' : 'Tambah Kriteria Baru' }}</h6>
            <form action="{{ $editData ? route('kriteria.update', $editData) : route('kriteria.store') }}" method="POST">
                @csrf
                @if ($editData) @method('PUT') @endif

                <div class="mb-2">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="kode" class="form-control" required maxlength="10"
                           value="{{ old('kode', $editData->kode ?? '') }}" placeholder="Misal: C6">
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama" class="form-control" required
                           value="{{ old('nama', $editData->nama ?? '') }}" placeholder="Misal: Kapasitas SSD">
                </div>
                <div class="mb-2">
                    <label class="form-label">Jenis Atribut</label>
                    <select name="tipe" class="form-select">
                        <option value="benefit" {{ old('tipe', $editData->tipe ?? '') === 'benefit' ? 'selected' : '' }}>
                            BENEFIT (Semakin besar semakin baik)
                        </option>
                        <option value="cost" {{ old('tipe', $editData->tipe ?? '') === 'cost' ? 'selected' : '' }}>
                            COST (Semakin kecil semakin baik)
                        </option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Bobot Mentah (w<sub>j</sub>)</label>
                    <input type="number" step="0.01" min="0.01" name="bobot" class="form-control" required
                           value="{{ old('bobot', $editData->bobot ?? '') }}" placeholder="Misal: 20">
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan / Skala</label>
                    <input type="text" name="satuan" class="form-control"
                           value="{{ old('satuan', $editData->satuan ?? '') }}" placeholder="GB / Jam / Kg / Juta Rp">
                </div>
                <button class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>{{ $editData ? 'Simpan Perubahan' : 'Tambah Kriteria' }}
                </button>
                @if ($editData)
                    <a href="{{ route('kriteria.index') }}" class="btn btn-light w-100 mt-2">Batal Edit</a>
                @endif
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Atribut</th>
                            <th class="text-end">Bobot (w)</th>
                            <th class="text-end">Normalisasi (W)</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach ($kriterias as $k)
                        @php $wNorm = $totalBobot > 0 ? $k->bobot / $totalBobot : 0; @endphp
                        <tr>
                            <td class="fw-bold">{{ $k->kode }}</td>
                            <td>
                                <div class="fw-semibold">{{ $k->nama }}</div>
                                <small class="text-muted">{{ $k->satuan }}</small>
                            </td>
                            <td>
                                <span class="badge bg-{{ $k->tipe === 'benefit' ? 'success' : 'danger' }}">
                                    {{ strtoupper($k->tipe) }}
                                </span>
                            </td>
                            <td class="text-end">{{ number_format($k->bobot, 2) }}</td>
                            <td class="text-end fw-bold text-primary">{{ number_format($wNorm, 4) }}</td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('kriteria.index', ['edit' => $k->id]) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('kriteria.destroy', $k) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kriteria {{ $k->kode }}? Nilai terkait juga akan terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="table-light fw-bold">
                        <tr>
                            <td colspan="3">Total Bobot</td>
                            <td class="text-end">{{ number_format($totalBobot, 2) }}</td>
                            <td class="text-end text-success">1.0000</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
