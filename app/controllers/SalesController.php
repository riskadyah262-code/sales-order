<?php
// app/controllers/SalesController.php
require_once 'app/controllers/BaseController.php';

class SalesController extends BaseController {

    public function dashboard() {
        $this->requireRole('sales');
        $user_id = $_SESSION['user']['id'];
        $db = getDB();

        $totalOrder   = $db->prepare("SELECT COUNT(*) AS c FROM sales_order WHERE user_id = ?");
        $totalOrder->bind_param("i", $user_id);
        $totalOrder->execute();
        $totalOrderCount = $totalOrder->get_result()->fetch_assoc()['c'];
        $totalOrder->close();

        $totalRevenue = $db->prepare("SELECT SUM(total_harga) AS r FROM sales_order WHERE user_id = ? AND status = 'selesai'");
        $totalRevenue->bind_param("i", $user_id);
        $totalRevenue->execute();
        $revenue = $totalRevenue->get_result()->fetch_assoc()['r'] ?? 0;
        $totalRevenue->close();

        $stmt = $db->prepare(
            "SELECT so.no_order, p.nama AS pelanggan, so.total_harga, so.status, so.tanggal_order
             FROM sales_order so
             JOIN pelanggan p ON so.pelanggan_id = p.id
             WHERE so.user_id = ?
             ORDER BY so.created_at DESC LIMIT 5"
        );
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $recentOrders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        $db->close();

        $this->view('sales/dashboard', [
            'totalOrder'   => $totalOrderCount,
            'revenue'      => $revenue,
            'recentOrders' => $recentOrders,
        ]);
    }
}
