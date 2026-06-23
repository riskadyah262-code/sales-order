<?php
// app/controllers/OrderController.php
require_once 'app/controllers/BaseController.php';

class OrderController extends BaseController {

    public function index() {
        $this->requireRole('admin', 'sales', 'manager');
        $db   = getDB();
        $user = $_SESSION['user'];

        if ($user['role'] === 'admin' || $user['role'] === 'manager') {
            $sql = "SELECT so.*, u.nama AS nama_sales, p.nama AS nama_pelanggan
                    FROM sales_order so
                    JOIN users u ON so.user_id = u.id
                    JOIN pelanggan p ON so.pelanggan_id = p.id
                    ORDER BY so.created_at DESC";
            $result = $db->query($sql);
        } else {
            $stmt = $db->prepare(
                "SELECT so.*, u.nama AS nama_sales, p.nama AS nama_pelanggan
                 FROM sales_order so
                 JOIN users u ON so.user_id = u.id
                 JOIN pelanggan p ON so.pelanggan_id = p.id
                 WHERE so.user_id = ?
                 ORDER BY so.created_at DESC"
            );
            $stmt->bind_param("i", $user['id']);
            $stmt->execute();
            $result = $stmt->get_result();
        }

        $orders = $result->fetch_all(MYSQLI_ASSOC);
        $db->close();
        $this->view('sales/order_list', ['orders' => $orders]);
    }

    public function create() {
        $this->requireRole('admin', 'sales');
        $db = getDB();
        $pelanggan = $db->query("SELECT * FROM pelanggan ORDER BY nama")->fetch_all(MYSQLI_ASSOC);
        $produk    = $db->query("SELECT * FROM produk WHERE stok > 0 ORDER BY nama_produk")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        $this->view('sales/order_form', ['pelanggan' => $pelanggan, 'produk' => $produk, 'order' => null]);
    }

