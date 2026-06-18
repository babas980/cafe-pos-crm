<?php
// Ambil URL yang diketik pengunjung (default ke '/' jika kosong)
$url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '/';

switch ($url) {
    // 1. Rute Halaman Depan / Login
    case '/':
    case 'login':
        require_once '../app/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
        break;

    // Rute Register (Otomatis jadi Customer)
    case 'register':
        require_once '../app/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
        break;

    // Rute Logout
    case 'logout':
        require_once '../app/Controllers/AuthController.php';
        $controller = new AuthController();
        $controller->logout();
        break;

    // Rute Dashboard Customer
    case 'customer':
        require_once '../app/Controllers/Customer/CustomerController.php';
        $controller = new CustomerController();
        $controller->index(); 
        break;

    // 3. Rute Dashboard Kasir (Contoh untuk pengembangan tim selanjutnya)
    case 'kasir':
        require_once '../app/Controllers/Kasir/PosController.php';
        $controller = new PosController();
        $controller->index();
        break;

    case 'menu':
        require_once __DIR__ . '/../app/Controllers/Customer/MenuController.php';
        $controller = new MenuController();
        $controller->index();
        break;

    // 4. Jika URL tidak terdaftar di atas
    

// ... rute lainnya (menu, cart, dll) ...

    case 'cart':
        require_once __DIR__ . '/../app/Controllers/Customer/CartController.php';
        $controller = new CartController();
        
        if (isset($_GET['action']) && $_GET['action'] === 'add_ajax') {
            $controller->addAjax();
        } else {
            echo "Halaman list keranjang belanja belum dikonfigurasi.";
        }
        break;

    // --- TAMBAHKAN RUTE ORDER DI SINI ---
    case 'order':
        require_once __DIR__ . '/../app/Controllers/Customer/OrderController.php';
        $controller = new OrderController();
        $controller->index();
        break;
    // ------------------------------------

    case 'checkout':
        require_once __DIR__ . '/../app/Controllers/Customer/CheckoutController.php';
        $controller = new CheckoutController();
        $controller->index();
        break;


    case 'reward':
        require_once __DIR__ . '/../app/Controllers/Customer/RewardController.php';
        $controller = new RewardController();
        $controller->index();
        break;

    case 'profile':
        require_once __DIR__ . '/../app/Controllers/Customer/ProfileController.php';
        $controller = new ProfileController();
        $controller->index();
        break;
    // 4. Jika URL tidak terdaftar di atas
    case 'status_pesanan':
        // Perhatikan tambahan '../' di bawah ini untuk mundur 1 folder
        require_once __DIR__ . '/../app/Controllers/Customer/StatusPesananController.php';
        $controller = new StatusPesananController();
        $controller->index();
        break;

    case 'edit_profile':
        require_once __DIR__ . '/../app/Controllers/Customer/EditProfileController.php';
        $controller = new EditProfileController();
        $controller->index();
        break;

    // Rute untuk MEMPROSES data dari form edit profil
    case 'update_profile':
        require_once __DIR__ . '/../app/Controllers/Customer/EditProfileController.php';
        $controller = new EditProfileController();
        $controller->update();
        break;

    default:
        http_response_code(404);
        echo "<div style='text-align:center; padding: 50px;'>
                <h1>404 - Halaman Tidak Ditemukan</h1>
                <p>Jalur yang Anda tuju tidak tersedia.</p>
              </div>";
        break;



}