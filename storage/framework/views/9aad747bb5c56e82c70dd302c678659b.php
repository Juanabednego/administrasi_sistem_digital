<?php $__env->startSection('title', 'Pengumuman - ' . config('desa.nama_desa')); ?>
<?php $__env->startSection('content'); ?>
<div class="container py-5">
    <h4 class="fw-bold mb-4">Pengumuman & Berita Desa</h4>
    <div class="row g-3">
        <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="col-md-4">
            <a href="<?php echo e(route('pengumuman.show', $p)); ?>" class="card text-decoration-none h-100">
                <?php if($p->gambar): ?>
                    <img src="<?php echo e(Storage::url($p->gambar)); ?>" class="card-img-top" style="height:180px;object-fit:cover">
                <?php endif; ?>
                <div class="card-body">
                    <span class="badge bg-success mb-2"><?php echo e(ucfirst($p->kategori)); ?></span>
                    <h6 class="fw-semibold text-dark"><?php echo e($p->judul); ?></h6>
                    <p class="text-muted small"><?php echo e(Str::limit(strip_tags($p->isi), 100)); ?></p>
                </div>
                <div class="card-footer bg-white">
                    <small class="text-muted"><?php echo e($p->published_at->isoFormat('D MMMM Y')); ?></small>
                </div>
            </a>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-12 text-center text-muted py-5">Belum ada pengumuman.</div>
        <?php endif; ?>
    </div>
    <div class="mt-4"><?php echo e($pengumuman->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/public/pengumuman.blade.php ENDPATH**/ ?>