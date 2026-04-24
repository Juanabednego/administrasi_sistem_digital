<?php $__env->startSection('title', 'Detail Peminjaman'); ?>
<?php $__env->startSection('content'); ?>
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?php echo e(route('admin.peminjaman.index')); ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h5 class="fw-bold mb-0">Detail Peminjaman</h5>
    <span class="badge bg-<?php echo e($peminjaman->badge_status); ?> ms-2"><?php echo e(\App\Models\Peminjaman::STATUS[$peminjaman->status]); ?></span>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Informasi Peminjaman</h6></div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="text-muted small">Aset Dipinjam</div>
                        <div class="fw-semibold"><?php echo e($peminjaman->aset->nama); ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Jumlah</div>
                        <div class="fw-semibold"><?php echo e($peminjaman->jumlah_pinjam); ?> <?php echo e($peminjaman->aset->satuan); ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Tanggal Mulai</div>
                        <div><?php echo e($peminjaman->tanggal_mulai->isoFormat('D MMMM Y')); ?></div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted small">Tanggal Selesai</div>
                        <div><?php echo e($peminjaman->tanggal_selesai->isoFormat('D MMMM Y')); ?></div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted small">Keperluan</div>
                        <div><?php echo e($peminjaman->keperluan); ?></div>
                    </div>
                    <?php if($peminjaman->catatan_admin): ?>
                    <div class="col-12">
                        <div class="text-muted small">Catatan Admin</div>
                        <div class="alert alert-warning mb-0 py-2"><?php echo e($peminjaman->catatan_admin); ?></div>
                    </div>
                    <?php endif; ?>
                    <?php if($peminjaman->dikembalikan_at): ?>
                    <div class="col-md-6">
                        <div class="text-muted small">Dikembalikan Pada</div>
                        <div><?php echo e($peminjaman->dikembalikan_at->isoFormat('D MMMM Y, HH:mm')); ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Data Peminjam</h6></div>
            <div class="card-body">
                <div class="mb-2">
                    <div class="text-muted small">Nama</div>
                    <div class="fw-semibold"><?php echo e($peminjaman->user->nama); ?></div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">NIK</div>
                    <div><?php echo e($peminjaman->user->nik); ?></div>
                </div>
                <div class="mb-2">
                    <div class="text-muted small">No. HP</div>
                    <div><?php echo e($peminjaman->user->no_hp ?? '-'); ?></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-semibold">Tindakan</h6></div>
            <div class="card-body d-grid gap-2">
                <?php if($peminjaman->status === 'menunggu'): ?>
                    <form action="<?php echo e(route('admin.peminjaman.approve', $peminjaman)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-success w-100" onclick="return confirm('Setujui peminjaman ini?')">
                            <i class="bi bi-check-circle me-2"></i>Setujui
                        </button>
                    </form>
                    <button class="btn btn-outline-danger" data-bs-toggle="collapse" data-bs-target="#rejectForm">
                        <i class="bi bi-x-circle me-2"></i>Tolak
                    </button>
                    <div class="collapse" id="rejectForm">
                        <form action="<?php echo e(route('admin.peminjaman.reject', $peminjaman)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <textarea name="catatan_admin" class="form-control mb-2" rows="3"
                                placeholder="Alasan penolakan (wajib)" required></textarea>
                            <button class="btn btn-danger w-100 btn-sm">Konfirmasi Tolak</button>
                        </form>
                    </div>
                <?php elseif($peminjaman->status === 'disetujui'): ?>
                    <form action="<?php echo e(route('admin.peminjaman.kembali', $peminjaman)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button class="btn btn-primary w-100" onclick="return confirm('Konfirmasi aset telah dikembalikan?')">
                            <i class="bi bi-arrow-return-left me-2"></i>Konfirmasi Dikembalikan
                        </button>
                    </form>
                <?php else: ?>
                    <div class="text-center text-muted small py-2">Tidak ada tindakan tersedia</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-desa\resources\views/admin/peminjaman/show.blade.php ENDPATH**/ ?>