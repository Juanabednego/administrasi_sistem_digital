<?php $__env->startSection('title', 'Dashboard Admin'); ?>
<?php $__env->startSection('page-title', 'Dashboard'); ?>
<?php $__env->startSection('page-subtitle', 'Selamat datang, ' . auth()->user()->nama); ?>

<?php $__env->startSection('content'); ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card stat-card stat-indigo">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Total Warga</div>
                    <div class="stat-value"><?php echo e($stats['total_warga']); ?></div>
                    <div style="font-size:.72rem;opacity:.7">Terdaftar</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-people-fill"></i></div>
            </div>
            <i class="bi bi-people stat-bg"></i>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card stat-amber">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Surat Menunggu</div>
                    <div class="stat-value"><?php echo e($stats['pengajuan_menunggu']); ?></div>
                    <div style="font-size:.72rem;opacity:.7">Perlu diproses</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <i class="bi bi-file-earmark-text stat-bg"></i>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card stat-cyan">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Surat Bulan Ini</div>
                    <div class="stat-value"><?php echo e($stats['pengajuan_bulan_ini']); ?></div>
                    <div style="font-size:.72rem;opacity:.7"><?php echo e(now()->isoFormat('MMMM Y')); ?></div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-calendar-check-fill"></i></div>
            </div>
            <i class="bi bi-calendar stat-bg"></i>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card stat-card stat-violet">
            <div class="d-flex align-items-start justify-content-between">
                <div>
                    <div class="stat-label">Peminjaman Pending</div>
                    <div class="stat-value"><?php echo e($stats['peminjaman_menunggu']); ?></div>
                    <div style="font-size:.72rem;opacity:.7">Menunggu persetujuan</div>
                </div>
                <div class="stat-icon bg-white-20"><i class="bi bi-box-seam-fill"></i></div>
            </div>
            <i class="bi bi-box-seam stat-bg"></i>
        </div>
    </div>
</div>

<div class="row g-3">
    
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:8px;height:8px;border-radius:50%;background:#f59e0b"></div>
                    Pengajuan Surat Menunggu
                </div>
                <a href="<?php echo e(route('admin.surat.index')); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $pengajuan_terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom" style="border-color:#f1f5f9!important">
                    <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#eef2ff,#e0e7ff);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-file-earmark-text" style="color:#6366f1"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div style="font-size:.825rem;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo e($p->user->nama); ?></div>
                        <div style="font-size:.72rem;color:#94a3b8"><?php echo e($p->nama_jenis_surat); ?> · <?php echo e($p->created_at->diffForHumans()); ?></div>
                    </div>
                    <a href="<?php echo e(route('admin.surat.show', $p)); ?>" class="btn btn-sm btn-outline-primary flex-shrink-0">
                        <i class="bi bi-eye me-1"></i>Review
                    </a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-5">
                    <div style="width:56px;height:56px;border-radius:16px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                        <i class="bi bi-check-circle" style="font-size:1.5rem;color:#10b981"></i>
                    </div>
                    <div style="font-size:.825rem;color:#94a3b8">Semua pengajuan sudah diproses</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    
    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:8px;height:8px;border-radius:50%;background:#8b5cf6"></div>
                    Peminjaman Menunggu
                </div>
                <a href="<?php echo e(route('admin.peminjaman.index')); ?>" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $peminjaman_terbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3 border-bottom" style="border-color:#f1f5f9!important">
                    <div style="width:38px;height:38px;border-radius:10px;background:linear-gradient(135deg,#f5f3ff,#ede9fe);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <i class="bi bi-box-seam" style="color:#8b5cf6"></i>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div style="font-size:.825rem;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo e($p->aset->nama); ?></div>
                        <div style="font-size:.72rem;color:#94a3b8"><?php echo e($p->user->nama); ?> · <?php echo e($p->tanggal_mulai->format('d/m')); ?>–<?php echo e($p->tanggal_selesai->format('d/m/Y')); ?></div>
                    </div>
                    <a href="<?php echo e(route('admin.peminjaman.show', $p)); ?>" class="btn btn-sm btn-outline-primary flex-shrink-0">
                        <i class="bi bi-eye"></i>
                    </a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-5">
                    <div style="width:56px;height:56px;border-radius:16px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem">
                        <i class="bi bi-check-circle" style="font-size:1.5rem;color:#10b981"></i>
                    </div>
                    <div style="font-size:.825rem;color:#94a3b8">Tidak ada peminjaman pending</div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>