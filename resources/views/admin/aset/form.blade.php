@extends('layouts.app')
@section('title', isset($aset) ? 'Edit Aset' : 'Tambah Aset')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.aset.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">{{ isset($aset) ? 'Edit Aset' : 'Tambah Aset' }}</h5>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($aset) ? route('admin.aset.update', $aset) : route('admin.aset.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($aset)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Nama Aset <span class="text-danger">*</span></label>
                            <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                value="{{ old('nama', $aset->nama ?? '') }}" required>
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Deskripsi</label>
                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $aset->deskripsi ?? '') }}</textarea>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jumlah <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah" class="form-control @error('jumlah') is-invalid @enderror"
                                value="{{ old('jumlah', $aset->jumlah ?? 1) }}" min="1" required>
                            @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <input type="text" name="satuan" class="form-control @error('satuan') is-invalid @enderror"
                                value="{{ old('satuan', $aset->satuan ?? 'unit') }}" required>
                            @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kondisi <span class="text-danger">*</span></label>
                            <select name="kondisi" class="form-select @error('kondisi') is-invalid @enderror" required>
                                @foreach(['baik' => 'Baik', 'rusak_ringan' => 'Rusak Ringan', 'rusak_berat' => 'Rusak Berat'] as $k => $v)
                                    <option value="{{ $k }}" {{ old('kondisi', $aset->kondisi ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                            @error('kondisi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="tersedia" {{ old('status', $aset->status ?? '') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                <option value="rusak" {{ old('status', $aset->status ?? '') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto</label>
                            <input type="file" name="foto" class="form-control @error('foto') is-invalid @enderror" accept="image/*">
                            @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if(isset($aset) && $aset->foto)
                                <img src="{{ Storage::url($aset->foto) }}" class="mt-2 rounded" style="height:60px">
                            @endif
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-2"></i>{{ isset($aset) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('admin.aset.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