    public function store() {
        $this->requireRole('admin', 'sales');

        $pelanggan_id = (int)$_POST['pelanggan_id'];
        $tanggal      = $_POST['tanggal_order'];
        $catatan      = trim($_POST['catatan'] ?? '');
        $produk_ids   = $_POST['produk_id']   ?? [];
        $jumlah_arr   = $_POST['jumlah']       ?? [];

        if (empty($produk_ids)) {
            $_SESSION['error'] = "Minimal pilih 1 produk.";
            header("Location: index.php?c=order&a=create");
            exit;
        }

        $db      = getDB();
        $user_id = $_SESSION['user']['id'];

        // Generate nomor order: SO-YYYYMMDD-XXXX
        $today    = date('Ymd');
        $countRes = $db->query("SELECT COUNT(*) AS cnt FROM sales_order WHERE DATE(tanggal_order) = CURDATE()");
        $count    = $countRes->fetch_assoc()['cnt'] + 1;
        $no_order = "SO-{$today}-" . str_pad($count, 4, '0', STR_PAD_LEFT);

        // Hitung total
        $total = 0;
        $items = [];
        foreach ($produk_ids as $i => $pid) {
            $pid    = (int)$pid;
            $jumlah = (int)($jumlah_arr[$i] ?? 0);
            if ($pid <= 0 || $jumlah <= 0) continue;

            $stmt = $db->prepare("SELECT harga, stok, nama_produk FROM produk WHERE id = ?");
            $stmt->bind_param("i", $pid);
            $stmt->execute();
            $p = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if (!$p || $p['stok'] < $jumlah) {
                $_SESSION['error'] = "Stok produk '{$p['nama_produk']}' tidak mencukupi.";
                $db->close();
                header("Location: index.php?c=order&a=create");
                exit;
            }

            $subtotal = $p['harga'] * $jumlah;
            $total   += $subtotal;
            $items[]  = ['produk_id' => $pid, 'jumlah' => $jumlah, 'harga' => $p['harga'], 'subtotal' => $subtotal];
        }

        // Insert header order
        $stmt = $db->prepare("INSERT INTO sales_order (no_order, user_id, pelanggan_id, total_harga, tanggal_order, catatan) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("siidss", $no_order, $user_id, $pelanggan_id, $total, $tanggal, $catatan);
        $stmt->execute();
        $order_id = $db->insert_id;
        $stmt->close();

        // Insert detail & kurangi stok
        foreach ($items as $item) {
            $stmt = $db->prepare("INSERT INTO sales_order_detail (sales_order_id, produk_id, jumlah, harga_satuan, subtotal) VALUES (?,?,?,?,?)");
            $stmt->bind_param("iiidd", $order_id, $item['produk_id'], $item['jumlah'], $item['harga'], $item['subtotal']);
            $stmt->execute();
            $stmt->close();

            $stmt = $db->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
            $stmt->bind_param("ii", $item['jumlah'], $item['produk_id']);
            $stmt->execute();
            $stmt->close();
        }

        $db->close();
        $_SESSION['success'] = "Sales Order {$no_order} berhasil dibuat.";
        header("Location: index.php?c=order&a=index");
        exit;
    }

    public function detail() {
        $this->requireRole('admin', 'sales', 'manager');
        $id   = (int)$_GET['id'];
        $user = $_SESSION['user'];
        $db   = getDB();

        $stmt = $db->prepare(
            "SELECT so.*, u.nama AS nama_sales, p.nama AS nama_pelanggan, p.alamat, p.no_telepon
             FROM sales_order so
             JOIN users u ON so.user_id = u.id
             JOIN pelanggan p ON so.pelanggan_id = p.id
             WHERE so.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // Sales hanya bisa lihat ordernya sendiri
        if ($user['role'] === 'sales' && $order['user_id'] != $user['id']) {
            die("Akses ditolak.");
        }

        $stmt = $db->prepare(
            "SELECT sod.*, pr.nama_produk, pr.kode_produk
             FROM sales_order_detail sod
             JOIN produk pr ON sod.produk_id = pr.id
             WHERE sod.sales_order_id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $details = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $db->close();

        $this->view('sales/order_detail', ['order' => $order, 'details' => $details]);
    }

    public function updateStatus() {
        $this->requireRole('admin');
        $id     = (int)$_POST['id'];
        $status = $_POST['status'];
        $valid  = ['draft', 'dikirim', 'selesai', 'dibatalkan'];

        if (!in_array($status, $valid)) {
            $_SESSION['error'] = "Status tidak valid.";
            header("Location: index.php?c=order&a=index");
            exit;
        }

        $db = getDB();

        // Ambil status lama sebelum diupdate
        $stmt = $db->prepare("SELECT status FROM sales_order WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $old = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        // Jika diubah ke 'dibatalkan', kembalikan stok produk
        if ($status === 'dibatalkan' && $old['status'] !== 'dibatalkan') {
            $stmt = $db->prepare("SELECT produk_id, jumlah FROM sales_order_detail WHERE sales_order_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $details = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            foreach ($details as $d) {
                $stmt = $db->prepare("UPDATE produk SET stok = stok + ? WHERE id = ?");
                $stmt->bind_param("ii", $d['jumlah'], $d['produk_id']);
                $stmt->execute();
                $stmt->close();
            }
        }

        // Jika diubah DARI 'dibatalkan' ke status lain, kurangi stok kembali
        if ($old['status'] === 'dibatalkan' && $status !== 'dibatalkan') {
            $stmt = $db->prepare("SELECT produk_id, jumlah FROM sales_order_detail WHERE sales_order_id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $details = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            foreach ($details as $d) {
                $stmt = $db->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
                $stmt->bind_param("ii", $d['jumlah'], $d['produk_id']);
                $stmt->execute();
                $stmt->close();
            }
        }

        $stmt = $db->prepare("UPDATE sales_order SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
        $db->close();

        $_SESSION['success'] = "Status order berhasil diupdate.";
        header("Location: index.php?c=order&a=detail&id={$id}");
        exit;
    }
}
