<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Sistem Sales Order - PT Maju Jaya' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar {
            width: 250px; min-height: 100vh; background: #1a237e;
            color: #fff; position: fixed; top: 0; left: 0; z-index: 100;
        }
        .sidebar .brand {
            padding: 20px 15px; border-bottom: 1px solid rgba(255,255,255,0.15);
            font-weight: 700; font-size: 1rem; color: #fff; text-decoration: none;
        }
        .brand-name{
        font-style: italic;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #ffffff;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.3);
        }
        .logo-mj{
       width:55px;
       height:55px;
       margin:auto;
       border-radius:12px;
       background:linear-gradient(135deg,#4facfe,#00f2fe);
       color:white;
       font-size:24px;
       font-weight:bold;
       display:flex;
       align-items:center;
       justify-content:center;
       box-shadow:0 4px 12px rgba(0,0,0,.2);
        }
        .company-name{
       margin-top:8px;
       font-style:italic;
       font-weight:700;
       letter-spacing:2px;
       text-align:center;
       color:white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8); padding: 10px 20px; display: flex;
            align-items: center; gap: 10px; border-radius: 0;
            transition: background 0.2s;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.15); color: #fff;
        }
        .sidebar .nav-section {
            padding: 8px 20px; font-size: 0.7rem; text-transform: uppercase;
            letter-spacing: 1px; color: rgba(255,255,255,0.4); margin-top: 10px;
        }
        .main-content { margin-left: 250px; padding: 20px; }
        .topbar {
            background: #fff; border-radius: 10px; padding: 12px 20px;
            margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            display: flex; justify-content: space-between; align-items: center;
        }
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.06); }
        .card-header { border-radius: 12px 12px 0 0 !important; font-weight: 600; }
        .stat-card { border-radius: 12px; color: #fff; padding: 20px; }
        .badge-status-draft      { background: #6c757d; }
        .badge-status-dikirim    { background: #0d6efd; }
        .badge-status-selesai    { background: #198754; }
        .badge-status-dibatalkan { background: #dc3545; }
        .table th { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.5px; }

        /* Dropdown profil */
        .profile-dropdown { position: relative; }
        .profile-dropdown .dropdown-menu {
            right: 0; left: auto; min-width: 180px;
            border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            border-radius: 10px; padding: 8px 0;
        }
        .profile-dropdown .dropdown-item {
            padding: 10px 16px; font-size: 0.9rem; display: flex;
            align-items: center; gap: 8px;
        }
        .profile-dropdown .dropdown-item:hover { background: #f0f2f5; }
        .profile-dropdown .dropdown-item.text-danger:hover { background: #fff5f5; }
        .profile-btn {
            background: none; border: none; cursor: pointer;
            display: flex; align-items: center; gap: 8px; padding: 6px 10px;
            border-radius: 8px; transition: background 0.2s;
        }
        .profile-btn:hover { background: #f0f2f5; }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="brand text-center">
    <div class="logo-mj">MJ</div>
    <div class="company-name">PT MAJU JAYA</div>
    </div>

    <?php $role = $_SESSION['user']['role']; ?>

    <div class="nav-section">Menu</div>

    <?php if ($role === 'admin'): ?>
    <a href="index.php?c=admin&a=dashboard" class="nav-link <?= (($_GET['c']??'')=='admin'&&($_GET['a']??'')=='dashboard')?'active':'' ?>">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <div class="nav-section">Master Data</div>
    <a href="index.php?c=produk&a=index" class="nav-link <?= ($_GET['c']??'')==='produk'?'active':'' ?>">
        <i class="fas fa-box"></i> Produk
    </a>
    <a href="index.php?c=pelanggan&a=index" class="nav-link <?= ($_GET['c']??'')==='pelanggan'?'active':'' ?>">
        <i class="fas fa-users"></i> Pelanggan
    </a>
    <div class="nav-section">Transaksi</div>
    <a href="index.php?c=order&a=index" class="nav-link <?= ($_GET['c']??'')==='order'?'active':'' ?>">
        <i class="fas fa-file-invoice"></i> Semua Order
    </a>
    <div class="nav-section">Laporan</div>
    <a href="index.php?c=admin&a=laporan" class="nav-link <?= ($_GET['a']??'')==='laporan'?'active':'' ?>">
    <i class="fas fa-chart-bar"></i> Laporan Penjualan
    </a>

    <?php elseif ($role === 'sales'): ?>
    <a href="index.php?c=sales&a=dashboard" class="nav-link <?= ($_GET['c']??'')==='sales'?'active':'' ?>">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <div class="nav-section">Transaksi</div>
    <a href="index.php?c=order&a=index" class="nav-link <?= ($_GET['c']??'')==='order'&&($_GET['a']??'')==='index'?'active':'' ?>">
        <i class="fas fa-list"></i> My Orders
    </a>
    <a href="index.php?c=order&a=create" class="nav-link <?= ($_GET['a']??'')==='create'?'active':'' ?>">
        <i class="fas fa-plus-circle"></i> Buat Order
    </a>

    <?php elseif ($role === 'manager'): ?>
    <a href="index.php?c=manager&a=dashboard" class="nav-link <?= ($_GET['a']??'')==='dashboard'?'active':'' ?>">
        <i class="fas fa-tachometer-alt"></i> Dashboard
    </a>
    <div class="nav-section">Laporan</div>
    <a href="index.php?c=manager&a=laporan" class="nav-link <?= ($_GET['a']??'')==='laporan'?'active':'' ?>">
        <i class="fas fa-chart-bar"></i> Laporan Penjualan
    </a>
    <?php endif; ?>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Top Bar -->
    <div class="topbar">
        <div>
            <span class="fw-semibold"><?= $title ?? 'Dashboard' ?></span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Dropdown Profil + Logout -->
            <div class="profile-dropdown dropdown">
                <button class="profile-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-user-circle text-primary fs-5"></i>
                    <span class="fw-semibold"><?= htmlspecialchars($_SESSION['user']['nama']) ?></span>
                    <span class="badge bg-primary text-uppercase"><?= $_SESSION['user']['role'] ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <span class="dropdown-item-text text-muted small px-3 pb-1">
                            Masuk sebagai <strong><?= $_SESSION['user']['role'] ?></strong>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li>
                        <a href="#"
                        class="dropdown-item text-danger"
                        onclick="logoutConfirm()">
                        <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i><?= $_SESSION['success'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['success']); endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i><?= $_SESSION['error'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['error']); endif; ?>
