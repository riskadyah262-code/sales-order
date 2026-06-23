<?php $title = 'Detail Order: '.$order['no_order']; require_once 'app/views/layouts/header.php'; ?>

<div class="row">
<div class="col-md-8">
<div class="card mb-3">
    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <span><i class="fas fa-file-invoice me-2"></i>Detail Sales Order</span>
        <span class="badge bg-white text-dark badge-status-<?= $order['status'] ?>">
            <?= strtoupper($order['status']) ?>
        </span>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr><td class="text-muted">No. Order</td><td class="fw-bold"><?= htmlspecialchars($order['no_order']) ?></td></tr>
                    <tr><td class="text-muted">Sales</td><td><?= htmlspecialchars($order['nama_sales']) ?></td></tr>
                    <tr><td class="text-muted">Tanggal</td><td><?= date('d M Y', strtotime($order['tanggal_order'])) ?></td></tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless table-sm">
                    <tr><td class="text-muted">Pelanggan</td><td class="fw-bold"><?= htmlspecialchars($order['nama_pelanggan']) ?></td></tr>
                    <tr><td class="text-muted">Alamat</td><td><?= htmlspecialchars($order['alamat']) ?></td></tr>
                    <tr><td class="text-muted">Telepon</td><td><?= htmlspecialchars($order['no_telepon']) ?></td></tr>
                </table>
            </div>
        </div>
        <?php if ($order['catatan']): ?>
        <div class="alert alert-light py-2"><small><strong>Catatan:</strong> <?= htmlspecialchars($order['catatan']) ?></small></div>
        <?php endif; ?>

        <h6 class="fw-bold mb-2">Detail Produk:</h6>
        <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>Kode</th><th>Produk</th><th>Harga Satuan</th><th>Qty</th><th>Subtotal</th></tr>
            </thead>
            <tbody>
            <?php foreach ($details as $d): ?>
            <tr>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($d['kode_produk']) ?></span></td>
                <td><?= htmlspecialchars($d['nama_produk']) ?></td>
                <td>Rp <?= number_format($d['harga_satuan'],0,',','.') ?></td>
                <td><?= $d['jumlah'] ?></td>
                <td class="fw-semibold">Rp <?= number_format($d['subtotal'],0,',','.') ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-warning">
                    <td colspan="4" class="text-end fw-bold">TOTAL</td>
                    <td class="fw-bold fs-5">Rp <?= number_format($order['total_harga'],0,',','.') ?></td>
                </tr>
            </tfoot>
        </table>
        </div>
    </div>
</div>
</div>

<div class="col-md-4">
    <!-- Update Status (Admin Only) -->
    <?php if ($_SESSION['user']['role'] === 'admin'): ?>
    <div class="card mb-3">
        <div class="card-header bg-dark text-white">
            <i class="fas fa-sync me-2"></i>Update Status
        </div>
        <div class="card-body">
            <form method="POST" action="index.php?c=order&a=updateStatus">
                <input type="hidden" name="id" value="<?= $order['id'] ?>">
                <div class="mb-3">
                    <select name="status" class="form-select">
                        <?php foreach (['draft','dikirim','selesai','dibatalkan'] as $s): ?>
                        <option value="<?= $s ?>" <?= $order['status'] === $s ? 'selected' : '' ?>>
                            <?= ucfirst($s) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-dark w-100">Update Status</button>
            </form>
        </div>
    </div>
    <?php endif; ?>

    <!-- Print Button -->
    <div class="card">
        <div class="card-body">
            <button onclick="window.print()" class="btn btn-outline-secondary w-100 mb-2">
                <i class="fas fa-print me-2"></i>Cetak Order
            </button>
            <a href="index.php?c=order&a=index" class="btn btn-outline-primary w-100">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</div>
</div>

<style>
@media print {
    /* Sembunyikan kolom kanan (status update & tombol) */
    .col-md-4 {
        display: none !important;
    }
    /* Sembunyikan navbar/sidebar dari header.php */
    nav, .navbar, .sidebar, header {
        display: none !important;
    }
    /* Buat col-md-8 jadi full width */
    .col-md-8 {
        width: 100% !important;
        max-width: 100% !important;
        flex: 0 0 100% !important;
    }
    /* Sembunyikan row pembungkus luar jika perlu */
    .row > .col-md-4 {
        display: none !important;
    }
}
</style>


<?php require_once 'app/views/layouts/footer.php'; ?>
