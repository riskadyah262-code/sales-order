<?php
// app/controllers/ProdukController.php
require_once 'app/controllers/BaseController.php';

class ProdukController extends BaseController {

    public function index() {
        $this->requireRole('admin');
        $db = getDB();
        $result = $db->query("SELECT * FROM produk ORDER BY created_at DESC");
        $produk = $result->fetch_all(MYSQLI_ASSOC);
        $db->close();
        $this->view('admin/produk_list', ['produk' => $produk]);
    }

    public function create() {
        $this->requireRole('admin');
        $this->view('admin/produk_form', ['produk' => null]);
    }

    public function store() {
        $this->requireRole('admin');
        $kode  = trim($_POST['kode_produk']);
        $nama  = trim($_POST['nama_produk']);
        $harga = (float)$_POST['harga'];
        $stok  = (int)$_POST['stok'];

        $db = getDB();
        $stmt = $db->prepare("INSERT INTO produk (kode_produk, nama_produk, harga, stok) VALUES (?,?,?,?)");
        $stmt->bind_param("ssdi", $kode, $nama, $harga, $stok);
        $stmt->execute();
        $stmt->close();
        $db->close();

        $_SESSION['success'] = "Produk berhasil ditambahkan.";
        header("Location: index.php?c=produk&a=index");
        exit;
    }

    public function edit() {
        $this->requireRole('admin');
        $id = (int)$_GET['id'];
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM produk WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $produk = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $db->close();
        $this->view('admin/produk_form', ['produk' => $produk]);
    }

    public function update() {
        $this->requireRole('admin');
        $id    = (int)$_POST['id'];
        $kode  = trim($_POST['kode_produk']);
        $nama  = trim($_POST['nama_produk']);
        $harga = (float)$_POST['harga'];
        $stok  = (int)$_POST['stok'];

        $db = getDB();
        $stmt = $db->prepare("UPDATE produk SET kode_produk=?, nama_produk=?, harga=?, stok=? WHERE id=?");
        $stmt->bind_param("ssdii", $kode, $nama, $harga, $stok, $id);
        $stmt->execute();
        $stmt->close();
        $db->close();

        $_SESSION['success'] = "Produk berhasil diupdate.";
        header("Location: index.php?c=produk&a=index");
        exit;
    }

    public function delete() {
        $this->requireRole('admin');
        $id = (int)$_GET['id'];
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM produk WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $db->close();
        $_SESSION['success'] = "Produk berhasil dihapus.";
        header("Location: index.php?c=produk&a=index");
        exit;
    }
}
