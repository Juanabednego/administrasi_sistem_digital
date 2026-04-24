@extends('layouts.app')
@section('title', 'Detail Pengajuan Surat')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Detail Pengajuan Surat</h5>
    <span class="badge bg-{{ $surat->badge_status }} ms-2">{{ $surat->nama_status }}</span>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Informasi Pengajuan</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="text-muted small">Jenis Surat</label>
                        <div class="fw-semibold">{{ $surat->nama_jenis_surat }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="text-muted small">Nomor Surat</label>
                        <div class="fw-semibold">{{ $surat->nomor_surat ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <label class="text-muted small">Keperluan</label>
                        <div>{{ $surat->keperluan }}</div>
                    </div>
                    @if($surat->data_tambahan)
                    <div class="col-12">
                        <label class="text-muted small">Data Tambahan</label>
                        <div class="bg-light rounded p-2">
                            @foreach($surat->data_tambahan as $key => $val)
                                <div class="small"><strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong> {{ $val }}</div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                    <div class="col-md-6">
                        <label class="text-muted small">Tanggal Pengajuan</label>
                        <div>{{ $surat->created_at->isoFormat('D MMMM Y, HH:mm') }}</div>
                    </div>
                    @if($surat->diproses_at)
                    <div class="col-md-6">
                        <label class="text-muted small">Diproses Pada</label>
                        <div>{{ $surat->diproses_at->isoFormat('D MMMM Y, HH:mm') }}</div>
                    </div>
                    @endif
                    @if($surat->catatan_admin)
                    <div class="col-12">
                        <label class="text-muted small">Catatan Admin</label>
                        <div class="alert alert-warning mb-0 py-2">{{ $surat->catatan_admin }}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Berkas Unggahan</h6>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @if($surat->berkas_ktp)
                    <div class="col-md-4">
                        <label class="text-muted small d-block mb-1">KTP</label>
                        <a href="{{ Storage::url($surat->berkas_ktp) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-file-earmark me-1"></i>Lihat KTP
                        </a>
                    </div>
                    @endif
                    @if($surat->berkas_kk)
                    <div class="col-md-4">
                        <label class="text-muted small d-block mb-1">Kartu Keluarga</label>
                        <a href="{{ Storage::url($surat->berkas_kk) }}" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-file-earmark me-1"></i>Lihat KK
                        </a>
                    </div>
                    @endif
                    @if($surat->berkas_lain)
                    <div class="col-md-4">
                        <label class="text-muted small d-block mb-1">Berkas Lain</label>
                        <a href="{{ Storage::url($surat->berkas_lain) }}" target="_blank" class="btn btn-sm btn-outline-secondary w-100">
                            <i class="bi bi-file-earmark me-1"></i>Lihat Berkas
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        @if($surat->file_output)
        <div class="card mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                <i class="bi bi-file-earmark-pdf text-danger fs-3"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold">Surat Telah Dibuat</div>
                    <div class="text-muted small">Nomor: {{ $surat->nomor_surat }}</div>
                </div>
                <a href="{{ Storage::url($surat->file_output) }}" target="_blank" class="btn btn-danger btn-sm">
                    <i class="bi bi-download me-1"></i>Download PDF
                </a>
            </div>
        </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Data Pemohon</h6>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="text-muted small">Nama</div>
                    <div class="fw-semibold">{{ $surat->user->nama }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">NIK</div>
                    <div>{{ $surat->user->nik }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">Alamat</div>
                    <div class="small">{{ $surat->user->alamat }}, RT {{ $surat->user->rt }}/RW {{ $surat->user->rw }}</div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">No. HP</div>
                    <div>{{ $surat->user->no_hp ?? '-' }}</div>
                </div>
            </div>
        </div>

        @if(in_array($surat->status, ['menunggu', 'diproses']))
        <div class="card">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-semibold">Tindakan</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.surat.approve', $surat) }}" method="POST" class="mb-2">
                    @csrf
                    <button type="submit" class="btn btn-success w-100" onclick="return confirm('Setujui pengajuan ini dan generate PDF?')">
                        <i class="bi bi-check-circle me-2"></i>Setujui & Generate Surat
                    </button>
                </form>
                <button class="btn btn-outline-danger w-100" data-bs-toggle="collapse" data-bs-target="#rejectForm">
                    <i class="bi bi-x-circle me-2"></i>Tolak Pengajuan
                </button>
                <div class="collapse mt-2" id="rejectForm">
                    <form action="{{ route('admin.surat.reject', $surat) }}" method="POST">
                        @csrf
                        <textarea name="catatan_admin" class="form-control mb-2" rows="3"
                            placeholder="Alasan penolakan (wajib diisi)" required></textarea>
                        <button type="submit" class="btn btn-danger w-100 btn-sm">Konfirmasi Tolak</button>
                    </form>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
