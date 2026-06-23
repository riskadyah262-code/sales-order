<?php $title = 'Daftar Sales Order'; require_once 'app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice me-2"></i>Daftar Sales Order</span>
        <?php if ($_SESSION['user']['role'] !== 'manager'): ?>
        <a href="index.php?c=order&a=create" class="btn btn-sm btn-light">
            <i class="fas fa-plus me-1"></i>Buat Order
        </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Order</th>
                    <?php if ($_SESSION['user']['role'] === 'admin'): ?><th>Sales</th><?php endif; ?>
                    <th>Pelanggan</th><th>Total</th><th>Status</th><th>Tanggal</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($o['no_order']) ?></td>
                <?php if ($_SESSION['user']['role'] === 'admin'): ?>
                <td><?= htmlspecialchars($o['nama_sales']) ?></td>
                <?php endif; ?>
                <td><?= htmlspecialchars($o['nama_pelanggan']) ?></td>
                <td>Rp <?= number_format($o['total_harga'],0,',','.') ?></td>
                <td><span class="badge badge-status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                <td><?= $o['tanggal_order'] ?></td>
                <td>
                    <a href="index.php?c=order&a=detail&id=<?= $o['id'] ?>" class="btn btn-sm btn-info text-white">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada order.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
