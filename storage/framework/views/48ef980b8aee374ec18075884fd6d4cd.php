<?php $__env->startSection('title', 'Detail Pengajuan'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?php echo e(route('warga.pengajuan.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Detail Pengajuan Surat</h5>
    <span class="badge bg-<?php echo e($pengajuan->badge_status); ?> ms-2"><?php echo e($pengajuan->nama_status); ?></span>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div class="text-center">
                        <div class="rounded-circle bg-success d-flex align-items-center justify-content-center text-white" style="width:36px;height:36px">
                            <i class="bi bi-check"></i>
                        </div>
                        <div style="font-size:.65rem" class="text-muted mt-1">Diajukan</div>
                    </div>
                    <div class="flex-grow-1 border-top border-2 <?php echo e(in_array($pengajuan->status, ['diproses','disetujui','ditolak']) ? 'border-success' : 'border-secondary'); ?>"></div>
                    <div class="text-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white <?php echo e(in_array($pengajuan->status, ['diproses','disetujui','ditolak']) ? 'bg-success' : 'bg-secondary'); ?>" style="width:36px;height:36px">
                            <i class="bi bi-search"></i>
                        </div>
                        <div style="font-size:.65rem" class="text-muted mt-1">Diverifikasi</div>
                    </div>
                    <div class="flex-grow-1 border-top border-2 <?php echo e(in_array($pengajuan->status, ['disetujui','ditolak']) ? ($pengajuan->status === 'disetujui' ? 'border-success' : 'border-danger') : 'border-secondary'); ?>"></div>
                    <div class="text-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white <?php echo e($pengajuan->status === 'disetujui' ? 'bg-success' : ($pengajuan->status === 'ditolak' ? 'bg-danger' : 'bg-secondary')); ?>" style="width:36px;height:36px">
                            <i class="bi bi-<?php echo e($pengajuan->status === 'ditolak' ? 'x' : 'file-earmark-check'); ?>"></i>
                        </div>
                        <div style="font-size:.65rem" class="text-muted mt-1"><?php echo e($pengajuan->status === 'ditolak' ? 'Ditolak' : 'Selesai'); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <?php if($pengajuan->status === 'ditolak'): ?>
        <div class="alert alert-danger d-flex gap-2">
            <i class="bi bi-x-circle-fill mt-1"></i>
            <div>
                <strong>Pengajuan Ditolak</strong>
                <div class="small mt-1"><?php echo e($pengajuan->catatan_admin); ?></div>
            </div>
        </div>
        <?php endif; ?>

        <?php if($pengajuan->status === 'disetujui' && $pengajuan->file_output): ?>
        <div class="alert alert-success d-flex align-items-center gap-3">
            <i class="bi bi-check-circle-fill fs-4"></i>
            <div class="flex-grow-1">
                <strong>Surat Telah Disetujui!</strong>
                <div class="small">Nomor: <?php echo e($pengajuan->nomor_surat); ?></div>
            </div>
            <a href="<?php echo e(Storage::url($pengajuan->file_output)); ?>" target="_blank" class="btn btn-success btn-sm">
                <i class="bi bi-download me-1"></i>Download PDF
            </a>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Informasi Pengajuan</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Jenis Surat</div>
                        <div class="fw-semibold"><?php echo e($pengajuan->nama_jenis_surat); ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Tanggal Pengajuan</div>
                        <div><?php echo e($pengajuan->created_at->isoFormat('D MMMM Y, HH:mm')); ?></div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Keperluan</div>
                        <div><?php echo e($pengajuan->keperluan); ?></div>
                    </div>
                    <?php if($pengajuan->data_tambahan): ?>
                    <div class="col-12">
                        <div class="text-muted small mb-1">Data Tambahan</div>
                        <div class="bg-light rounded p-2">
                            <?php $__currentLoopData = $pengajuan->data_tambahan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $val): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="small"><strong><?php echo e(ucwords(str_replace('_', ' ', $key))); ?>:</strong> <?php echo e($val); ?></div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    <div class="col-12">
                        <div class="text-muted small mb-2">Berkas Unggahan</div>
                        <div class="d-flex gap-2 flex-wrap">
                            <?php if($pengajuan->berkas_ktp): ?>
                            <a href="<?php echo e(Storage::url($pengajuan->berkas_ktp)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark me-1"></i>KTP
                            </a>
                            <?php endif; ?>
                            <?php if($pengajuan->berkas_kk): ?>
                            <a href="<?php echo e(Storage::url($pengajuan->berkas_kk)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark me-1"></i>Kartu Keluarga
                            </a>
                            <?php endif; ?>
                            <?php if($pengajuan->berkas_lain): ?>
                            <a href="<?php echo e(Storage::url($pengajuan->berkas_lain)); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-file-earmark me-1"></i>Berkas Lain
                            </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/warga/pengajuan/show.blade.php ENDPATH**/ ?>