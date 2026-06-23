<?php $title = 'Dashboard Manager'; require_once 'app/views/layouts/header.php'; ?>

<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#e65100,#ef6c00)">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Semua Order</div>
                    <div class="fs-2 fw-bold"><?= $totalOrder ?></div>
                </div>
                <i class="fas fa-file-invoice fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card" style="background:linear-gradient(135deg,#1b5e20,#2e7d32)">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Revenue (Selesai)</div>
                    <div class="fs-4 fw-bold">Rp <?= number_format($totalRevenue,0,',','.') ?></div>
                </div>
                <i class="fas fa-chart-line fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-trophy me-2"></i>Top Sales Performance</span>
        <a href="index.php?c=manager&a=laporan" class="btn btn-sm btn-light">
            <i class="fas fa-chart-bar me-1"></i>Lihat Laporan Lengkap
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Rank</th><th>Nama Sales</th><th>Total Order</th><th>Total Revenue</th></tr>
            </thead>
            <tbody>
            <?php foreach ($topSales as $i => $s): ?>
            <tr>
                <td>
                    <?php if ($i === 0): ?><span class="badge bg-warning text-dark">🥇 1</span>
                    <?php elseif ($i === 1): ?><span class="badge bg-secondary">🥈 2</span>
                    <?php elseif ($i === 2): ?><span class="badge" style="background:#cd7f32">🥉 3</span>
                    <?php else: ?><?= $i+1 ?>
                    <?php endif; ?>
                </td>
                <td class="fw-semibold"><?= htmlspecialchars($s['nama']) ?></td>
                <td><?= $s['total_order'] ?? 0 ?></td>
                <td class="text-success fw-semibold">Rp <?= number_format($s['total_revenue'] ?? 0,0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($topSales)): ?>
            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
        </div>
    </div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
