<?php
$isEdit = !empty($produk);
$title = $isEdit ? 'Edit Produk' : 'Tambah Produk';
require_once 'app/views/layouts/header.php';
?>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
    <div class="card-header bg-primary text-white">
        <i class="fas fa-<?= $isEdit ? 'edit' : 'plus' ?> me-2"></i><?= $title ?>
    </div>
    <div class="card-body">
        <form method="POST" action="index.php?c=produk&a=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $produk['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Produk</label>
                <input type="text" name="kode_produk" class="form-control"
                       value="<?= htmlspecialchars($produk['kode_produk'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama_produk" class="form-control"
                       value="<?= htmlspecialchars($produk['nama_produk'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" min="0" step="100"
                       value="<?= $produk['harga'] ?? '' ?>" required>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Stok</label>
                <input type="number" name="stok" class="form-control" min="0"
                       value="<?= $produk['stok'] ?? 0 ?>" required>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i><?= $isEdit ? 'Update' : 'Simpan' ?>
                </button>
                <a href="index.php?c=produk&a=index" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
