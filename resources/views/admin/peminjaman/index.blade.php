@extends('layouts.app')
@section('title', 'Peminjaman Alat')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Peminjaman Alat</h5>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Peminjaman::STATUS as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-success w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">Warga</th>
                        <th class="small">Aset</th>
                        <th class="small">Tanggal Pinjam</th>
                        <th class="small">Jumlah</th>
                        <th class="small">Status</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $p)
                    <tr>
                        <td>
                            <div class="small fw-semibold">{{ $p->user->nama }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $p->user->nik }}</div>
                        </td>
                        <td><span class="small">{{ $p->aset->nama }}</span></td>
                        <td>
                            <span class="small">{{ $p->tanggal_mulai->format('d/m/Y') }}</span>
                            <span class="text-muted small"> s/d </span>
                            <span class="small">{{ $p->tanggal_selesai->format('d/m/Y') }}</span>
                        </td>
                        <td><span class="small">{{ $p->jumlah_pinjam }} {{ $p->aset->satuan }}</span></td>
                        <td><span class="badge bg-{{ $p->badge_status }}">{{ \App\Models\Peminjaman::STATUS[$p->status] }}</span></td>
                        <td>
                            <a href="{{ route('admin.peminjaman.show', $p) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data peminjaman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($peminjaman->hasPages())
    <div class="card-footer bg-white">{{ $peminjaman->withQueryString()->links() }}</div>
    @endif
</div>
@endsection
