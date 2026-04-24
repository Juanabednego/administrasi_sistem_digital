<?php $__env->startSection('title', 'Peminjaman Saya'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Peminjaman Saya</h5>
    <a href="<?php echo e(route('warga.peminjaman.create')); ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Pinjam Alat
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">Aset</th>
                        <th class="small">Tanggal Pinjam</th>
                        <th class="small">Jumlah</th>
                        <th class="small">Keperluan</th>
                        <th class="small">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><span class="small fw-semibold"><?php echo e($p->aset->nama); ?></span></td>
                        <td>
                            <span class="small"><?php echo e($p->tanggal_mulai->format('d/m/Y')); ?></span>
                            <span class="text-muted small"> s/d </span>
                            <span class="small"><?php echo e($p->tanggal_selesai->format('d/m/Y')); ?></span>
                        </td>
                        <td><span class="small"><?php echo e($p->jumlah_pinjam); ?> <?php echo e($p->aset->satuan); ?></span></td>
                        <td><span class="small text-truncate d-block" style="max-width:150px"><?php echo e($p->keperluan); ?></span></td>
                        <td>
                            <span class="badge bg-<?php echo e($p->badge_status); ?>"><?php echo e(\App\Models\Peminjaman::STATUS[$p->status]); ?></span>
                            <?php if($p->catatan_admin): ?>
                                <div class="text-muted" style="font-size:.7rem"><?php echo e(Str::limit($p->catatan_admin, 40)); ?></div>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="bi bi-box-seam fs-1 text-muted d-block mb-2"></i>
                            <span class="text-muted">Belum ada peminjaman.</span>
                            <a href="<?php echo e(route('warga.peminjaman.create')); ?>" class="d-block mt-2">Pinjam alat sekarang</a>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($peminjaman->hasPages()): ?>
    <div class="card-footer bg-white"><?php echo e($peminjaman->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/warga/peminjaman/index.blade.php ENDPATH**/ ?>