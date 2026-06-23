<?php $title = 'Laporan Penjualan'; require_once 'app/views/layouts/header.php'; ?>

<!-- Filter -->
<div class="card mb-3" id="filter-card">
    <div class="card-header bg-secondary text-white">
        <i class="fas fa-filter me-2"></i>Filter Laporan
    </div>
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3">
            <input type="hidden" name="c" value="manager">
            <input type="hidden" name="a" value="laporan">
            <input type="hidden" name="tab" value="<?= htmlspecialchars($tab) ?>">
            <div class="col-md-3">
                <label class="form-label fw-semibold">Dari Tanggal</label>
                <input type="date" name="dari" class="form-control" value="<?= $filter_dari ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Sampai Tanggal</label>
                <input type="date" name="sampai" class="form-control" value="<?= $filter_sampai ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Sales</label>
                <select name="sales_id" class="form-select">
                    <option value="">-- Semua Sales --</option>
                    <?php foreach ($salesList as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= $filter_sales == $s['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($s['nama']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-secondary w-100">
                    <i class="fas fa-search me-1"></i>Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<?php
$totalFiltered = array_sum(array_column($orders, 'total_harga'));
$orderSelesai  = count(array_filter($orders, function ($o) {
    return $o['status'] === 'selesai';
}));
?>
<div class="row g-2 mb-3" id="summary-cards">
    <div class="col-md-4">
        <div class="card bg-primary text-white text-center p-3">
            <div class="small opacity-75">Total Order</div>
            <div class="fs-3 fw-bold"><?= count($orders) ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white text-center p-3">
            <div class="small opacity-75">Order Selesai</div>
            <div class="fs-3 fw-bold"><?= $orderSelesai ?></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-warning text-dark text-center p-3">
            <div class="small opacity-75">Total Nilai</div>
            <div class="fw-bold">Rp <?= number_format($totalFiltered, 0, ',', '.') ?></div>
        </div>
    </div>
</div>

<!-- Tabs -->
<div class="card">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
        <ul class="nav nav-tabs card-header-tabs" id="laporanTab">
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'order'  ? 'active text-dark' : 'text-white' ?>"
                   href="index.php?c=<?= $current_controller ?>&a=laporan&dari=<?= $filter_dari ?>&sampai=<?= $filter_sampai ?>&sales_id=<?= $filter_sales ?>&tab=order">
                    <i class="fas fa-list me-1"></i>Per Order
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'sales'  ? 'active text-dark' : 'text-white' ?>"
                   href="index.php?c=<?= $current_controller ?>&a=laporan&dari=<?= $filter_dari ?>&sampai=<?= $filter_sampai ?>&sales_id=<?= $filter_sales ?>&tab=sales">
                    <i class="fas fa-user-tie me-1"></i>Per Sales
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $tab == 'produk' ? 'active text-dark' : 'text-white' ?>"
                   href="index.php?c=<?= $current_controller ?>&a=laporan&dari=<?= $filter_dari ?>&sampai=<?= $filter_sampai ?>&sales_id=<?= $filter_sales ?>&tab=produk">
                    <i class="fas fa-box me-1"></i>Per Produk
                </a>
            </li>
        </ul>
        <button onclick="window.print()" class="btn btn-sm btn-light ms-2" id="btn-print">
            <i class="fas fa-print me-1"></i>Print PDF
        </button>
    </div>

    <div class="card-body p-0">

        <!-- TAB: Per Order -->
        <?php if ($tab == 'order'): ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Order</th><th>Sales</th><th>Pelanggan</th>
                    <th>Total</th><th>Status</th><th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $o): ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($o['no_order']) ?></td>
                <td><?= htmlspecialchars($o['sales']) ?></td>
                <td><?= htmlspecialchars($o['pelanggan']) ?></td>
                <td>Rp <?= number_format($o['total_harga'],0,',','.') ?></td>
                <td><span class="badge badge-status-<?= $o['status'] ?>"><?= ucfirst($o['status']) ?></span></td>
                <td><?= date('d M Y', strtotime($o['tanggal_order'])) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($orders)): ?>
            <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada data.</td></tr>
            <?php endif; ?>
            </tbody>
            <?php if (!empty($orders)): ?>
            <tfoot class="table-warning">
                <tr>
                    <td colspan="3" class="text-end fw-bold">TOTAL</td>
                    <td class="fw-bold">Rp <?= number_format($totalFiltered,0,',','.') ?></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
        </div>

        <!-- TAB: Per Sales -->
        <?php elseif ($tab == 'sales'): ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Sales</th><th>Total Order</th><th>Order Selesai</th><th>Total Nilai</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($perSales as $s): ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($s['sales']) ?></td>
                <td><?= $s['total_order'] ?></td>
                <td><?= $s['order_selesai'] ?></td>
                <td>Rp <?= number_format($s['total_nilai'],0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($perSales)): ?>
            <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data.</td></tr>
            <?php endif; ?>
            </tbody>
            <?php if (!empty($perSales)): ?>
            <tfoot class="table-warning">
                <tr>
                    <td class="fw-bold">TOTAL</td>
                    <td class="fw-bold"><?= array_sum(array_column($perSales,'total_order')) ?></td>
                    <td class="fw-bold"><?= array_sum(array_column($perSales,'order_selesai')) ?></td>
                    <td class="fw-bold">Rp <?= number_format(array_sum(array_column($perSales,'total_nilai')),0,',','.') ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
        </div>

        <!-- TAB: Per Produk -->
        <?php elseif ($tab == 'produk'): ?>
        <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th><th>Produk</th><th>Total Qty</th>
                    <th>Jumlah Order</th><th>Total Nilai</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach (($perProduk ?? []) as $p): ?>
            <tr>
                <td class="fw-semibold"><?= htmlspecialchars($p['kode_produk']) ?></td>
                <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                <td><?= $p['total_qty'] ?></td>
                <td><?= $p['total_order'] ?></td>
                <td>Rp <?= number_format($p['total_nilai'],0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($perProduk)): ?>
            <tr><td colspan="5" class="text-center text-muted py-3">Tidak ada data.</td></tr>
            <?php endif; ?>
            </tbody>
            <?php if (!empty($perProduk)): ?>
            <tfoot class="table-warning">
                <tr>
                    <td colspan="2" class="fw-bold">TOTAL</td>
                    <td class="fw-bold"><?= array_sum(array_column($perProduk,'total_qty')) ?></td>
                    <td></td>
                    <td class="fw-bold">Rp <?= number_format(array_sum(array_column($perProduk,'total_nilai')),0,',','.') ?></td>
                </tr>
            </tfoot>
            <?php endif; ?>
        </table>
        </div>
        <?php endif; ?>

    </div>
</div>

<style>
@media print {
    .sidebar, .topbar, nav, .navbar, header,
    #filter-card, #summary-cards, #btn-print,
    .nav-tabs, ul.nav {
        display: none !important;
    }
    .card-header {
        background: #fff !important;
        color: #000 !important;
        border-bottom: 2px solid #000;
    }
    .main-content {
        margin-left: 0 !important;
        width: 100% !important;
    }
    @page { margin: 1cm; }
}
</style>

<?php require_once 'app/views/layouts/footer.php'; ?>