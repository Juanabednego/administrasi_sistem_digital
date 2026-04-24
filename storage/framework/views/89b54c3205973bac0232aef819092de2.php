<?php $__env->startSection('title', 'Pengajuan Surat'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Pengajuan Surat</h5>
</div>

<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <?php $__currentLoopData = \App\Models\PengajuanSurat::STATUS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('status') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-4">
                <select name="jenis" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <?php $__currentLoopData = \App\Models\PengajuanSurat::JENIS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($key); ?>" <?php echo e(request('jenis') == $key ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-sm btn-success w-100">Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="small">#</th>
                        <th class="small">Warga</th>
                        <th class="small">Jenis Surat</th>
                        <th class="small">Keperluan</th>
                        <th class="small">Tanggal</th>
                        <th class="small">Status</th>
                        <th class="small">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $pengajuan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="small text-muted"><?php echo e($p->id); ?></td>
                        <td>
                            <div class="small fw-semibold"><?php echo e($p->user->nama); ?></div>
                            <div class="text-muted" style="font-size:.75rem"><?php echo e($p->user->nik); ?></div>
                        </td>
                        <td><span class="small"><?php echo e($p->nama_jenis_surat); ?></span></td>
                        <td><span class="small text-truncate d-block" style="max-width:150px"><?php echo e($p->keperluan); ?></span></td>
                        <td><span class="small text-muted"><?php echo e($p->created_at->format('d/m/Y')); ?></span></td>
                        <td>
                            <span class="badge bg-<?php echo e($p->badge_status); ?>"><?php echo e($p->nama_status); ?></span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.surat.show', $p)); ?>" class="btn btn-sm btn-outline-primary py-0 px-2">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pengajuan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($pengajuan->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($pengajuan->withQueryString()->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/admin/surat/index.blade.php ENDPATH**/ ?>