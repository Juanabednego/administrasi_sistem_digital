<?php $__env->startSection('title', 'Katalog Alat - ' . config('desa.nama_desa')); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Katalog Alat Desa</h4>
        <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('warga.peminjaman.create')); ?>" class="btn btn-success btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Pinjam Alat
        </a>
        <?php else: ?>
        <a href="<?php echo e(route('login')); ?>" class="btn btn-success btn-sm">Login untuk Meminjam</a>
        <?php endif; ?>
    </div>
    <div class="row g-3">
        <?php $__empty_1 = true; $__currentLoopData = $aset; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4 col-lg-3">
            <div class="card h-100">
                <?php if($a->foto): ?>
                    <img src="<?php echo e(Storage::url($a->foto)); ?>" class="card-img-top" style="height:160px;object-fit:cover">
                <?php else: ?>
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px">
                        <i class="bi bi-box-seam text-muted fs-1"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <h6 class="fw-semibold"><?php echo e($a->nama); ?></h6>
                    <p class="text-muted small mb-2"><?php echo e($a->deskripsi); ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="small text-muted"><?php echo e($a->jumlah); ?> <?php echo e($a->satuan); ?></span>
                        <span class="badge bg-success">Tersedia</span>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-center text-muted py-5">Belum ada aset tersedia.</div>
        <?php endif; ?>
    </div>
    <div class="mt-4"><?php echo e($aset->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/public/katalog-aset.blade.php ENDPATH**/ ?>