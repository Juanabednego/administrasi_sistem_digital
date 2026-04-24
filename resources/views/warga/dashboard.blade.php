@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Warga')
@section('page-subtitle', 'NIK: ' . auth()->user()->nik)

@section('content')
{{-- STAT CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-indigo">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Total Pengajuan</div>
                    <div class="stat-value">{{ $stats['total_pengajuan'] }}</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-file-earmark-text-fill"></i></div>
            </div>
            <i class="bi bi-file-earmark-text stat-bg"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-amber">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Menunggu</div>
                    <div class="stat-value">{{ $stats['menunggu'] }}</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <i class="bi bi-hourglass stat-bg"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-emerald">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Disetujui</div>
                    <div class="stat-value">{{ $stats['disetujui'] }}</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-check-circle-fill"></i></div>
            </div>
            <i class="bi bi-check-circle stat-bg"></i>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card stat-violet">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Peminjaman Aktif</div>
                    <div class="stat-value">{{ $stats['peminjaman'] }}</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-box-seam-fill"></i></div>
            </div>
            <i class="bi bi-box-seam stat-bg"></i>
        </div>
    </div>
</div>

{{-- QUICK ACTIONS --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a href="{{ route('warga.pengajuan.create') }}" class="action-card card" style="border-color:#e0e7ff">
            <div class="action-icon" style="background:linear-gradient(135deg,#eef2ff,#e0e7ff)">
                <i class="bi bi-file-earmark-plus-fill" style="color:#6366f1"></i>
            </div>
            <div>
                <div class="action-title">Ajukan Surat Baru</div>
                <p class="action-desc">SKCK, SKTM, SKU, Domisili, Pengantar Nikah</p>
            </div>
            <i class="bi bi-arrow-right ms-auto text-muted"></i>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('warga.peminjaman.create') }}" class="action-card card" style="border-color:#ede9fe">
            <div class="action-icon" style="background:linear-gradient(135deg,#f5f3ff,#ede9fe)">
                <i class="bi bi-box-seam-fill" style="color:#8b5cf6"></i>
            </div>
            <div>
                <div class="action-title">Pinjam Alat Desa</div>
                <p class="action-desc">Tenda, kursi, sound system, generator</p>
            </div>
            <i class="bi bi-arrow-right ms-auto text-muted"></i>
        </a>
    </div>
</div>

<div class="row g-3">
    {{-- PENGAJUAN TERBARU --}}
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:8px;height:8px;border-radius:50%;background:#6366f1"></div>
                    Pengajuan Surat Terbaru
                </div>
                <a href="{{ route('warga.pengajuan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($pengajuan as $p)
                <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom" style="border-color:#f1f5f9!important">
                    <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-file-earmark-text" style="color:#6366f1"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div style="font-size:.825rem;font-weight:700;color:#0f172a">{{ $p->nama_jenis_surat }}</div>
                        <div style="font-size:.72rem;color:#94a3b8">{{ $p->created_at->isoFormat('D MMM Y') }}</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @php
                            $badgeClass = ['menunggu'=>'badge-menunggu','diproses'=>'badge-diproses','disetujui'=>'badge-disetujui','ditolak'=>'badge-ditolak'][$p->status] ?? 'bg-secondary';
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $p->nama_status }}</span>
                        <a href="{{ route('warga.pengajuan.show', $p) }}" class="btn btn-sm btn-outline-secondary py-0 px-2">
                            <i class="bi bi-eye"></i>
                        </a>
                    </div>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="bi bi-file-earmark-text" style="font-size:2.5rem;color:#e2e8f0;display:block;margin-bottom:.75rem"></i>
                    <div style="font-size:.825rem;color:#94a3b8">Belum ada pengajuan surat</div>
                    <a href="{{ route('warga.pengajuan.create') }}" class="btn btn-primary btn-sm mt-2">Ajukan Sekarang</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- PEMINJAMAN TERBARU --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:8px;height:8px;border-radius:50%;background:#8b5cf6"></div>
                    Peminjaman Terbaru
                </div>
                <a href="{{ route('warga.peminjaman.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                @forelse($peminjaman as $p)
                <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom" style="border-color:#f1f5f9!important">
                    <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#f5f3ff,#ede9fe);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-box-seam" style="color:#8b5cf6"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div style="font-size:.825rem;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $p->aset->nama }}</div>
                        <div style="font-size:.72rem;color:#94a3b8">{{ $p->tanggal_mulai->format('d/m') }}–{{ $p->tanggal_selesai->format('d/m/Y') }}</div>
                    </div>
                    @php
                        $bc = ['menunggu'=>'badge-menunggu','disetujui'=>'badge-disetujui','ditolak'=>'badge-ditolak','dipinjam'=>'badge-dipinjam','dikembalikan'=>'badge-dikembalikan'][$p->status] ?? 'bg-secondary';
                    @endphp
                    <span class="badge {{ $bc }}">{{ \App\Models\Peminjaman::STATUS[$p->status] }}</span>
                </div>
                @empty
                <div class="text-center py-5">
                    <i class="bi bi-box-seam" style="font-size:2.5rem;color:#e2e8f0;display:block;margin-bottom:.75rem"></i>
                    <div style="font-size:.825rem;color:#94a3b8">Belum ada peminjaman</div>
                    <a href="{{ route('warga.peminjaman.create') }}" class="btn btn-primary btn-sm mt-2">Pinjam Sekarang</a>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
