<div class="sidebar-section">Utama</div>
<a href="<?php echo e(route('warga.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('warga.dashboard') ? 'active' : ''); ?>">
    <i class="bi bi-house-fill"></i> Dashboard
</a>

<div class="sidebar-section">Layanan Surat</div>
<a href="<?php echo e(route('warga.pengajuan.index')); ?>" class="nav-link <?php echo e(request()->routeIs('warga.pengajuan.index') ? 'active' : ''); ?>">
    <i class="bi bi-file-earmark-text-fill"></i> Pengajuan Saya
</a>
<a href="<?php echo e(route('warga.pengajuan.create')); ?>" class="nav-link <?php echo e(request()->routeIs('warga.pengajuan.create') ? 'active' : ''); ?>">
    <i class="bi bi-plus-circle-fill"></i> Ajukan Surat Baru
</a>

<div class="sidebar-section">Peminjaman Alat</div>
<a href="<?php echo e(route('warga.peminjaman.index')); ?>" class="nav-link <?php echo e(request()->routeIs('warga.peminjaman.index') ? 'active' : ''); ?>">
    <i class="bi bi-box-seam-fill"></i> Peminjaman Saya
</a>
<a href="<?php echo e(route('warga.peminjaman.create')); ?>" class="nav-link <?php echo e(request()->routeIs('warga.peminjaman.create') ? 'active' : ''); ?>">
    <i class="bi bi-plus-circle-fill"></i> Pinjam Alat
</a>

<div class="sidebar-section">Informasi</div>
<a href="<?php echo e(route('home')); ?>" class="nav-link" target="_blank">
    <i class="bi bi-globe2"></i> Website Desa
</a>
<?php /**PATH C:\laragon\www\sistem-desa\resources\views/layouts/sidebar-warga.blade.php ENDPATH**/ ?>