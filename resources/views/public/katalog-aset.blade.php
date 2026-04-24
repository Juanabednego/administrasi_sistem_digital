@extends('layouts.public')
@section('title', 'Katalog Alat - ' . config('desa.nama_desa'))
@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Katalog Alat Desa</h4>
        @auth
        <a href="{{ route('warga.peminjaman.create') }}" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Pinjam Alat
        </a>
        @else
        <a href="{{ route('login') }}" class="btn btn-success btn-sm">Login untuk Meminjam</a>
        @endauth
    </div>
    <div class="row g-3">
        @forelse($aset as $a)
        <div class="col-md-4 col-lg-3">
            <div class="card h-100">
                @if($a->foto)
                    <img src="{{ Storage::url($a->foto) }}" class="card-img-top" style="height:160px;object-fit:cover">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px">
                        <i class="bi bi-box-seam text-muted fs-1"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h6 class="fw-semibold">{{ $a->nama }}</h6>
                    <p class="text-muted small mb-2">{{ $a->deskripsi }}</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted">{{ $a->jumlah }} {{ $a->satuan }}</span>
                        <span class="badge bg-success">Tersedia</span>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center text-muted py-5">Belum ada aset tersedia.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $aset->links() }}</div>
</div>
@endsection
