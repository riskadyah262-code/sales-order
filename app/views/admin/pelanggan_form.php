<?php
$isEdit = !empty($pelanggan);
$title = $isEdit ? 'Edit Pelanggan' : 'Tambah Pelanggan';
require_once 'app/views/layouts/header.php';
?>

<div class="row justify-content-center">
<div class="col-md-6">
<div class="card">
    <div class="card-header bg-success text-white">
        <i class="fas fa-<?= $isEdit ? 'edit' : 'plus' ?> me-2"></i><?= $title ?>
    </div>
    <div class="card-body">
        <form method="POST" action="index.php?c=pelanggan&a=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $pelanggan['id'] ?>">
            <?php endif; ?>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Pelanggan</label>
                <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($pelanggan['nama'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($pelanggan['alamat'] ?? '') ?></textarea>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control"
                       value="<?= htmlspecialchars($pelanggan['no_telepon'] ?? '') ?>">
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save me-1"></i><?= $isEdit ? 'Update' : 'Simpan' ?>
                </button>
                <a href="index.php?c=pelanggan&a=index" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
</div>

<?php require_once 'app/views/layouts/footer.php'; ?>
