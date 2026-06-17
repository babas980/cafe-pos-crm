<?php
// app/Controllers/Customer/CheckoutController.php

class CheckoutController {
    public function index() {
        global $pdo;
        if (!$pdo) {
            require __DIR__ . '/../../../config/database.php';
        }
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 1. Cek Autentikasi
        if (!isset($_SESSION['member'])) {
            header("Location: login");
            exit();
        }

        $member_id = $_SESSION['member']['id'];

        // =========================================================================
        // TAMBAHAN BARU: Menangani Request Simpan Database dari Javascript
        // =========================================================================
        if (isset($_GET['action']) && $_GET['action'] == 'simpan') {
            try {
                // Memulai Transaksi Database (Agar aman jika mati lampu di tengah jalan)
                $pdo->beginTransaction();

                $nama = $_POST['nama_pemesan'] ?? '';
                $meja = $_POST['nomor_meja'] ?? 0;
                $metode = $_POST['metode'] ?? 'cash';
                $total = $_POST['total'] ?? 0;
                $voucher_code = $_POST['voucher'] ?? '';

                // A. Insert ke tabel transaksi
                $stmtTrans = $pdo->prepare("INSERT INTO transaksi (member_id, nomor_meja, nama_pemesan, total, metode, status) VALUES (?, ?, ?, ?, ?, 'pending')");
                $stmtTrans->execute([$member_id, $meja, $nama, $total, $metode]);
                $transaksi_id = $pdo->lastInsertId(); // Ambil ID Transaksi yang baru terbuat

                // B. Insert ke tabel detail_transaksi
                foreach ($_SESSION['selected_items'] as $id_keranjang) {
                    if (isset($_SESSION['cart'][$id_keranjang])) {
                        $item_cart = $_SESSION['cart'][$id_keranjang];
                        
                        $clean_id = is_array($item_cart) ? $item_cart['id'] : str_replace('_free', '', $id_keranjang);
                        $qty = is_array($item_cart) ? (int)$item_cart['qty'] : (int)$item_cart;
                        $varian = is_array($item_cart) ? $item_cart['varian'] : '-';
                        $is_free = strpos($id_keranjang, '_free') !== false;

                        $stmtMenu = $pdo->prepare("SELECT harga FROM menu WHERE id = ?");
                        $stmtMenu->execute([$clean_id]);
                        $menu = $stmtMenu->fetch();
                        
                        $harga = $is_free ? 0 : $menu['harga'];
                        $subtotal = $harga * $qty;

                        // Insert memakai varian_note yang kita tambahkan di DB sebelumnya
                        $stmtDetail = $pdo->prepare("INSERT INTO detail_transaksi (transaksi_id, menu_id, qty, harga, subtotal, varian_note) VALUES (?, ?, ?, ?, ?, ?)");
                        $stmtDetail->execute([$transaksi_id, $clean_id, $qty, $harga, $subtotal, $varian]);
                    }
                }

                // C. Update status voucher jika dipakai
                if (!empty($voucher_code)) {
                    $stmtV = $pdo->prepare("SELECT mv.id FROM member_vouchers mv JOIN promo p ON mv.promo_id = p.id WHERE p.kode_voucher = ? AND mv.member_id = ?");
                    $stmtV->execute([$voucher_code, $member_id]);
                    $v = $stmtV->fetch();
                    if ($v) {
                        $stmtU = $pdo->prepare("UPDATE member_vouchers SET is_used = 1, used_at = NOW() WHERE id = ?");
                        $stmtU->execute([$v['id']]);
                    }
                }

                // D. Hapus item yang sudah di-checkout dari Session Keranjang
                foreach ($_SESSION['selected_items'] as $id_keranjang) {
                    unset($_SESSION['cart'][$id_keranjang]);
                }
                $_SESSION['selected_items'] = [];

                // E. TAMBAHKAN POIN KE USER 
                // Menggunakan asumi 1 poin per Rp 1000 
                $poin_didapat = floor($total / 1000); 
                
                if ($poin_didapat > 0) {
                    $stmtPoin = $pdo->prepare("UPDATE users SET poin = poin + ? WHERE id = ?");
                    $stmtPoin->execute([$poin_didapat, $member_id]);
                }

                // Simpan permanen ke Database
                $pdo->commit();
                
                // Beri balasan sukses ke Javascript
                echo "success";
                
            } catch (Exception $e) {
                // Batalkan jika ada error
                $pdo->rollBack();
                echo "Gagal: " . $e->getMessage();
            }
            exit(); // Hentikan script agar tidak memuat halaman HTML
        }
        // =========================================================================

        // Ambil data member
        $stmtMember = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmtMember->execute([$member_id]);
        $member = $stmtMember->fetch();
        $nama_akun = $member['nama']; 

        // 2. Hitung Total Harga dari Session Keranjang yang Dipilih
        $total_harga = 0;
        if (!empty($_SESSION['cart']) && !empty($_SESSION['selected_items'])) {
            foreach ($_SESSION['selected_items'] as $id) {
                if (isset($_SESSION['cart'][$id])) {
                    $qty = $_SESSION['cart'][$id];
                    $is_free = strpos($id, '_free') !== false;
                    $clean_id = str_replace('_free', '', $id);
                    
                    $stmtMenu = $pdo->prepare("SELECT harga FROM menu WHERE id = ?");
                    $stmtMenu->execute([$clean_id]);
                    $item = $stmtMenu->fetch();
                    
                    if ($item) {
                        $harga_item = $is_free ? 0 : $item['harga'];
                        $fixed_qty = is_array($qty) ? (int)($qty['qty'] ?? 1) : (int)$qty;
                        $total_harga += ($harga_item * $fixed_qty);
                    }
                }
            }
        } else {
            header("Location: order");
            exit();
        }

        // =========================================================================
        // 3. LOGIKA VOUCHER DINAMIS SAAT LOAD HALAMAN
        // =========================================================================
        $stmtVoucher = $pdo->prepare("
            SELECT p.* FROM member_vouchers mv
            JOIN promo p ON mv.promo_id = p.id
            WHERE mv.member_id = ? AND p.status = 'aktif' AND mv.is_used = 0
            ORDER BY p.nilai DESC LIMIT 1
        ");
        $stmtVoucher->execute([$member_id]);
        $voucher_aktif = $stmtVoucher->fetch();

        $pb1 = $total_harga * 0.05; 
        $diskon = 0;
        $kode_voucer_aktif = "";

        if ($voucher_aktif && $total_harga >= $voucher_aktif['min_beli']) {
            if ($voucher_aktif['tipe'] == 'persen') {
                $diskon = $total_harga * ($voucher_aktif['nilai'] / 100);
            } else {
                $diskon = $voucher_aktif['nilai'];
            }
            $kode_voucer_aktif = $voucher_aktif['kode_voucher'];
        }

        $total_final = max(0, ($total_harga + $pb1) - $diskon);

        // Menangani Request AJAX untuk Cek Voucher (Dari Dropdown)
        if (isset($_GET['ajax_check'])) {
            $promo_id = $_POST['promo_id'] ?? '';
            $ajax_diskon = 0;
            $ajax_kode = "";

            if (!empty($promo_id)) {
                $stmtPromo = $pdo->prepare("SELECT * FROM promo WHERE id = ? AND status = 'aktif' LIMIT 1");
                $stmtPromo->execute([$promo_id]);
                $dataVoucher = $stmtPromo->fetch();

                if ($dataVoucher && $total_harga >= $dataVoucher['min_beli']) {
                    if ($dataVoucher['tipe'] == 'persen') {
                        $ajax_diskon = $total_harga * ($dataVoucher['nilai'] / 100);
                    } else {
                        $ajax_diskon = $dataVoucher['nilai'];
                    }
                    $ajax_kode = $dataVoucher['kode_voucher'];
                }
            }

            $ajax_total_final = max(0, ($total_harga + $pb1) - $ajax_diskon);
            
            echo json_encode([
                'total_harga' => $total_harga,
                'pb1' => $pb1,
                'diskon' => (int)$ajax_diskon,
                'total_final' => (int)$ajax_total_final,
                'kode_voucher' => $ajax_kode
            ]);
            exit();
        }

        // 4. Ambil Daftar Voucher Member (Untuk Dropdown)
        $stmtVouchers = $pdo->prepare("
            SELECT mv.id as mv_id, p.* FROM member_vouchers mv
            JOIN promo p ON mv.promo_id = p.id
            WHERE mv.member_id = ? AND p.status = 'aktif' AND mv.is_used = 0
        ");
        $stmtVouchers->execute([$member_id]);
        $myVouchers = $stmtVouchers->fetchAll();

        // Target Upselling
        $target_promo = 100000; 
        $kurang_promo = $target_promo - $total_harga;

        // 5. Muat Tampilan
        require_once __DIR__ . '/../../../views/customer/checkout.php';
    }
}
?>