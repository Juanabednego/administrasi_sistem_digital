<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Sistem Administrasi Desa'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #3730a3;
            --primary-light: #818cf8;
            --secondary: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --sidebar-width: 265px;
            --topbar-height: 64px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f1f5f9;
            color: #1e293b;
            font-size: 14px;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(160deg, #1e1b4b 0%, #312e81 50%, #1e1b4b 100%);
            position: fixed;
            top: 0; left: 0;
            z-index: 1000;
            transition: transform .3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(79,70,229,.15);
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.08);
        }

        .sidebar-brand .brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; color: #fff;
            box-shadow: 0 4px 12px rgba(99,102,241,.4);
            flex-shrink: 0;
        }

        .sidebar-brand h6 {
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            margin: 0;
            line-height: 1.3;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,.45);
            font-size: .7rem;
        }

        .sidebar-section {
            color: rgba(255,255,255,.3);
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .1em;
            padding: 1rem 1.25rem .4rem;
            font-weight: 600;
        }

        .sidebar nav { flex: 1; padding: .5rem .75rem; overflow-y: auto; }

        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .6rem .85rem;
            border-radius: 10px;
            margin-bottom: 2px;
            font-size: .825rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: .6rem;
            transition: all .2s;
            position: relative;
        }

        .sidebar .nav-link i { font-size: 1rem; width: 20px; text-align: center; flex-shrink: 0; }

        .sidebar .nav-link:hover {
            background: rgba(255,255,255,.08);
            color: #fff;
            transform: translateX(2px);
        }

        .sidebar .nav-link.active {
            background: linear-gradient(135deg, rgba(99,102,241,.5), rgba(139,92,246,.3));
            color: #fff;
            box-shadow: 0 2px 8px rgba(99,102,241,.3);
        }

        .sidebar .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0; top: 50%;
            transform: translateY(-50%);
            width: 3px; height: 60%;
            background: #818cf8;
            border-radius: 0 3px 3px 0;
        }

        .sidebar-footer {
            padding: 1rem .75rem;
            border-top: 1px solid rgba(255,255,255,.08);
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== TOPBAR ===== */
        .topbar {
            height: var(--topbar-height);
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 1px 8px rgba(0,0,0,.04);
        }

        .topbar-title {
            font-weight: 700;
            font-size: 1rem;
            color: #1e293b;
        }

        .topbar-subtitle {
            font-size: .75rem;
            color: #94a3b8;
        }

        .topbar-actions { display: flex; align-items: center; gap: .75rem; }

        .notif-btn {
            width: 38px; height: 38px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            display: flex; align-items: center; justify-content: center;
            color: #64748b;
            cursor: pointer;
            transition: all .2s;
            position: relative;
        }

        .notif-btn:hover { background: #f8fafc; border-color: #cbd5e1; color: #4f46e5; }

        .notif-badge {
            position: absolute;
            top: -4px; right: -4px;
            width: 18px; height: 18px;
            background: var(--danger);
            border-radius: 50%;
            font-size: .6rem;
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            border: 2px solid #fff;
        }

        .user-avatar {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-weight: 700;
            font-size: .85rem;
            cursor: pointer;
        }

        /* ===== PAGE CONTENT ===== */
        .page-content { padding: 1.5rem; flex: 1; }

        .page-header {
            margin-bottom: 1.5rem;
        }

        .page-header h5 {
            font-weight: 800;
            font-size: 1.15rem;
            color: #0f172a;
            margin: 0;
        }

        .page-header p {
            color: #94a3b8;
            font-size: .8rem;
            margin: .2rem 0 0;
        }

        /* ===== CARDS ===== */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 4px 16px rgba(0,0,0,.04);
            background: #fff;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 1rem 1.25rem;
            font-weight: 700;
            font-size: .875rem;
            color: #0f172a;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            border-radius: 16px;
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
            border: none;
        }

        .stat-card .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
        }

        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1;
            margin: .5rem 0 .2rem;
        }

        .stat-card .stat-label {
            font-size: .75rem;
            font-weight: 500;
            opacity: .75;
        }

        .stat-card .stat-bg {
            position: absolute;
            right: -10px; bottom: -10px;
            font-size: 5rem;
            opacity: .06;
        }

        .stat-indigo { background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff; }
        .stat-cyan   { background: linear-gradient(135deg, #0891b2, #06b6d4); color: #fff; }
        .stat-emerald{ background: linear-gradient(135deg, #059669, #10b981); color: #fff; }
        .stat-amber  { background: linear-gradient(135deg, #d97706, #f59e0b); color: #fff; }
        .stat-violet { background: linear-gradient(135deg, #7c3aed, #8b5cf6); color: #fff; }

        .stat-card .stat-icon.bg-white-20 { background: rgba(255,255,255,.2); color: #fff; }

        /* ===== BADGES ===== */
        .badge { font-weight: 600; font-size: .7rem; padding: .35em .65em; border-radius: 6px; }
        .badge-menunggu  { background: #fef3c7; color: #92400e; }
        .badge-diproses  { background: #dbeafe; color: #1e40af; }
        .badge-disetujui { background: #d1fae5; color: #065f46; }
        .badge-ditolak   { background: #fee2e2; color: #991b1b; }
        .badge-dipinjam  { background: #ede9fe; color: #5b21b6; }
        .badge-dikembalikan { background: #d1fae5; color: #065f46; }

        /* ===== TABLES ===== */
        .table { font-size: .825rem; }
        .table thead th {
            background: #f8fafc;
            color: #64748b;
            font-weight: 600;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            border-bottom: 1px solid #e2e8f0;
            padding: .75rem 1rem;
        }
        .table tbody td { padding: .85rem 1rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
        .table tbody tr:hover td { background: #f8fafc; }
        .table tbody tr:last-child td { border-bottom: none; }

        /* ===== BUTTONS ===== */
        .btn { font-weight: 600; font-size: .8rem; border-radius: 10px; padding: .5rem 1rem; transition: all .2s; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(79,70,229,.3); }
        .btn-success { background: var(--success); border-color: var(--success); }
        .btn-success:hover { background: #059669; border-color: #059669; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(16,185,129,.3); }
        .btn-outline-primary { color: var(--primary); border-color: #e0e7ff; }
        .btn-outline-primary:hover { background: #eef2ff; color: var(--primary); border-color: #c7d2fe; }
        .btn-outline-secondary { color: #64748b; border-color: #e2e8f0; }
        .btn-outline-secondary:hover { background: #f8fafc; color: #475569; }
        .btn-outline-danger { color: var(--danger); border-color: #fee2e2; }
        .btn-outline-danger:hover { background: #fef2f2; color: var(--danger); }
        .btn-sm { padding: .35rem .75rem; font-size: .75rem; border-radius: 8px; }

        /* ===== FORMS ===== */
        .form-control, .form-select {
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: .825rem;
            padding: .55rem .85rem;
            color: #1e293b;
            transition: all .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #818cf8;
            box-shadow: 0 0 0 3px rgba(99,102,241,.1);
        }
        .form-label { font-weight: 600; font-size: .78rem; color: #475569; margin-bottom: .4rem; }

        /* ===== ALERTS ===== */
        .alert { border: none; border-radius: 12px; font-size: .825rem; font-weight: 500; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef3c7; color: #92400e; }
        .alert-info    { background: #dbeafe; color: #1e40af; }

        /* ===== PAGINATION ===== */
        .pagination .page-link { border-radius: 8px !important; margin: 0 2px; border: 1.5px solid #e2e8f0; color: #64748b; font-size: .78rem; font-weight: 600; }
        .pagination .page-item.active .page-link { background: var(--primary); border-color: var(--primary); }

        /* ===== QUICK ACTION CARDS ===== */
        .action-card {
            border-radius: 16px;
            padding: 1.25rem;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all .25s;
            border: 1.5px solid transparent;
        }
        .action-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,.1); }
        .action-card .action-icon {
            width: 52px; height: 52px;
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .action-card .action-title { font-weight: 700; font-size: .875rem; color: #0f172a; }
        .action-card .action-desc  { font-size: .75rem; color: #94a3b8; margin: 0; }

        /* ===== MOBILE ===== */
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .page-content { padding: 1rem; }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-icon"><i class="bi bi-building-fill"></i></div>
            <div>
                <h6><?php echo e(config('desa.nama_desa', 'Desa Maju')); ?></h6>
                <small><?php echo e(config('desa.kecamatan', 'Kec. Sejahtera')); ?></small>
            </div>
        </div>
    </div>

    <nav>
        <?php if(auth()->guard()->check()): ?>
            <?php if(auth()->user()->hasRole(['admin', 'kepala_desa'])): ?>
                <?php echo $__env->make('layouts.sidebar-admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php else: ?>
                <?php echo $__env->make('layouts.sidebar-warga', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php endif; ?>
        <?php endif; ?>
    </nav>

    <div class="sidebar-footer">
        <?php if(auth()->guard()->check()): ?>
        <div class="d-flex align-items-center gap-2 p-2 rounded-3" style="background:rgba(255,255,255,.06)">
            <div class="user-avatar" style="width:34px;height:34px;font-size:.75rem;border-radius:8px">
                <?php echo e(strtoupper(substr(auth()->user()->nama, 0, 1))); ?>

            </div>
            <div class="flex-grow-1 overflow-hidden">
                <div class="text-white fw-600" style="font-size:.78rem;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?php echo e(auth()->user()->nama); ?></div>
                <div style="font-size:.65rem;color:rgba(255,255,255,.4)"><?php echo e(auth()->user()->getRoleNames()->first()); ?></div>
            </div>
            <form action="<?php echo e(route('logout')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <button class="btn p-1" style="color:rgba(255,255,255,.4);font-size:.9rem" title="Keluar">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>
</div>


<div class="main-content">
    
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="notif-btn d-md-none border-0" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div>
                <div class="topbar-title"><?php echo $__env->yieldContent('page-title', 'Dashboard'); ?></div>
                <div class="topbar-subtitle"><?php echo $__env->yieldContent('page-subtitle', config('desa.nama_desa') . ' · ' . now()->isoFormat('D MMM Y')); ?></div>
            </div>
        </div>
        <div class="topbar-actions">
            <?php if(auth()->guard()->check()): ?>
            <div class="position-relative">
                <div class="notif-btn" id="notifBtn" role="button">
                    <i class="bi bi-bell fs-6"></i>
                    <?php if(auth()->user()->unreadNotifications->count() > 0): ?>
                        <div class="notif-badge"><?php echo e(auth()->user()->unreadNotifications->count()); ?></div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="dropdown">
                <div class="d-flex align-items-center gap-2" role="button" data-bs-toggle="dropdown">
                    <div class="user-avatar"><?php echo e(strtoupper(substr(auth()->user()->nama, 0, 1))); ?></div>
                    <div class="d-none d-md-block">
                        <div style="font-size:.8rem;font-weight:700;color:#0f172a"><?php echo e(Str::words(auth()->user()->nama, 2, '')); ?></div>
                        <div style="font-size:.7rem;color:#94a3b8"><?php echo e(auth()->user()->getRoleNames()->first()); ?></div>
                    </div>
                    <i class="bi bi-chevron-down text-muted d-none d-md-block" style="font-size:.7rem"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" style="min-width:200px">
                    <li class="px-3 py-2">
                        <div style="font-size:.8rem;font-weight:700"><?php echo e(auth()->user()->nama); ?></div>
                        <div style="font-size:.72rem;color:#94a3b8">NIK: <?php echo e(auth()->user()->nik); ?></div>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <form action="<?php echo e(route('logout')); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button class="dropdown-item text-danger d-flex align-items-center gap-2" style="font-size:.825rem">
                                <i class="bi bi-box-arrow-right"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="page-content">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <span><?php echo e(session('success')); ?></span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-3" role="alert">
                <i class="bi bi-exclamation-circle-fill"></i>
                <span><?php echo e(session('error')); ?></span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\sistem-desa\resources\views/layouts/app.blade.php ENDPATH**/ ?>