<?php
// app/Controllers/Customer/CartController.php

class CartController {
    public function addAjax() {
        // 1. Wajib mulai session untuk mengakses $_SESSION['cart']
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // 2. Inisialisasi keranjang jika masih kosong
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        // 3. Tangkap data ID dan Varian dari Javascript
        $id = $_GET['id'] ?? '';
        $varian = $_GET['varian'] ?? '-';
        
        // Buat key keranjang unik (Gabungan ID dan varian tanpa spasi/simbol)
        // Contoh: "3_IceLargeNormal"
        $cartKey = $id . '_' . preg_replace('/[^A-Za-z0-9]/', '', $varian);

        // 4. Logika penambahan keranjang (Mendukung format array baru)
        if (!isset($_SESSION['cart'][$cartKey])) {
            $_SESSION['cart'][$cartKey] = [
                'id' => $id,
                'qty' => 1,
                'varian' => $varian
            ];
        } else {
            // Cek apakah data sebelumnya berbentuk array (format baru) atau integer (format lama)
            if (is_array($_SESSION['cart'][$cartKey])) {
                $_SESSION['cart'][$cartKey]['qty']++;
            } else {
                // Konversi format lama ke array jika terlanjur menggunakan integer
                $old_qty = $_SESSION['cart'][$cartKey];
                $_SESSION['cart'][$cartKey] = [
                    'id' => $id,
                    'qty' => $old_qty + 1,
                    'varian' => $varian
                ];
            }
        }

        // 5. Hitung ulang total semua kuantitas item dalam keranjang
        $totalItems = 0;
        foreach($_SESSION['cart'] as $item) {
            if (is_array($item)) {
                $totalItems += (int)$item['qty'];
            } else {
                $totalItems += (int)$item;
            }
        }

        // 6. Kunci jawaban sebagai JSON murni (Hapus error/spasi tak sengaja)
        if (ob_get_length()) {
            ob_clean(); 
        }
        header('Content-Type: application/json');
        
        // Kirim angka total terbaru ke Javascript
        echo json_encode([
            'status' => 'success', 
            'total_items' => $totalItems
        ]);
        exit();
    }
}
?>