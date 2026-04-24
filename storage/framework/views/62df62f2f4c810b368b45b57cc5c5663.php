<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', config('desa.nama_desa')); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #4f46e5; --primary-dark: #3730a3; }
        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; color: #1e293b; font-size: 14px; }

        /* NAVBAR */
        .navbar {
            background: rgba(255,255,255,.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 0;
        }
        .navbar-brand { font-weight: 800; color: #0f172a !important; font-size: .95rem; }
        .navbar-brand .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 10px;
            display: inline-flex; align-items: center; justify-content: center;
            color: #fff; font-size: .9rem;
        }
        .nav-link { color: #64748b !important; font-weight: 600; font-size: .825rem; padding: .4rem .75rem !important; border-radius: 8px; transition: all .2s; }
        .nav-link:hover { color: var(--primary) !important; background: #eef2ff; }
        .btn-nav-login { border: 1.5px solid #e2e8f0; border-radius: 10px; color: #475569 !important; font-weight: 700; font-size: .8rem; padding: .4rem 1rem !important; }
        .btn-nav-login:hover { background: #f8fafc; }
        .btn-nav-register { background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 10px; color: #fff !important; font-weight: 700; font-size: .8rem; padding: .4rem 1rem !important; box-shadow: 0 2px 8px rgba(79,70,229,.3); }
        .btn-nav-register:hover { opacity: .9; color: #fff !important; }
        .btn-nav-dashboard { background: linear-gradient(135deg, #4f46e5, #7c3aed); border-radius: 10px; color: #fff !important; font-weight: 700; font-size: .8rem; padding: .4rem 1rem !important; }

        /* FOOTER */
        footer { background: #0f172a; color: rgba(255,255,255,.5); padding: 2rem 0; font-size: .8rem; }
        footer a { color: rgba(255,255,255,.4); text-decoration: none; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?php echo e(route('home')); ?>">
                <div class="brand-icon"><i class="bi bi-building-fill"></i></div>
                <div>
                    <div><?php echo e(config('desa.nama_desa')); ?></div>
                    <div style="font-size:.65rem;color:#94a3b8;font-weight:500"><?php echo e(config('desa.kecamatan')); ?></div>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('home')); ?>">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('pengumuman')); ?>">Pengumuman</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?php echo e(route('katalog.aset')); ?>">Katalog Alat</a></li>
                </ul>
                <ul class="navbar-nav gap-2 align-items-center">
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <a class="nav-link btn-nav-dashboard" href="<?php echo e(auth()->user()->hasRole(['admin','kepala_desa']) ? route('admin.dashboard') : route('warga.dashboard')); ?>">
                                <i class="bi bi-grid me-1"></i>Dashboard
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link btn-nav-login" href="<?php echo e(route('login')); ?>">Masuk</a></li>
                        <li class="nav-item"><a class="nav-link btn-nav-register" href="<?php echo e(route('register')); ?>">Daftar</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>

    <footer>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <div style="width:28px;height:28px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.75rem">
                            <i class="bi bi-building-fill"></i>
                        </div>
                        <span style="color:rgba(255,255,255,.7);font-weight:700;font-size:.85rem"><?php echo e(config('desa.nama_desa')); ?></span>
                    </div>
                    <div><?php echo e(config('desa.alamat_kantor')); ?> · <?php echo e(config('desa.kecamatan')); ?></div>
                </div>
                <div class="col-md-6 text-md-end mt-3 mt-md-0">
                    <div>© Sistem Administrasi Digital.</div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\sistem-desa\resources\views/layouts/public.blade.php ENDPATH**/ ?>