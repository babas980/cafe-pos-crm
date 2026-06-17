<?php
// app/Controllers/Customer/OrderController.php

class OrderController {
    public function index() {
        global $pdo;
        if (!$pdo) {
            require __DIR__ . '/../../../config/database.php';
        }
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

// 1. Cek Login
        if (!isset($_SESSION['member'])) {
            header("Location: login");
            exit();
        }

        $member_id = $_SESSION['member']['id'];

        // TAMBAHAN: Ambil data member dari database untuk ditampilkan di sidebar & profil
        $stmtMember = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmtMember->execute([$member_id]);
        $member = $stmtMember->fetch();

        // 2. Inisialisasi Session Keranjang jika kosong
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
        if (!isset($_SESSION['selected_items'])) {
            $_SESSION['selected_items'] = [];
        }

        // =========================================================================
        // 3. LOGIKA AKSI KERANJANG (Tambah, Kurang, Centang)
        // =========================================================================
        if (isset($_GET['action'])) {
            $action = $_GET['action'];
            $id = $_GET['id'] ?? '';

            if ($action == 'add' && $id) {
                if (isset($_SESSION['cart'][$id])) {
                    if (is_array($_SESSION['cart'][$id])) {
                        $_SESSION['cart'][$id]['qty']++;
                    } else {
                        $_SESSION['cart'][$id]++;
                    }
                }
            } elseif ($action == 'minus' && $id) {
                if (isset($_SESSION['cart'][$id])) {
                    $current_qty = is_array($_SESSION['cart'][$id]) ? $_SESSION['cart'][$id]['qty'] : $_SESSION['cart'][$id];
                    if ($current_qty > 1) {
                        if (is_array($_SESSION['cart'][$id])) {
                            $_SESSION['cart'][$id]['qty']--;
                        } else {
                            $_SESSION['cart'][$id]--;
                        }
                    } else {
                        // Hapus item jika qty = 0
                        unset($_SESSION['cart'][$id]);
                        // Hapus juga dari daftar centang
                        if (($key = array_search($id, $_SESSION['selected_items'])) !== false) {
                            unset($_SESSION['selected_items'][$key]);
                        }
                    }
                }
            } elseif ($action == 'toggle_select' && $id) {
                if (($key = array_search($id, $_SESSION['selected_items'])) !== false) {
                    unset($_SESSION['selected_items'][$key]); // Hilangkan centang
                } else {
                    $_SESSION['selected_items'][] = $id; // Centang
                }
            } elseif ($action == 'toggle_all') {
                if (count($_SESSION['selected_items']) == count($_SESSION['cart'])) {
                    $_SESSION['selected_items'] = []; // Uncheck semua
                } else {
                    $_SESSION['selected_items'] = array_keys($_SESSION['cart']); // Check semua
                }
            }
            
            // Redirect agar URL bersih
            header("Location: order");
            exit();
        }

        // =========================================================================
        // 4. SUSUN DATA KERANJANG & HITUNG TOTAL HARGA
        // =========================================================================
        $cartData = [];
        $total_harga = 0;
        $jumlah_dicentang = 0;

        foreach ($_SESSION['cart'] as $id_keranjang => $item_data) {
            $is_free = strpos($id_keranjang, '_free') !== false;
            
            // Ekstrak ID asli menu
            $clean_id = is_array($item_data) ? $item_data['id'] : $id_keranjang;
            $clean_id = str_replace('_free', '', $clean_id); 
            $clean_id = str_replace('_free_reward', '', $clean_id); 
            
            $qty = is_array($item_data) ? (int)$item_data['qty'] : (int)$item_data;
            $is_selected = in_array($id_keranjang, $_SESSION['selected_items']);

            // Ambil detail menu dari database
            $stmtMenu = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
            $stmtMenu->execute([$clean_id]);
            $menu = $stmtMenu->fetch();

            if ($menu) {
                $harga_item = $is_free ? 0 : $menu['harga'];
                
                if ($is_selected) {
                    $total_harga += ($harga_item * $qty);
                    $jumlah_dicentang++;
                }

                $cartData[] = [
                    'id_keranjang' => $id_keranjang,
                    'detail' => $menu,
                    'qty' => $qty,
                    'is_free' => $is_free,
                    'is_selected' => $is_selected
                ];
            }
        }

        // =========================================================================
        // 5. LOGIKA VOUCHER DINAMIS
        // =========================================================================
        $stmtVoucher = $pdo->prepare("
            SELECT p.* FROM member_vouchers mv
            JOIN promo p ON mv.promo_id = p.id
            WHERE mv.member_id = ? AND p.status = 'aktif' AND mv.is_used = 0
            ORDER BY p.nilai DESC LIMIT 1
        ");
        $stmtVoucher->execute([$member_id]);
        $voucher_aktif = $stmtVoucher->fetch();

        $diskon = 0;
        if ($voucher_aktif && $total_harga >= $voucher_aktif['min_beli']) {
            if ($voucher_aktif['tipe'] == 'persen') {
                $diskon = $total_harga * ($voucher_aktif['nilai'] / 100);
            } else {
                $diskon = $voucher_aktif['nilai'];
            }
        }
        $total_akhir = max(0, $total_harga - $diskon);

        // 6. Muat View
        require_once __DIR__ . '/../../../views/customer/order.php';
    }
}
?>