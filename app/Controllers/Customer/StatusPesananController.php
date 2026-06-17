<?php
// Lokasi file: app/Controllers/Customer/StatusPesananController.php

class StatusPesananController {
    public function index() {
        global $pdo;
        if (!$pdo) {
            require __DIR__ . '/../../../config/database.php';
        }
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['member'])) {
            header("Location: login");
            exit();
        }

        $member_id = $_SESSION['member']['id'];

        // Ambil semua transaksi yang masih aktif (belum selesai/batal)
        $stmtTrans = $pdo->prepare("
            SELECT * FROM transaksi 
            WHERE member_id = ? AND status IN ('pending', 'diproses', 'siap') 
            ORDER BY created_at DESC
        ");
        $stmtTrans->execute([$member_id]);
        $transaksiList = $stmtTrans->fetchAll();

        $activeOrders = [];
        foreach ($transaksiList as $trans) {
            // Ambil detail menu untuk setiap transaksi
            $stmtDetail = $pdo->prepare("
                SELECT dt.*, m.nama_menu 
                FROM detail_transaksi dt
                JOIN menu m ON dt.menu_id = m.id
                WHERE dt.transaksi_id = ?
            ");
            $stmtDetail->execute([$trans['id']]);
            $details = $stmtDetail->fetchAll();

            // Hitung poin (asumsi 1 poin per Rp 1.000 sesuai logika checkout)
            $poin = floor($trans['total'] / 1000);

            $trans['items'] = $details;
            $trans['poin_didapat'] = $poin;
            
            $activeOrders[] = $trans;
        }

        // Muat tampilan
        require_once __DIR__ . '/../../../views/customer/status_pesanan.php';
    }
}
?>