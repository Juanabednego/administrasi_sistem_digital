@extends('layouts.app')
@section('title', 'Peminjaman Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Peminjaman Saya</h5>
    <a href="{{ route('warga.peminjaman.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Pinjam Alat
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">Aset</th>
                        <th class="small">Tanggal Pinjam</th>
                        <th class="small">Jumlah</th>
                        <th class="small">Keperluan</th>
                        <th class="small">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td><span class="small fw-semibold">{{ $p->aset->nama }}</span></td>
                        <td>
                            <span class="small">{{ $p->tanggal_mulai->format('d/m/Y') }}</span>
                            <span class="text-muted small"> s/d </span>
                            <span class="small">{{ $p->tanggal_selesai->format('d/m/Y') }}</span>
                        </td>
                        <td><span class="small">{{ $p->jumlah_pinjam }} {{ $p->aset->satuan }}</span></td>
                        <td><span class="small text-truncate d-block" style="max-width:150px">{{ $p->keperluan }}</span></td>
                        <td>
                            <span class="badge bg-{{ $p->badge_status }}">{{ \App\Models\Peminjaman::STATUS[$p->status] }}</span>
                            @if($p->catatan_admin)
                                <div class="text-muted" style="font-size:.7rem">{{ Str::limit($p->catatan_admin, 40) }}</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                            <span class="text-muted">Belum ada peminjaman.</span>
                            <a href="{{ route('warga.peminjaman.create') }}" class="d-block mt-2">Pinjam alat sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($peminjaman->hasPages())
    <div class="card-footer bg-white">{{ $peminjaman->links() }}</div>
    @endif
</div>
@endsection
