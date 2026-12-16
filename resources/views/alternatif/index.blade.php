@extends('layouts.app')
@section('title', 'Data Alternatif — SPK TOPSIS')

@section('content')
<h3 class="fw-bold mb-1">Pengelolaan Data Alternatif Laptop</h3>
<p class="text-muted mb-3">Tambahkan, ubah, cari, atau hapus kandidat laptop yang akan dibandingkan.</p>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">{{ $editData ? 'Edit Alternatif (' . $editData->kode . ')' : 'Tambah Alternatif Baru' }}</h6>
            <form action="{{ $editData ? route('alternatif.update', $editData) : route('alternatif.store') }}" method="POST">
                @csrf
                @if ($editData) @method('PUT') @endif

                <div class="mb-2">
                    <label class="form-label">Kode Alternatif</label>
                    <input type="text" name="kode" class="form-control" required maxlength="10"
                           value="{{ old('kode', $editData->kode ?? '') }}" placeholder="Misal: A6">
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama / Model Laptop</label>
                    <input type="text" name="nama" class="form-control" required
                           value="{{ old('nama', $editData->nama ?? '') }}" placeholder="Misal: Lenovo ThinkPad X1">
                </div>
                <div class="mb-2">
                    <label class="form-label">Merek</label>
                    <input type="text" name="merek" class="form-control"
                           value="{{ old('merek', $editData->merek ?? '') }}" placeholder="ASUS / Lenovo / Apple / HP">
                </div>
                <div class="mb-3">
                    <label class="form-label">Ringkasan Spesifikasi</label>
                    <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $editData->deskripsi ?? '') }}</textarea>
                </div>
                <button class="btn btn-primary w-100">
                    <i class="bi bi-save me-1"></i>{{ $editData ? 'Simpan Perubahan' : 'Tambah Alternatif' }}
                </button>
                @if ($editData)
                    <a href="{{ route('alternatif.index') }}" class="btn btn-light w-100 mt-2">Batal Edit</a>
                @endif
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3">
            <form method="GET" action="{{ route('alternatif.index') }}" class="d-flex gap-2 mb-3">
                <input type="text" name="cari" class="form-control" value="{{ $cari }}"
                       placeholder="Cari berdasarkan kode, nama laptop, atau merek...">
                <button class="btn btn-outline-primary text-nowrap"><i class="bi bi-search"></i> Cari</button>
                @if ($cari !== '')
                    <a href="{{ route('alternatif.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Nama Laptop & Spesifikasi</th>
                            <th>Merek</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($alternatifs as $a)
                        <tr>
                            <td class="fw-bold">{{ $a->kode }}</td>
                            <td>
                                <div class="fw-semibold">{{ $a->nama }}</div>
                                <small class="text-muted">{{ $a->deskripsi }}</small>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $a->merek }}</span></td>
                            <td class="text-center text-nowrap">
                                <a href="{{ route('alternatif.index', ['edit' => $a->id]) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('alternatif.destroy', $a) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus alternatif {{ $a->kode }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Data alternatif tidak ditemukan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
