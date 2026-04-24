@extends('layouts.app')
@section('title', 'Pengajuan Surat Saya')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Pengajuan Surat Saya</h5>
    <a href="{{ route('warga.pengajuan.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Ajukan Baru
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">Jenis Surat</th>
                        <th class="small">Keperluan</th>
                        <th class="small">Nomor Surat</th>
                        <th class="small">Tanggal</th>
                        <th class="small">Status</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $p)
                    <tr>
                        <td><span class="small fw-semibold">{{ $p->nama_jenis_surat }}</span></td>
                        <td><span class="small text-truncate d-block" style="max-width:150px">{{ $p->keperluan }}</span></td>
                        <td><span class="small text-muted">{{ $p->nomor_surat ?? '-' }}</span></td>
                        <td><span class="small text-muted">{{ $p->created_at->format('d/m/Y') }}</span></td>
                        <td><span class="badge bg-{{ $p->badge_status }}">{{ $p->nama_status }}</span></td>
                        <td>
                            <a href="{{ route('warga.pengajuan.show', $p) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-file-earmark-text fs-1 text-muted d-block mb-2"></i>
                            <span class="text-muted">Belum ada pengajuan surat.</span>
                            <a href="{{ route('warga.pengajuan.create') }}" class="d-block mt-2">Ajukan sekarang</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengajuan->hasPages())
    <div class="card-footer bg-white">{{ $pengajuan->links() }}</div>
    @endif
</div>
@endsection
