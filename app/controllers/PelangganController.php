<?php
// app/controllers/PelangganController.php
require_once 'app/controllers/BaseController.php';

class PelangganController extends BaseController {

    public function index() {
        $this->requireRole('admin');
        $db = getDB();
        $result = $db->query("SELECT * FROM pelanggan ORDER BY nama");
        $pelanggan = $result->fetch_all(MYSQLI_ASSOC);
        $db->close();
        $this->view('admin/pelanggan_list', ['pelanggan' => $pelanggan]);
    }

    public function create() {
        $this->requireRole('admin');
        $this->view('admin/pelanggan_form', ['pelanggan' => null]);
    }

    public function store() {
        $this->requireRole('admin');
        $nama   = trim($_POST['nama']);
        $alamat = trim($_POST['alamat']);
        $telp   = trim($_POST['no_telepon']);

        $db = getDB();
        $stmt = $db->prepare("INSERT INTO pelanggan (nama, alamat, no_telepon) VALUES (?,?,?)");
        $stmt->bind_param("sss", $nama, $alamat, $telp);
        $stmt->execute();
        $stmt->close();
        $db->close();

        $_SESSION['success'] = "Pelanggan berhasil ditambahkan.";
        header("Location: index.php?c=pelanggan&a=index");
        exit;
    }

    public function edit() {
        $this->requireRole('admin');
        $id = (int)$_GET['id'];
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM pelanggan WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $pelanggan = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        $db->close();
        $this->view('admin/pelanggan_form', ['pelanggan' => $pelanggan]);
    }

    public function update() {
        $this->requireRole('admin');
        $id     = (int)$_POST['id'];
        $nama   = trim($_POST['nama']);
        $alamat = trim($_POST['alamat']);
        $telp   = trim($_POST['no_telepon']);

        $db = getDB();
        $stmt = $db->prepare("UPDATE pelanggan SET nama=?, alamat=?, no_telepon=? WHERE id=?");
        $stmt->bind_param("sssi", $nama, $alamat, $telp, $id);
        $stmt->execute();
        $stmt->close();
        $db->close();

        $_SESSION['success'] = "Pelanggan berhasil diupdate.";
        header("Location: index.php?c=pelanggan&a=index");
        exit;
    }

    public function delete() {
        $this->requireRole('admin');
        $id = (int)$_GET['id'];
        $db = getDB();
        $stmt = $db->prepare("DELETE FROM pelanggan WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
        $db->close();
        $_SESSION['success'] = "Pelanggan berhasil dihapus.";
        header("Location: index.php?c=pelanggan&a=index");
        exit;
    }

    // API untuk select2/ajax di form order
    public function list() {
        $db = getDB();
        $result = $db->query("SELECT id, nama FROM pelanggan ORDER BY nama");
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $db->close();
        header('Content-Type: application/json');
        echo json_encode($data);
    }
}
