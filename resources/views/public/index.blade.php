@extends('layouts.public')
@section('title', config('desa.nama_desa') . ' - Beranda')
@section('content')

<section class="hero text-white py-5">
    <div class="container py-4">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h1 class="fw-bold display-5 mb-3">Selamat Datang di<br>{{ config('desa.nama_desa') }}</h1>
                <p class="lead mb-4 opacity-75">Layanan administrasi desa digital untuk kemudahan warga dalam mengurus surat-menyurat dan peminjaman aset desa.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                    </a>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-block text-center">
                <i class="bi bi-building" style="font-size:10rem;opacity:.3"></i>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-3">
                <div class="card p-4 h-100">
                    <i class="bi bi-file-earmark-text text-success fs-1 mb-3"></i>
                    <h6 class="fw-bold">Surat Pengantar</h6>
                    <p class="text-muted small mb-0">SKCK, Kartu Keluarga, Surat Pindah</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 h-100">
                    <i class="bi bi-file-earmark-check text-primary fs-1 mb-3"></i>
                    <h6 class="fw-bold">Surat Keterangan</h6>
                    <p class="text-muted small mb-0">Usaha, Tidak Mampu, Domisili</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 h-100">
                    <i class="bi bi-heart text-danger fs-1 mb-3"></i>
                    <h6 class="fw-bold">Pengantar Nikah</h6>
                    <p class="text-muted small mb-0">Surat N1 hingga N4</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card p-4 h-100">
                    <i class="bi bi-box-seam text-warning fs-1 mb-3"></i>
                    <h6 class="fw-bold">Peminjaman Alat</h6>
                    <p class="text-muted small mb-0">Tenda, kursi, sound system, dll</p>
                </div>
            </div>
        </div>
    </div>
</section>

@if($pengumuman->count())
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Pengumuman Terbaru</h4>
            <a href="{{ route('pengumuman') }}" class="btn btn-outline-success btn-sm">Lihat Semua</a>
        </div>
        <div class="row g-3">
            @foreach($pengumuman as $p)
            <div class="col-md-4">
                <a href="{{ route('pengumuman.show', $p) }}" class="card text-decoration-none h-100">
                    @if($p->gambar)
                        <img src="{{ Storage::url($p->gambar) }}" class="card-img-top" style="height:180px;object-fit:cover">
                    @endif
                    <div class="card-body">
                        <span class="badge bg-success mb-2">{{ ucfirst($p->kategori) }}</span>
                        <h6 class="fw-semibold text-dark">{{ $p->judul }}</h6>
                        <p class="text-muted small mb-0">{{ Str::limit(strip_tags($p->isi), 100) }}</p>
                    </div>
                    <div class="card-footer bg-white">
                        <small class="text-muted">{{ $p->published_at->isoFormat('D MMMM Y') }}</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-5" style="background: var(--primary)">
    <div class="container text-center text-white">
        <h4 class="fw-bold mb-2">Mulai Gunakan Layanan Digital</h4>
        <p class="opacity-75 mb-4">Daftar sekarang dan nikmati kemudahan mengurus administrasi dari rumah</p>
        <a href="{{ route('register') }}" class="btn btn-light btn-lg fw-semibold">
            <i class="bi bi-person-plus me-2"></i>Daftar Gratis
        </a>
    </div>
</section>
@endsection
