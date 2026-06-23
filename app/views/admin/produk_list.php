<?php $title = 'Manajemen Produk'; require_once 'app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-box me-2"></i>Daftar Produk</span>
        <a href="index.php?c=produk&a=create" class="btn btn-sm btn-light">
            <i class="fas fa-plus me-1"></i>Tambah Produk
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Kode</th><th>Nama Produk</th>
                    <th>Harga</th><th>Stok</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($produk as $i => $p): ?>
            <tr>
                <td><?= $i+1 ?></td>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($p['kode_produk']) ?></span></td>
                <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                <td>Rp <?= number_format($p['harga'],0,',','.') ?></td>
                <td>
                    <?php $stok = (int)$p['stok']; ?>
                    <span class="badge <?= $stok <= 5 ? 'bg-danger' : ($stok <= 10 ? 'bg-warning text-dark' : 'bg-success') ?>">
                        <?= $stok ?>
                    </span>
                </td>
                <td>
                    <a href="index.php?c=produk&a=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i>
                    </a>
                    <a href="index.php?c=produk&a=delete&id=<?= $p['id'] ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Hapus produk ini?')">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($produk)): ?>
            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada produk.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
