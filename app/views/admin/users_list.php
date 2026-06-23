<?php $title = 'Manajemen Pengguna'; require_once 'app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header bg-dark text-white">
        <i class="fas fa-user-cog me-2"></i>Daftar Pengguna Sistem
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nama</th><th>Username</th><th>Role</th><th>Terdaftar</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $i => $u): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($u['nama']) ?></td>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td>
                    <?php
                    $roleBadge = ['admin'=>'bg-danger','sales'=>'bg-primary','manager'=>'bg-success'];
                    ?>
                    <span class="badge <?= $roleBadge[$u['role']] ?? 'bg-secondary' ?> text-uppercase">
                        <?= $u['role'] ?>
                    </span>
                </td>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
