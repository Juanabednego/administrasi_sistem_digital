<?php $__env->startSection('title', 'Pengumuman'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Pengumuman & Berita</h5>
    <a href="<?php echo e(route('admin.pengumuman.create')); ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">Judul</th>
                        <th class="small">Kategori</th>
                        <th class="small">Status</th>
                        <th class="small">Tanggal</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pengumuman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <div class="small fw-semibold"><?php echo e($p->judul); ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?php echo e($p->penulis->nama ?? '-'); ?></div>
                        </td>
                        <td><span class="badge bg-secondary"><?php echo e(ucfirst($p->kategori)); ?></span></td>
                        <td>
                            <?php if($p->is_published): ?>
                                <span class="badge bg-success">Dipublikasi</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="small text-muted"><?php echo e($p->created_at->format('d/m/Y')); ?></span></td>
                        <td class="d-flex gap-1">
                            <a href="<?php echo e(route('admin.pengumuman.edit', $p)); ?>" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?php echo e(route('admin.pengumuman.destroy', $p)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-outline-danger py-0 px-2" onclick="return confirm('Hapus pengumuman ini?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengumuman</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($pengumuman->hasPages()): ?>
    <div class="card-footer bg-white"><?php echo e($pengumuman->links()); ?></div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/admin/pengumuman/index.blade.php ENDPATH**/ ?>