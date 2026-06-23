<?php
// app/controllers/ManagerController.php
require_once 'app/controllers/BaseController.php';

class ManagerController extends BaseController {

    public function dashboard() {
        $this->requireRole('manager');
        $db = getDB();

        $totalOrder   = $db->query("SELECT COUNT(*) AS c FROM sales_order")->fetch_assoc()['c'];
        $totalRevenue = $db->query("SELECT SUM(total_harga) AS r FROM sales_order WHERE status='selesai'")->fetch_assoc()['r'] ?? 0;

        // Top 5 sales by revenue
        $topSales = $db->query(
            "SELECT u.nama, COUNT(so.id) AS total_order, SUM(so.total_harga) AS total_revenue
             FROM users u
             LEFT JOIN sales_order so ON u.id = so.user_id AND so.status = 'selesai'
             WHERE u.role = 'sales'
             GROUP BY u.id, u.nama
             ORDER BY total_revenue DESC LIMIT 5"
        )->fetch_all(MYSQLI_ASSOC);

        $db->close();
        $this->view('manager/dashboard', [
            'totalOrder'   => $totalOrder,
            'totalRevenue' => $totalRevenue,
            'topSales'     => $topSales,
        ]);
    }

    public function laporan() {
        $this->requireRole('manager');
        $db = getDB();

        $filter_sales    = $_GET['sales_id']    ?? '';
        $filter_produk   = $_GET['produk_id']   ?? '';
        $filter_dari     = $_GET['dari']         ?? date('Y-m-01');
        $filter_sampai   = $_GET['sampai']       ?? date('Y-m-d');

        $sql = "SELECT so.no_order, u.nama AS sales, p.nama AS pelanggan,
                       so.total_harga, so.status, so.tanggal_order
                FROM sales_order so
                JOIN users u ON so.user_id = u.id
                JOIN pelanggan p ON so.pelanggan_id = p.id
                WHERE so.tanggal_order BETWEEN ? AND ?";

        $params = [$filter_dari, $filter_sampai];
        $types  = "ss";

        if ($filter_sales) {
            $sql    .= " AND so.user_id = ?";
            $params[] = (int)$filter_sales;
            $types   .= "i";
        }

        $sql .= " ORDER BY so.tanggal_order DESC";
        $stmt = $db->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $salesList = $db->query("SELECT id, nama FROM users WHERE role='sales' ORDER BY nama")->fetch_all(MYSQLI_ASSOC);

// Query per sales
$sqlSales = "SELECT u.nama AS sales,
                    COUNT(so.id) AS total_order,
                    SUM(so.total_harga) AS total_nilai,
                    SUM(CASE WHEN so.status='selesai' THEN 1 ELSE 0 END) AS order_selesai
             FROM sales_order so
             JOIN users u ON so.user_id = u.id
             WHERE so.tanggal_order BETWEEN ? AND ?
             GROUP BY u.id, u.nama
             ORDER BY total_nilai DESC";
$stmt2 = $db->prepare($sqlSales);
$stmt2->bind_param("ss", $filter_dari, $filter_sampai);
$stmt2->execute();
$perSales = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt2->close();

// Query per produk
$sqlProduk = "SELECT pr.kode_produk, pr.nama_produk,
                     SUM(sod.jumlah) AS total_qty,
                     SUM(sod.subtotal) AS total_nilai,
                     COUNT(DISTINCT so.id) AS total_order
              FROM sales_order_detail sod
              JOIN produk pr ON sod.produk_id = pr.id
              JOIN sales_order so ON sod.sales_order_id = so.id
              WHERE so.tanggal_order BETWEEN ? AND ?
              GROUP BY pr.id, pr.kode_produk, pr.nama_produk
              ORDER BY total_nilai DESC";
$stmt3 = $db->prepare($sqlProduk);
$stmt3->bind_param("ss", $filter_dari, $filter_sampai);
$stmt3->execute();
$perProduk = $stmt3->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt3->close();

$tab = $_GET['tab'] ?? 'order';

$db->close();

$this->view('manager/laporan', [
    'current_controller' => 'manager',
    'orders'        => $orders,
    'perSales'      => $perSales,
    'perProduk'     => $perProduk,
    'salesList'     => $salesList,
    'filter_dari'   => $filter_dari,
    'filter_sampai' => $filter_sampai,
    'filter_sales'  => $filter_sales,
    'tab'           => $tab,
]);
    }
}
