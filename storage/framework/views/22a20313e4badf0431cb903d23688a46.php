<?php $__env->startSection('title', 'Inventaris Aset'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Inventaris Aset</h5>
    <a href="<?php echo e(route('admin.aset.create')); ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Aset
    </a>
</div>

<div class="row g-3">
    <?php $__empty_1 = true; $__currentLoopData = $aset; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-4 col-lg-3">
        <div class="card h-100">
            <?php if($a->foto): ?>
                <img src="<?php echo e(Storage::url($a->foto)); ?>" class="card-img-top" style="height:160px;object-fit:cover" alt="<?php echo e($a->nama); ?>">
            <?php else: ?>
                <div class="bg-light d-flex align-items-center justify-content-center" style="height:160px">
                    <i class="bi bi-box-seam text-muted fs-1"></i>
                </div>
            <?php endif; ?>
            <div class="card-body">
                <h6 class="fw-semibold mb-1"><?php echo e($a->nama); ?></h6>
                <p class="text-muted small mb-2"><?php echo e(Str::limit($a->deskripsi, 60)); ?></p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="small text-muted"><?php echo e($a->jumlah); ?> <?php echo e($a->satuan); ?></span>
                    <span class="badge bg-<?php echo e($a->status === 'tersedia' ? 'success' : 'danger'); ?>">
                        <?php echo e(\App\Models\Aset::STATUS[$a->status]); ?>

                    </span>
                </div>
            </div>
            <div class="card-footer bg-white d-flex gap-2">
                <a href="<?php echo e(route('admin.aset.edit', $a)); ?>" class="btn btn-sm btn-outline-primary flex-grow-1">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                <form action="<?php echo e(route('admin.aset.destroy', $a)); ?>" method="POST" class="flex-grow-1">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Hapus aset ini?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12 text-center text-muted py-5">
        <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
        Belum ada aset. <a href="<?php echo e(route('admin.aset.create')); ?>">Tambah sekarang</a>
    </div>
    <?php endif; ?>
</div>

<?php if($aset->hasPages()): ?>
<div class="mt-3"><?php echo e($aset->links()); ?></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/admin/aset/index.blade.php ENDPATH**/ ?>