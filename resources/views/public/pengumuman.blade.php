@extends('layouts.public')
@section('title', 'Pengumuman - ' . config('desa.nama_desa'))
@section('content')
<div class="container py-5">
    <h4 class="fw-bold mb-4">Pengumuman & Berita Desa</h4>
    <div class="row g-3">
        @forelse($pengumuman as $p)
        <div class="col-md-4">
            <a href="{{ route('pengumuman.show', $p) }}" class="card text-decoration-none h-100">
                @if($p->gambar)
                    <img src="{{ Storage::url($p->gambar) }}" class="card-img-top" style="height:180px;object-fit:cover">
                @endif
                <div class="card-body">
                    <span class="badge bg-success mb-2">{{ ucfirst($p->kategori) }}</span>
                    <h6 class="fw-semibold text-dark">{{ $p->judul }}</h6>
                    <p class="text-muted small">{{ Str::limit(strip_tags($p->isi), 100) }}</p>
                </div>
                <div class="card-footer bg-white">
                    <small class="text-muted">{{ $p->published_at->isoFormat('D MMMM Y') }}</small>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">Belum ada pengumuman.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $pengumuman->links() }}</div>
</div>
@endsection
