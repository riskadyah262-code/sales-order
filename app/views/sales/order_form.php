<?php $title = 'Buat Sales Order'; require_once 'app/views/layouts/header.php'; ?>

<div class="card">
    <div class="card-header bg-warning text-dark">
        <i class="fas fa-file-invoice me-2"></i>Form Buat Sales Order
    </div>
    <div class="card-body">
        <form method="POST" action="index.php?c=order&a=store" id="formOrder">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Pelanggan <span class="text-danger">*</span></label>
                    <select name="pelanggan_id" class="form-select" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        <?php foreach ($pelanggan as $p): ?>
                        <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Order <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_order" class="form-control"
                           value="<?= date('Y-m-d') ?>" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Catatan</label>
                <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)"></textarea>
            </div>

            <hr>
            <h6 class="fw-bold mb-3"><i class="fas fa-shopping-cart me-2"></i>Detail Produk</h6>

            <div id="produk-container">
                <!-- Baris produk diisi JS -->
            </div>

            <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="tambahBaris()">
                <i class="fas fa-plus me-1"></i>Tambah Produk
            </button>

            <hr>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="fw-bold fs-5">Total: </span>
                    <span class="fw-bold fs-4 text-success" id="totalHarga">Rp 0</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php?c=order&a=index" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-warning fw-bold">
                        <i class="fas fa-save me-1"></i>Simpan Order
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Data produk dari PHP ke JS
const produkData = <?= json_encode(array_column($produk, null, 'id')) ?>;

let barisCount = 0;

function tambahBaris() {
    const container = document.getElementById('produk-container');
    const idx = barisCount++;

    const produkOptions = Object.values(produkData).map(p =>
        `<option value="${p.id}" data-harga="${p.harga}">
            ${p.nama_produk} (Stok: ${p.stok}) - Rp ${parseInt(p.harga).toLocaleString('id-ID')}
         </option>`
    ).join('');

    const row = document.createElement('div');
    row.className = 'row g-2 mb-2 baris-produk';
    row.innerHTML = `
        <div class="col-md-6">
            <select name="produk_id[]" class="form-select produk-select" onchange="updateSubtotal(this)" required>
                <option value="">-- Pilih Produk --</option>
                ${produkOptions}
            </select>
        </div>
        <div class="col-md-2">
            <input type="number" name="jumlah[]" class="form-control jumlah-input"
                   min="1" value="1" placeholder="Qty" onchange="updateSubtotal(this)" required>
        </div>
        <div class="col-md-3">
            <input type="text" class="form-control subtotal-display bg-light" readonly placeholder="Subtotal">
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-danger btn-sm w-100" onclick="hapusBaris(this)">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    container.appendChild(row);
    hitungTotal();
}

function updateSubtotal(el) {
    const row = el.closest('.baris-produk');
    const select = row.querySelector('.produk-select');
    const opt = select.options[select.selectedIndex];
    const harga = parseFloat(opt?.dataset?.harga || 0);
    const jumlah = parseInt(row.querySelector('.jumlah-input').value || 0);
    const subtotal = harga * jumlah;
    row.querySelector('.subtotal-display').value = 'Rp ' + subtotal.toLocaleString('id-ID');
    hitungTotal();
}

function hapusBaris(btn) {
    btn.closest('.baris-produk').remove();
    hitungTotal();
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.baris-produk').forEach(row => {
        const sel = row.querySelector('.produk-select');
        const opt = sel.options[sel.selectedIndex];
        const harga = parseFloat(opt?.dataset?.harga || 0);
        const jumlah = parseInt(row.querySelector('.jumlah-input').value || 0);
        total += harga * jumlah;
    });
    document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
}

// Tambah 1 baris default
tambahBaris();
</script>

<?php require_once 'app/views/layouts/footer.php'; ?>
