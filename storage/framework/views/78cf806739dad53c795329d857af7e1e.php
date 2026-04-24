<?php $__env->startSection('title', 'Dashboard Warga'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Halo, <?php echo e(auth()->user()->nama); ?></h5>
        <small class="text-muted">NIK: <?php echo e(auth()->user()->nik); ?></small>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3 text-center">
            <div class="fs-3 fw-bold text-success"><?php echo e($stats['total_pengajuan']); ?></div>
            <div class="text-muted small">Total Pengajuan</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center" style="border-left:4px solid #ffc107">
            <div class="fs-3 fw-bold text-warning"><?php echo e($stats['menunggu']); ?></div>
            <div class="text-muted small">Menunggu</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center" style="border-left:4px solid #198754">
            <div class="fs-3 fw-bold text-success"><?php echo e($stats['disetujui']); ?></div>
            <div class="text-muted small">Disetujui</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card p-3 text-center" style="border-left:4px solid #0dcaf0">
            <div class="fs-3 fw-bold text-info"><?php echo e($stats['peminjaman']); ?></div>
            <div class="text-muted small">Peminjaman Aktif</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a href="<?php echo e(route('warga.pengajuan.create')); ?>" class="card text-decoration-none p-3 d-flex flex-row align-items-center gap-3 h-100">
            <div class="bg-success bg-opacity-10 rounded-3 p-3">
                <i class="bi bi-file-earmark-plus text-success fs-3"></i>
            </div>
            <div>
                <div class="fw-semibold text-dark">Ajukan Surat</div>
                <div class="text-muted small">SKCK, SKTM, SKU, Domisili, dll</div>
            </div>
            <i class="bi bi-chevron-right text-muted ms-auto"></i>
        </a>
    </div>
    <div class="col-md-6">
        <a href="<?php echo e(route('warga.peminjaman.create')); ?>" class="card text-decoration-none p-3 d-flex flex-row align-items-center gap-3 h-100">
            <div class="bg-primary bg-opacity-10 rounded-3 p-3">
                <i class="bi bi-box-seam text-primary fs-3"></i>
            </div>
            <div>
                <div class="fw-semibold text-dark">Pinjam Alat</div>
                <div class="text-muted small">Tenda, kursi, sound system, dll</div>
            </div>
            <i class="bi bi-chevron-right text-muted ms-auto"></i>
        </a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-semibold">Pengajuan Surat Terbaru</h6>
                <a href="<?php echo e(route('warga.pengajuan.index')); ?>" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="small">Jenis Surat</th>
                                <th class="small">Tanggal</th>
                                <th class="small">Status</th>
                                <th class="small">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $pengajuan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><span class="small"><?php echo e($p->nama_jenis_surat); ?></span></td>
                                <td><span class="small text-muted"><?php echo e($p->created_at->format('d/m/Y')); ?></span></td>
                                <td><span class="badge bg-<?php echo e($p->badge_status); ?>"><?php echo e($p->nama_status); ?></span></td>
                                <td>
                                    <a href="<?php echo e(route('warga.pengajuan.show', $p)); ?>" class="btn btn-sm btn-outline-primary py-0 px-2">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3 small">Belum ada pengajuan</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-semibold">Peminjaman Terbaru</h6>
                <a href="<?php echo e(route('warga.peminjaman.index')); ?>" class="btn btn-sm btn-outline-success">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php $__empty_1 = true; $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="d-flex align-items-center gap-3 p-3 border-bottom">
                    <div class="flex-grow-1">
                        <div class="small fw-semibold"><?php echo e($p->aset->nama); ?></div>
                        <div class="text-muted" style="font-size:.75rem"><?php echo e($p->tanggal_mulai->format('d/m')); ?> - <?php echo e($p->tanggal_selesai->format('d/m/Y')); ?></div>
                    </div>
                    <span class="badge bg-<?php echo e($p->badge_status); ?>"><?php echo e(\App\Models\Peminjaman::STATUS[$p->status]); ?></span>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center text-muted py-4 small">Belum ada peminjaman</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/warga/dashboard.blade.php ENDPATH**/ ?>