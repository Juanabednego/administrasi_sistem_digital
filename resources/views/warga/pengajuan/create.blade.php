@extends('layouts.app')
@section('title', 'Ajukan Surat Baru')
@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('warga.pengajuan.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Ajukan Surat Baru</h5>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-start gap-3 p-2 bg-info bg-opacity-10 rounded mb-3">
                    <i class="bi bi-info-circle text-info mt-1"></i>
                    <div class="small">
                        Pastikan data profil Anda sudah lengkap. Data NIK, nama, dan alamat akan otomatis digunakan dalam surat.
                        Unggah berkas KTP dan KK dalam format JPG, PNG, atau PDF (maks. 2MB).
                    </div>
                </div>

                <form action="{{ route('warga.pengajuan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Jenis Surat <span class="text-danger">*</span></label>
                            <select name="jenis_surat" id="jenisSurat" class="form-select @error('jenis_surat') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Surat --</option>
                                @foreach(\App\Models\PengajuanSurat::JENIS as $key => $label)
                                    <option value="{{ $key }}" {{ old('jenis_surat') == $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('jenis_surat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Keperluan / Keterangan <span class="text-danger">*</span></label>
                            <textarea name="keperluan" class="form-control @error('keperluan') is-invalid @enderror"
                                rows="2" placeholder="Jelaskan keperluan pengajuan surat ini" required>{{ old('keperluan') }}</textarea>
                            @error('keperluan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        {{-- Field dinamis berdasarkan jenis surat --}}
                        <div id="extraFields" class="col-12"></div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto KTP <span class="text-danger">*</span></label>
                            <input type="file" name="berkas_ktp" class="form-control @error('berkas_ktp') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            @error('berkas_ktp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto Kartu Keluarga <span class="text-danger">*</span></label>
                            <input type="file" name="berkas_kk" class="form-control @error('berkas_kk') is-invalid @enderror"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            @error('berkas_kk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Berkas Pendukung Lain (opsional)</label>
                            <input type="file" name="berkas_lain" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-send me-2"></i>Kirim Pengajuan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const extraFieldsConfig = {
    pengantar_pindah: [
        { name: 'data_tambahan[alasan_pindah]', label: 'Alasan Pindah', type: 'textarea', required: true },
        { name: 'data_tambahan[alamat_tujuan]', label: 'Alamat Tujuan', type: 'text', required: true },
    ],
    sku: [
        { name: 'data_tambahan[nama_usaha]', label: 'Nama Usaha', type: 'text', required: true },
        { name: 'data_tambahan[jenis_usaha]', label: 'Jenis Usaha', type: 'text', required: true },
        { name: 'data_tambahan[alamat_usaha]', label: 'Alamat Usaha', type: 'text', required: true },
    ],
    sktm: [
        { name: 'data_tambahan[keperluan_sktm]', label: 'Keperluan SKTM (misal: beasiswa, BPJS)', type: 'text', required: true },
    ],
    pengantar_nikah: [
        { name: 'data_tambahan[nama_calon]', label: 'Nama Calon Pasangan', type: 'text', required: true },
        { name: 'data_tambahan[nik_calon]', label: 'NIK Calon Pasangan', type: 'text', required: true },
        { name: 'data_tambahan[tanggal_nikah]', label: 'Rencana Tanggal Nikah', type: 'date', required: true },
        { name: 'data_tambahan[tempat_nikah]', label: 'Rencana Tempat Nikah', type: 'text', required: true },
    ],
};

document.getElementById('jenisSurat').addEventListener('change', function () {
    const container = document.getElementById('extraFields');
    const fields = extraFieldsConfig[this.value] || [];
    container.innerHTML = '';

    fields.forEach(f => {
        const div = document.createElement('div');
        div.className = 'mb-3';
        const label = `<label class="form-label small fw-semibold">${f.label}${f.required ? ' <span class="text-danger">*</span>' : ''}</label>`;
        let input = '';
        if (f.type === 'textarea') {
            input = `<textarea name="${f.name}" class="form-control" rows="2" ${f.required ? 'required' : ''}></textarea>`;
        } else {
            input = `<input type="${f.type}" name="${f.name}" class="form-control" ${f.required ? 'required' : ''}>`;
        }
        div.innerHTML = label + input;
        container.appendChild(div);
    });
});

// Trigger jika ada old value
const oldJenis = '{{ old("jenis_surat") }}';
if (oldJenis) {
    document.getElementById('jenisSurat').value = oldJenis;
    document.getElementById('jenisSurat').dispatchEvent(new Event('change'));
}
</script>
@endpush
