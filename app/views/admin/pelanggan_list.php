<?php $title = 'Manajemen Pelanggan'; require_once 'app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-users me-2"></i>Daftar Pelanggan</span>
        <a href="index.php?c=pelanggan&a=create" class="btn btn-sm btn-light">
            <i class="fas fa-plus me-1"></i>Tambah Pelanggan
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Nama</th><th>Alamat</th><th>No. Telepon</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($pelanggan as $i => $p): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td class="fw-semibold"><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= htmlspecialchars($p['alamat']) ?></td>
                <td><?= htmlspecialchars($p['no_telepon']) ?></td>
                <td>
                    <a href="index.php?c=pelanggan&a=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="index.php?c=pelanggan&a=delete&id=<?= $p['id'] ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Hapus pelanggan ini?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($pelanggan)): ?>
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada pelanggan.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
