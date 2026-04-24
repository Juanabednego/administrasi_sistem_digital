<?php $__env->startSection('title', 'Ajukan Surat Baru'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?php echo e(route('warga.pengajuan.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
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

                <form action="<?php echo e(route('warga.pengajuan.store')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Jenis Surat <span class="text-danger">*</span></label>
                            <select name="jenis_surat" id="jenisSurat" class="form-select <?php $__errorArgs = ['jenis_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                                <option value="">-- Pilih Jenis Surat --</option>
                                <?php $__currentLoopData = \App\Models\PengajuanSurat::JENIS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($key); ?>" <?php echo e(old('jenis_surat') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['jenis_surat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Keperluan / Keterangan <span class="text-danger">*</span></label>
                            <textarea name="keperluan" class="form-control <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                rows="2" placeholder="Jelaskan keperluan pengajuan surat ini" required><?php echo e(old('keperluan')); ?></textarea>
                            <?php $__errorArgs = ['keperluan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <div id="extraFields" class="col-12"></div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto KTP <span class="text-danger">*</span></label>
                            <input type="file" name="berkas_ktp" class="form-control <?php $__errorArgs = ['berkas_ktp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            <?php $__errorArgs = ['berkas_ktp'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Foto Kartu Keluarga <span class="text-danger">*</span></label>
                            <input type="file" name="berkas_kk" class="form-control <?php $__errorArgs = ['berkas_kk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                accept=".jpg,.jpeg,.png,.pdf" required>
                            <?php $__errorArgs = ['berkas_kk'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
const oldJenis = '<?php echo e(old("jenis_surat")); ?>';
if (oldJenis) {
    document.getElementById('jenisSurat').value = oldJenis;
    document.getElementById('jenisSurat').dispatchEvent(new Event('change'));
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/warga/pengajuan/create.blade.php ENDPATH**/ ?>