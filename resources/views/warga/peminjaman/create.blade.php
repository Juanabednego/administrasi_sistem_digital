@extends('layouts.app')
@section('title', 'Pinjam Alat')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('warga.peminjaman.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Pinjam Alat Desa</h5>
</div>

<div class="row">
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Form Peminjaman</h6></div>
            <div class="card-body">
                <form action="{{ route('warga.peminjaman.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih Aset <span class="text-danger">*</span></label>
                        <select name="aset_id" id="asetSelect" class="form-select @error('aset_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Aset --</option>
                            @foreach($aset as $a)
                                <option value="{{ $a->id }}" data-jumlah="{{ $a->jumlah }}" data-satuan="{{ $a->satuan }}"
                                    {{ old('aset_id') == $a->id ? 'selected' : '' }}>
                                    {{ $a->nama }} ({{ $a->jumlah }} {{ $a->satuan }} tersedia)
                                </option>
                            @endforeach
                        </select>
                        @error('aset_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jumlah <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_pinjam" id="jumlahPinjam"
                            class="form-control @error('jumlah_pinjam') is-invalid @enderror"
                            value="{{ old('jumlah_pinjam', 1) }}" min="1" required>
                        @error('jumlah_pinjam')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid @enderror"
                                value="{{ old('tanggal_mulai') }}" min="{{ date('Y-m-d') }}" required>
                            @error('tanggal_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid @enderror"
                                value="{{ old('tanggal_selesai') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
                            @error('tanggal_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keperluan <span class="text-danger">*</span></label>
                        <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror"
                            rows="2" placeholder="Contoh: Acara pernikahan, hajatan, dll" required>{{ old('keperluan') }}</textarea>
                        @error('keperluan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-send me-2"></i>Ajukan Peminjaman
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Katalog Aset Tersedia</h6></div>
            <div class="row g-0 p-3">
                @foreach($aset as $a)
                <div class="col-md-6 p-2">
                    <div class="border rounded p-3 h-100 aset-card" data-id="{{ $a->id }}" style="cursor:pointer">
                        <div class="d-flex gap-2 align-items-start">
                            @if($a->foto)
                                <img src="{{ Storage::url($a->foto) }}" class="rounded" style="width:60px;height:60px;object-fit:cover">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:60px;height:60px">
                                    <i class="bi bi-box-seam text-muted fs-4"></i>
                                </div>
                            @endif
                            <div>
                                <div class="fw-semibold small">{{ $a->nama }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ $a->jumlah }} {{ $a->satuan }}</div>
                                <div class="text-muted" style="font-size:.75rem">{{ Str::limit($a->deskripsi, 50) }}</div>
                                <span class="badge bg-success mt-1" style="font-size:.65rem">Tersedia</span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.aset-card').forEach(card => {
    card.addEventListener('click', function () {
        const id = this.dataset.id;
        document.getElementById('asetSelect').value = id;
        document.querySelectorAll('.aset-card').forEach(c => c.classList.remove('border-success', 'bg-success', 'bg-opacity-10'));
        this.classList.add('border-success', 'bg-success', 'bg-opacity-10');

        const opt = document.querySelector(`#asetSelect option[value="${id}"]`);
        if (opt) {
            document.getElementById('jumlahPinjam').max = opt.dataset.jumlah;
        }
    });
});
</script>
@endpush
