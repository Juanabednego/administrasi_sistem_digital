<?php $__env->startSection('title', 'Pengajuan Surat Saya'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Pengajuan Surat Saya</h5>
    <a href="<?php echo e(route('warga.pengajuan.create')); ?>" class="btn btn-success btn-sm">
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
                    <?php $__empty_1 = true; $__currentLoopData = $pengajuan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="small fw-semibold"><?php echo e($p->nama_jenis_surat); ?></span></td>
                        <td><span class="small text-truncate d-block" style="max-width:150px"><?php echo e($p->keperluan); ?></span></td>
                        <td><span class="small text-muted"><?php echo e($p->nomor_surat ?? '-'); ?></span></td>
                        <td><span class="small text-muted"><?php echo e($p->created_at->format('d/m/Y')); ?></span></td>
                        <td><span class="badge bg-<?php echo e($p->badge_status); ?>"><?php echo e($p->nama_status); ?></span></td>
                        <td>
                            <a href="<?php echo e(route('warga.pengajuan.show', $p)); ?>" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="bi bi-file-earmark-text fs-1 text-muted d-block mb-2"></i>
                            <span class="text-muted">Belum ada pengajuan surat.</span>
                            <a href="<?php echo e(route('warga.pengajuan.create')); ?>" class="d-block mt-2">Ajukan sekarang</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($pengajuan->hasPages()): ?>
    <div class="card-footer bg-white"><?php echo e($pengajuan->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/warga/pengajuan/index.blade.php ENDPATH**/ ?>