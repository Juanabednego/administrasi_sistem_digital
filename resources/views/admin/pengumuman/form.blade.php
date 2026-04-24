@extends('layouts.app')
@section('title', isset($pengumuman) ? 'Edit Pengumuman' : 'Tambah Pengumuman')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">{{ isset($pengumuman) ? 'Edit Pengumuman' : 'Tambah Pengumuman' }}</h5>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form action="{{ isset($pengumuman) ? route('admin.pengumuman.update', $pengumuman) : route('admin.pengumuman.store') }}"
                      method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($pengumuman)) @method('PUT') @endif

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Judul <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror"
                                value="{{ old('judul', $pengumuman->judul ?? '') }}" required>
                            @error('judul')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select name="kategori" class="form-select @error('kategori') is-invalid @enderror" required>
                                @foreach(['pengumuman' => 'Pengumuman', 'berita' => 'Berita', 'kegiatan' => 'Kegiatan'] as $k => $v)
                                    <option value="{{ $k }}" {{ old('kategori', $pengumuman->kategori ?? '') == $k ? 'selected' : '' }}>{{ $v }}</option>
                                @endforeach
                            </select>
                            @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Gambar</label>
                            <input type="file" name="gambar" class="form-control" accept="image/*">
                            @if(isset($pengumuman) && $pengumuman->gambar)
                                <img src="{{ Storage::url($pengumuman->gambar) }}" class="mt-2 rounded" style="height:60px">
                            @endif
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Isi <span class="text-danger">*</span></label>
                            <textarea name="isi" id="isi" class="form-control @error('isi') is-invalid @enderror"
                                rows="10" required>{{ old('isi', $pengumuman->isi ?? '') }}</textarea>
                            @error('isi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="published"
                                    {{ old('is_published', $pengumuman->is_published ?? false) ? 'checked' : '' }}>
                                <label class="form-check-label small" for="published">Publikasikan sekarang</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-2"></i>{{ isset($pengumuman) ? 'Perbarui' : 'Simpan' }}
                            </button>
                            <a href="{{ route('admin.pengumuman.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
