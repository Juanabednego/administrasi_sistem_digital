@extends('layouts.app')
@section('title', 'Detail Pengajuan')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('warga.pengajuan.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Detail Pengajuan Surat</h5>
    <span class="badge bg-{{ $pengajuan->badge_status }} ms-2">{{ $pengajuan->nama_status }}</span>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        {{-- Status Timeline --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="text-center">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white" style="width:36px;height:36px">
                            <i class="bi bi-check"></i>
                        </div>
                        <div style="font-size:.65rem" class="text-muted mt-1">Diajukan</div>
                    </div>
                    <div class="flex-grow-1 border-top border-2 {{ in_array($pengajuan->status, ['diproses','disetujui','ditolak']) ? 'border-success' : 'border-secondary' }}"></div>
                    <div class="text-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white {{ in_array($pengajuan->status, ['diproses','disetujui','ditolak']) ? 'bg-success' : 'bg-secondary' }}" style="width:36px;height:36px">
                            <i class="bi bi-search"></i>
                        </div>
                        <div style="font-size:.65rem" class="text-muted mt-1">Diverifikasi</div>
                    </div>
                    <div class="flex-grow-1 border-top border-2 {{ in_array($pengajuan->status, ['disetujui','ditolak']) ? ($pengajuan->status === 'disetujui' ? 'border-success' : 'border-danger') : 'border-secondary' }}"></div>
                    <div class="text-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white {{ $pengajuan->status === 'disetujui' ? 'bg-success' : ($pengajuan->status === 'ditolak' ? 'bg-danger' : 'bg-secondary') }}" style="width:36px;height:36px">
                            <i class="bi bi-{{ $pengajuan->status === 'ditolak' ? 'x' : 'file-earmark-check' }}"></i>
                        </div>
                        <div style="font-size:.65rem" class="text-muted mt-1">{{ $pengajuan->status === 'ditolak' ? 'Ditolak' : 'Selesai' }}</div>
                    </div>
                </div>
            </div>
        </div>

        @if($pengajuan->status === 'ditolak')
        <div class="alert alert-danger d-flex gap-2">
            <i class="bi bi-x-circle-fill mt-1"></i>
            <div>
                <strong>Pengajuan Ditolak</strong>
                <div class="small mt-1">{{ $pengajuan->catatan_admin }}</div>
            </div>
        </div>
        @endif

        @if($pengajuan->status === 'disetujui' && $pengajuan->file_output)
        <div class="alert alert-success d-flex align-items-center gap-3">
            <i class="bi bi-check-circle-fill fs-4"></i>
            <div class="flex-grow-1">
                <strong>Surat Telah Disetujui!</strong>
                <div class="small">Nomor: {{ $pengajuan->nomor_surat }}</div>
            </div>
            <a href="{{ Storage::url($pengajuan->file_output) }}" target="_blank" class="btn btn-success btn-sm">
                <i class="bi bi-download me-1"></i>Download PDF
            </a>
        </div>
        @endif

        <div class="card">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Informasi Pengajuan</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Jenis Surat</div>
                        <div class="fw-semibold">{{ $pengajuan->nama_jenis_surat }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Tanggal Pengajuan</div>
                        <div>{{ $pengajuan->created_at->isoFormat('D MMMM Y, HH:mm') }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Keperluan</div>
                        <div>{{ $pengajuan->keperluan }}</div>
                    </div>
                    @if($pengajuan->data_tambahan)
                    <div class="col-12">
                        <div class="text-muted small mb-1">Data Tambahan</div>
                        <div class="bg-light rounded p-2">
                            @foreach($pengajuan->data_tambahan as $key => $val)
                                <div class="small"><strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> {{ $val }}</div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="col-12">
                        <div class="text-muted small mb-2">Berkas Unggahan</div>
                        <div class="d-flex gap-2 flex-wrap">
                            @if($pengajuan->berkas_ktp)
                            <a href="{{ Storage::url($pengajuan->berkas_ktp) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark me-1"></i>KTP
                            </a>
                            @endif
                            @if($pengajuan->berkas_kk)
                            <a href="{{ Storage::url($pengajuan->berkas_kk) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark me-1"></i>Kartu Keluarga
                            </a>
                            @endif
                            @if($pengajuan->berkas_lain)
                            <a href="{{ Storage::url($pengajuan->berkas_lain) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark me-1"></i>Berkas Lain
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
