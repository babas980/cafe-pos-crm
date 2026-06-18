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

                // --- 1. VALIDASI HARGA (Keamanan Lapis Backend) ---
                $stmtCekMenu = $pdo->prepare("SELECT harga FROM menu WHERE id = ?");
                $stmtCekMenu->execute([$id_menu]);
                $menuValidasi = $stmtCekMenu->fetch();

                if (!$menuValidasi) {
                    echo "Menu tidak ditemukan.";
                    $pdo->rollBack();
                    exit();
                }

                if ($menuValidasi['harga'] >= 19000) {
                    echo "Hanya menu dengan harga di bawah Rp 19.000 yang bisa ditukar.";
                    $pdo->rollBack();
                    exit();
                }

                // --- 2. Cek Poin (Mencegah manipulasi data ganda dengan FOR UPDATE) ---
                $stmtCek = $pdo->prepare("SELECT poin FROM users WHERE id = ? FOR UPDATE");
                $stmtCek->execute([$member_id]);
                $user = $stmtCek->fetch();

                if ($user['poin'] < $biaya_poin) {
                    echo "Poin tidak cukup!";
                    $pdo->rollBack();
                    exit();
                }

                // --- 3. Kurangi Poin ---
                $stmtUpdate = $pdo->prepare("UPDATE users SET poin = poin - ? WHERE id = ?");
                $stmtUpdate->execute([$biaya_poin, $member_id]);

                // --- 4. Masukkan ke keranjang dengan format Array Baru ---
                $cartKey = $id_menu . "_free_reward"; 

                if (!isset($_SESSION['cart'][$cartKey])) {
                    $_SESSION['cart'][$cartKey] = [
                        'id' => $id_menu . '_free',
                        'qty' => 1,
                        'varian' => 'Reward (Gratis)' 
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
        $stmtMember = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmtMember->execute([$member_id]);
        $member = $stmtMember->fetch(); 
        
        $poin_saya = $member['poin'] ?? 0;
        $level_saya = $member['level'] ?? 'Silver';

        // --- FILTER Kueri SQL: Hanya ambil menu dengan harga di bawah 19.000 ---
        $stmtMenu = $pdo->query("SELECT * FROM menu WHERE harga < 18000");
        $menus = $stmtMenu->fetchAll();

        // Muat View
        require_once __DIR__ . '/../../../views/customer/reward.php';
    }
}
?>