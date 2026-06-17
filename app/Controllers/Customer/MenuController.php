<?php
// app/Controllers/Customer/MenuController.php

// Panggil Middleware dan Model
require_once __DIR__ . '/../../Middleware/AuthMiddleware.php';
require_once __DIR__ . '/../../Models/User.php'; // PENTING: Tambahkan model User
require_once __DIR__ . '/../../Models/Menu.php';

class MenuController {
    
    public function __construct() {
        // Wajib login untuk masuk halaman menu
        AuthMiddleware::check();
    }

    public function index() {
        global $pdo; 
        
        $userModel = new User($pdo);
        $menuModel = new Menu($pdo);

        // PENTING: Ambil data member untuk kebutuhan Sidebar agar tidak eror Undefined
        $member_id = $_SESSION['member']['id'];
        $member = $userModel->getById($member_id);

        // 1. Ambil semua kategori untuk tombol filter (ribbon)
        $categories = $menuModel->getCategories();

        // 2. Cek kategori apa yang sedang aktif di URL (default: All)
        $activeCategory = isset($_GET['category']) ? $_GET['category'] : 'All';

        // 3. Ambil data menu sesuai kategori
        if ($activeCategory === 'All') {
            $menus = $menuModel->getAll();
        } else {
            $menus = $menuModel->getByCategory($activeCategory);
        }

        // 4. Hitung jumlah barang di keranjang sesi
        $cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

        // 5. Panggil Tampilan (View)
        require_once __DIR__ . '/../../../views/customer/menu.php';
    }
}
?>