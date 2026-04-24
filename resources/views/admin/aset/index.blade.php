@extends('layouts.app')
@section('title', 'Inventaris Aset')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Inventaris Aset</h5>
    <a href="{{ route('admin.aset.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Aset
    </a>
</div>

<div class="row g-3">
    @forelse($aset as $a)
    <div class="col-md-4 col-lg-3">
        <div class="card h-100">
            @if($a->foto)
                <img src="{{ Storage::url($a->foto) }}" class="card-img-top" style="height:160px;object-fit:cover" alt="{{ $a->nama }}">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px">
                    <i class="bi bi-box-seam text-muted fs-1"></i>
                </div>
            @endif
            <div class="card-body">
                <h6 class="fw-semibold mb-1">{{ $a->nama }}</h6>
                <p class="text-muted small mb-2">{{ Str::limit($a->deskripsi, 60) }}</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted">{{ $a->jumlah }} {{ $a->satuan }}</span>
                    <span class="badge bg-{{ $a->status === 'tersedia' ? 'success' : 'danger' }}">
                        {{ \App\Models\Aset::STATUS[$a->status] }}
                    </span>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="{{ route('admin.aset.edit', $a) }}" class="btn btn-sm btn-outline-primary flex-grow-1">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="{{ route('admin.aset.destroy', $a) }}" method="POST" class="flex-grow-1">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Hapus aset ini?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-5">
        <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
        Belum ada aset. <a href="{{ route('admin.aset.create') }}">Tambah sekarang</a>
    </div>
    @endforelse
</div>

@if($aset->hasPages())
<div class="mt-3">{{ $aset->links() }}</div>
@endif
@endsection
