<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Traffic Hub</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-bg: #1e2d4d;
            --sidebar-active: #0d6efd;
            --main-bg: #f8f9fa;
            --text-muted: #6c757d;
            --header-height: 60px;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--main-bg);
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            height: 100vh;
            background-color: var(--sidebar-bg);
            position: fixed;
            left: 0;
            top: 0;
            color: white;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 1.25rem;
            font-weight: 700;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 12px 20px;
            display: flex;
            align-items: center;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 4px solid transparent;
        }

        .nav-link:hover {
            color: white;
            background-color: rgba(255,255,255,0.05);
        }

        .nav-link.active {
            color: white;
            background-color: var(--sidebar-active);
            border-left-color: white;
        }

        .nav-link i {
            width: 20px;
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .nav-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: rgba(255,255,255,0.4);
            padding: 20px 20px 8px;
            letter-spacing: 1px;
        }

        /* Top Header */
        .header {
            height: var(--header-height);
            background: white;
            position: fixed;
            top: 0;
            right: 0;
            left: 240px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            z-index: 999;
        }

        .header-icons {
            display: flex;
            gap: 20px;
            color: var(--sidebar-bg);
            font-size: 1.2rem;
        }

        /* Content Area */
        .main-content {
            margin-left: 240px;
            margin-top: var(--header-height);
            padding: 40px;
        }

        /* Card & Table Styling */
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .btn-generate {
            background-color: #0d6efd;
            border: none;
            padding: 8px 20px;
            font-weight: 600;
            border-radius: 6px;
        }

        .table th {
            color: var(--text-muted);
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            border-bottom: 2px solid #f0f0f0;
            padding: 15px;
        }

        .table td {
            padding: 15px;
            vertical-align: middle;
            color: #444;
            font-size: 0.95rem;
        }

        .api-key-box {
            background: #f1f3f5;
            padding: 4px 12px;
            border-radius: 4px;
            font-family: monospace;
            font-size: 0.9rem;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .status-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-weight: 600;
        }

        .dot {
            height: 10px;
            width: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .dot-active { background-color: #28a745; }
        .dot-inactive { background-color: #dc3545; }

        .btn-action {
            background: #f1f3f5;
            border: none;
            padding: 5px 10px;
            border-radius: 4px;
            color: #495057;
            transition: all 0.2s;
        }

        .btn-action:hover {
            background: #e9ecef;
            color: #000;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fa-solid fa-traffic-light me-2"></i> Traffic Hub
        </div>
        
        <div class="nav flex-column mt-3">
            <!-- User Section -->
            <div class="nav-section-title">Mon Compte</div>
            <a href="<?php echo e(route('traffic_hub.dashboard')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.dashboard') ? 'active' : ''); ?>">
                <i class="fa-solid fa-key"></i> API Keys
            </a>
            <a href="<?php echo e(route('traffic_hub.profile')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.profile') ? 'active' : ''); ?>">
                <i class="fa-solid fa-user"></i> Profil
            </a>
            <a href="<?php echo e(route('traffic_hub.signals')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.signals') ? 'active' : ''); ?>">
                <i class="fa-solid fa-bullhorn"></i> Signalements
            </a>
            <a href="<?php echo e(route('traffic_hub.docs')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.docs') ? 'active' : ''); ?>">
                <i class="fa-solid fa-file-lines"></i> Documentation
            </a>
            
            <!-- Admin Section - Only show for admin users -->
            <?php if(auth()->guard()->check()): ?>
            <?php if(Auth::user()->role === 'admin'): ?>
            <div class="nav-section-title">Administration</div>
            <a href="<?php echo e(route('traffic_hub.admin')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.admin') ? 'active' : ''); ?>">
                <i class="fa-solid fa-gears"></i> Panneau Admin
            </a>
            <a href="<?php echo e(route('traffic_hub.admin.users')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.admin.users*') ? 'active' : ''); ?>">
                <i class="fa-solid fa-users"></i> Utilisateurs
            </a>
            <a href="<?php echo e(route('traffic_hub.admin.api_keys')); ?>" class="nav-link <?php echo e(request()->routeIs('traffic_hub.admin.api_keys') ? 'active' : ''); ?>">
                <i class="fa-solid fa-key"></i> Historique API Keys
            </a>
            <?php endif; ?>
            <?php endif; ?>
            
            <!-- Logout -->
            <?php if(auth()->guard()->check()): ?>
            <div class="mt-auto pt-3 border-top border-secondary">
                <div class="px-3 py-2 text-white-50 small">
                    <i class="fa-solid fa-user me-1"></i> <?php echo e(Auth::user()->name); ?>

                    <span class="badge bg-<?php echo e(Auth::user()->role === 'admin' ? 'danger' : 'secondary'); ?> ms-1"><?php echo e(Auth::user()->role); ?></span>
                </div>
                <form action="<?php echo e(route('logout')); ?>" method="POST" id="logout-form">
                    <?php echo csrf_field(); ?>
                    <a href="#" class="nav-link text-danger" onclick="document.getElementById('logout-form').submit()">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </a>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Header -->
    <div class="header">
        <div class="header-icons">
            <i class="fa-solid fa-bell"></i>
            <i class="fa-solid fa-gear"></i>
            <i class="fa-solid fa-bars"></i>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php /**PATH C:\laragon\www\traffic\resources\views/layouts/traffic_hub.blade.php ENDPATH**/ ?>