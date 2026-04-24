@extends('layouts.app')
@section('title', 'Pengajuan Surat')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Pengajuan Surat</h5>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\PengajuanSurat::STATUS as $key => $label)
                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    @foreach(\App\Models\PengajuanSurat::JENIS as $key => $label)
                        <option value="{{ $key }}" {{ request('jenis') == $key ? 'selected' : '' }}>{{ $label }}</option>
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
                        <th class="small">#</th>
                        <th class="small">Warga</th>
                        <th class="small">Jenis Surat</th>
                        <th class="small">Keperluan</th>
                        <th class="small">Tanggal</th>
                        <th class="small">Status</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengajuan as $p)
                    <tr>
                        <td class="small text-muted">{{ $p->id }}</td>
                        <td>
                            <div class="small fw-semibold">{{ $p->user->nama }}</div>
                            <div class="text-muted" style="font-size:.75rem">{{ $p->user->nik }}</div>
                        </td>
                        <td><span class="small">{{ $p->nama_jenis_surat }}</span></td>
                        <td><span class="small text-truncate d-block" style="max-width:150px">{{ $p->keperluan }}</span></td>
                        <td><span class="small text-muted">{{ $p->created_at->format('d/m/Y') }}</span></td>
                        <td>
                            <span class="badge bg-{{ $p->badge_status }}">{{ $p->nama_status }}</span>
                        </td>
                        <td>
                            <a href="{{ route('admin.surat.show', $p) }}" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pengajuan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($pengajuan->hasPages())
    <div class="card-footer bg-white">
        {{ $pengajuan->withQueryString()->links() }}
    </div>
    @endif
</div>
@endsection
