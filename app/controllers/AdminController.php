<?php
// app/controllers/AdminController.php
require_once 'app/controllers/BaseController.php';

class AdminController extends BaseController {

    public function dashboard() {
        $this->requireRole('admin');
        $db = getDB();

        $totalProduk    = $db->query("SELECT COUNT(*) AS c FROM produk")->fetch_assoc()['c'];
        $totalPelanggan = $db->query("SELECT COUNT(*) AS c FROM pelanggan")->fetch_assoc()['c'];
        $totalOrder     = $db->query("SELECT COUNT(*) AS c FROM sales_order")->fetch_assoc()['c'];
        $totalRevenue   = $db->query("SELECT SUM(total_harga) AS r FROM sales_order WHERE status = 'selesai'")->fetch_assoc()['r'] ?? 0;

        $recentOrders = $db->query(
            "SELECT so.no_order, u.nama AS sales, p.nama AS pelanggan, so.total_harga, so.status, so.tanggal_order
             FROM sales_order so
             JOIN users u ON so.user_id = u.id
             JOIN pelanggan p ON so.pelanggan_id = p.id
             ORDER BY so.created_at DESC LIMIT 5"
        )->fetch_all(MYSQLI_ASSOC);

        $db->close();

        $this->view('admin/dashboard', [
            'totalProduk'    => $totalProduk,
            'totalPelanggan' => $totalPelanggan,
            'totalOrder'     => $totalOrder,
            'totalRevenue'   => $totalRevenue,
            'recentOrders'   => $recentOrders,
        ]);
    }

    public function laporan() {
        $this->requireRole('admin');
        $db = getDB();

        // 1. Ambil parameter filter dari URL (jika tidak ada, gunakan default)
        $filter_dari   = isset($_GET['dari'])     ? $_GET['dari']     : date('Y-m-01');
        $filter_sampai = isset($_GET['sampai'])   ? $_GET['sampai']   : date('Y-m-d');
        $filter_sales  = isset($_GET['sales_id']) ? $_GET['sales_id'] : '';
        $tab           = isset($_GET['tab'])      ? $_GET['tab']      : 'order';

        // 2. List sales untuk dropdown filter
        $salesList = $db->query("SELECT id, nama FROM users WHERE role = 'sales' ORDER BY nama")->fetch_all(MYSQLI_ASSOC);

        // 3. Penampung data tab tambahan
        $perSales  = [];
        $perProduk = [];

        // 4. ORDERS — SELALU diambil (dipakai untuk kartu ringkasan di atas + tab Per Order)
        //    Tidak memfilter status, jadi order yang dibatalkan tetap ikut terhitung di Total Order.
        $whereOrders = "WHERE so.tanggal_order BETWEEN '$filter_dari' AND '$filter_sampai'";
        if (!empty($filter_sales)) {
            $whereOrders .= " AND so.user_id = " . intval($filter_sales);
        }
        $orders = $db->query("
            SELECT so.no_order, u.nama AS sales, p.nama AS pelanggan, so.total_harga, so.status, so.tanggal_order
            FROM sales_order so
            JOIN users u ON so.user_id = u.id
            JOIN pelanggan p ON so.pelanggan_id = p.id
            $whereOrders
            ORDER BY so.created_at DESC
        ")->fetch_all(MYSQLI_ASSOC);

        // 5. Data tambahan sesuai TAB yang sedang aktif
        if ($tab === 'sales') {
            // TAB PER SALES
            $whereSales = "";
            if (!empty($filter_sales)) {
                $whereSales = " AND u.id = " . intval($filter_sales);
            }
            $perSales = $db->query("
                SELECT
                    u.nama AS sales,
                    COUNT(so.id) AS total_order,
                    SUM(CASE WHEN so.status = 'selesai' THEN 1 ELSE 0 END) AS order_selesai,
                    SUM(so.total_harga) AS total_nilai
                FROM users u
                LEFT JOIN sales_order so ON u.id = so.user_id AND so.tanggal_order BETWEEN '$filter_dari' AND '$filter_sampai'
                WHERE u.role = 'sales' $whereSales
                GROUP BY u.id
                ORDER BY total_nilai DESC
            ")->fetch_all(MYSQLI_ASSOC);

        } elseif ($tab === 'produk') {
            // TAB PER PRODUK
            $result = $db->query("
                SELECT
                    pr.kode_produk,
                    pr.nama_produk,
                    SUM(sod.jumlah) AS total_qty,
                    SUM(sod.subtotal) AS total_nilai,
                    COUNT(DISTINCT so.id) AS total_order
                FROM sales_order_detail sod
                JOIN produk pr ON sod.produk_id = pr.id
                JOIN sales_order so ON sod.sales_order_id = so.id
                WHERE so.tanggal_order BETWEEN '$filter_dari' AND '$filter_sampai'
                GROUP BY pr.id, pr.kode_produk, pr.nama_produk
            ");
            $perProduk = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        }

        $db->close();

        // 6. Kirim semua data ke view (memakai view milik manager agar tidak perlu copy-paste)
        $this->view('manager/laporan', [
            'current_controller' => 'admin',
            'filter_dari'        => $filter_dari,
            'filter_sampai'      => $filter_sampai,
            'filter_sales'       => $filter_sales,
            'tab'                => $tab,
            'salesList'          => $salesList,
            'orders'             => $orders,
            'perSales'           => $perSales,
            'perProduk'          => $perProduk,
        ]);
    }

    public function users() {
        $this->requireRole('admin');
        $db    = getDB();
        $users = $db->query("SELECT id, nama, username, role, created_at FROM users ORDER BY role, nama")->fetch_all(MYSQLI_ASSOC);
        $db->close();
        $this->view('admin/users_list', ['users' => $users]);
    }
}