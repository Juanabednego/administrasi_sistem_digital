@extends('layouts.app')
@section('title', 'Pengumuman')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Pengumuman & Berita</h5>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">Judul</th>
                        <th class="small">Kategori</th>
                        <th class="small">Status</th>
                        <th class="small">Tanggal</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengumuman as $p)
                    <tr>
                        <td>
                            <div class="small fw-semibold">{{ $p->judul }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $p->penulis->nama ?? '-' }}</div>
                        </td>
                        <td><span class="badge bg-secondary">{{ ucfirst($p->kategori) }}</span></td>
                        <td>
                            @if($p->is_published)
                                <span class="badge bg-success">Dipublikasi</span>
                            @else
                                <span class="badge bg-secondary">Draft</span>
                            @endif
                        </td>
                        <td><span class="small text-muted">{{ $p->created_at->format('d/m/Y') }}</span></td>
                        <td class="d-flex gap-1">
                            <a href="{{ route('admin.pengumuman.edit', $p) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.pengumuman.destroy', $p) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger py-0 px-2" onclick="return confirm('Hapus pengumuman ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengumuman</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengumuman->hasPages())
    <div class="card-footer bg-white">{{ $pengumuman->links() }}</div>
    @endif
</div>
@endsection
