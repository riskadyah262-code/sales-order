<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Sales Order</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #fff; border-radius: 16px; padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        .login-card .logo { text-align: center; margin-bottom: 25px; }
        .login-card .logo i { font-size: 3rem; color: #1a237e; }
        .login-card h4 { font-weight: 700; color: #1a237e; text-align: center; margin-bottom: 5px; }
        .login-card p { text-align: center; color: #888; font-size: 0.9rem; margin-bottom: 25px; }
        .form-control:focus { border-color: #1a237e; box-shadow: 0 0 0 0.2rem rgba(26,35,126,0.2); }
        .btn-login { background: #1a237e; color: #fff; border: none; padding: 12px; font-weight: 600; border-radius: 8px; }
        .btn-login:hover { background: #0d47a1; color: #fff; }
        .info-box { background: #e8eaf6; border-radius: 8px; padding: 12px; font-size: 0.82rem; color: #3949ab; margin-top: 20px; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="logo text-center" style="width: 100%; margin-bottom: 20px;">
    <div style="display: inline-block; background: #00d2ff; color: white; font-weight: bold; font-size: 24px; padding: 10px 15px; border-radius: 12px;">
        MJ
    </div>
</div>
    <h4>Halo, Selamat Datang 👋</h4>
<p><strong>PT Maju Jaya</strong> · Platform Distribusi Alat Elektronik</p>

    <?php if (isset($_SESSION['error'])): ?>
    <div class="alert alert-danger py-2 small">
        <i class="fas fa-exclamation-circle me-1"></i><?= $_SESSION['error'] ?>
    </div>
    <?php unset($_SESSION['error']); endif; ?>

    <form method="POST" action="index.php?c=auth&a=login">
        <div class="mb-3">
            <label class="form-label fw-semibold">Username</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-user"></i></span>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
            </div>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
        </div>
        <button type="submit" class="btn btn-login w-100">
            <i class="fas fa-sign-in-alt me-2"></i>Login
        </button>
    </form>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
