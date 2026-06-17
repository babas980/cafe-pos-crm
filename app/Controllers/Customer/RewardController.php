<?php
// app/Controllers/Customer/RewardController.php

class RewardController {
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
        $biaya_poin = 150; // Biaya poin disamakan dengan UI (150)

        // =========================================================================
        // LOGIKA PENUKARAN REWARD (AJAX)
        // =========================================================================
        if (isset($_GET['action']) && $_GET['action'] == 'tukar') {
            $id_menu = $_GET['id'] ?? '';
            
            if(empty($id_menu)) {
                echo "ID Menu tidak valid.";
                exit();
            }

            try {
                // Gunakan transaksi agar poin tidak terpotong jika terjadi error
                $pdo->beginTransaction();

                // 1. Cek Poin (Mencegah manipulasi data ganda dengan FOR UPDATE)
                $stmtCek = $pdo->prepare("SELECT poin FROM users WHERE id = ? FOR UPDATE");
                $stmtCek->execute([$member_id]);
                $user = $stmtCek->fetch();

                if ($user['poin'] < $biaya_poin) {
                    echo "Poin tidak cukup!";
                    $pdo->rollBack();
                    exit();
                }

                // 2. Kurangi Poin
                $stmtUpdate = $pdo->prepare("UPDATE users SET poin = poin - ? WHERE id = ?");
                $stmtUpdate->execute([$biaya_poin, $member_id]);

                // 3. Masukkan ke keranjang dengan format Array Baru (Mendukung Varian)
                // Menggunakan akhiran _free agar total harga otomatis Rp 0 di OrderController
                $cartKey = $id_menu . "_free_reward"; 

                if (!isset($_SESSION['cart'][$cartKey])) {
                    $_SESSION['cart'][$cartKey] = [
                        'id' => $id_menu . '_free',
                        'qty' => 1,
                        'varian' => 'Reward (Gratis)' // Catatan khusus untuk barista
                    ];
                } else {
                    $_SESSION['cart'][$cartKey]['qty']++;
                }

                // Simpan perubahan ke database
                $pdo->commit();
                echo "success";

            } catch (Exception $e) {
                $pdo->rollBack();
                echo "Gagal: " . $e->getMessage();
            }
            exit();
        }
        // =========================================================================

        // Pengambilan Data Untuk View
// Pengambilan Data Untuk View (Ambil SEMUA data dari tabel users)
        $stmtMember = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmtMember->execute([$member_id]);
        $member = $stmtMember->fetch(); // Ubah nama variabel menjadi $member agar terbaca di sidebar
        
        $poin_saya = $member['poin'] ?? 0;
        $level_saya = $member['level'] ?? 'Silver';

        $stmtMenu = $pdo->query("SELECT * FROM menu");
        $menus = $stmtMenu->fetchAll();

        // Muat View
        require_once __DIR__ . '/../../../views/customer/reward.php';
    }
}
?>