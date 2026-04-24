@extends('layouts.public')
@section('title', $pengumuman->judul)
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('pengumuman') }}" class="btn btn-sm btn-outline-secondary mb-3">
                <i class="bi bi-arrow-left me-1"></i>Kembali
            </a>
            <span class="badge bg-success mb-2 d-block w-auto" style="width:fit-content">{{ ucfirst($pengumuman->kategori) }}</span>
            <h2 class="fw-bold mb-2">{{ $pengumuman->judul }}</h2>
            <div class="text-muted small mb-4">
                <i class="bi bi-calendar me-1"></i>{{ $pengumuman->published_at->isoFormat('D MMMM Y') }}
                @if($pengumuman->penulis)
                    &nbsp;·&nbsp;<i class="bi bi-person me-1"></i>{{ $pengumuman->penulis->nama }}
                @endif
            </div>
            @if($pengumuman->gambar)
                <img src="{{ Storage::url($pengumuman->gambar) }}" class="img-fluid rounded mb-4 w-100" style="max-height:400px;object-fit:cover">
            @endif
            <div class="content">{!! $pengumuman->isi !!}</div>
        </div>
    </div>
</div>
@endsection
