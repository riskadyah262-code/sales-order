<?php $title = 'Dashboard Admin'; require_once 'app/views/layouts/header.php'; ?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#1a237e,#3949ab)">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Produk</div>
                    <div class="fs-2 fw-bold"><?= $totalProduk ?></div>
                </div>
                <i class="fas fa-box fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#00695c,#00897b)">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Pelanggan</div>
                    <div class="fs-2 fw-bold"><?= $totalPelanggan ?></div>
                </div>
                <i class="fas fa-users fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#e65100,#ef6c00)">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Order</div>
                    <div class="fs-2 fw-bold"><?= $totalOrder ?></div>
                </div>
                <i class="fas fa-file-invoice fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#4a148c,#6a1b9a)">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Revenue (Selesai)</div>
                    <div class="fs-5 fw-bold">Rp <?= number_format($totalRevenue,0,',','.') ?></div>
                </div>
                <i class="fas fa-chart-line fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-clock me-2"></i>Order Terbaru</span>
        <a href="index.php?c=order&a=index" class="btn btn-sm btn-light">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Order</th><th>Sales</th><th>Pelanggan</th>
                    <th>Total</th><th>Status</th><th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($recentOrders as $o): ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($o['no_order']) ?></td>
                <td><?= htmlspecialchars($o['sales']) ?></td>
                <td><?= htmlspecialchars($o['pelanggan']) ?></td>
                <td>Rp <?= number_format($o['total_harga'],0,',','.') ?></td>
                <td><span class="badge badge-status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                <td><?= $o['tanggal_order'] ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($recentOrders)): ?>
            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada order.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
