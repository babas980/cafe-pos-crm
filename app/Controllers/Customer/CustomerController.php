<?php
// app/Controllers/Customer/CustomerController.php

// 1. Panggil Middleware (Satpam)
require_once __DIR__ . '/../../Middleware/AuthMiddleware.php';

// 2. Panggil semua Model
require_once __DIR__ . '/../../Models/User.php';
require_once __DIR__ . '/../../Models/Promo.php';
require_once __DIR__ . '/../../Models/Menu.php';

class CustomerController {
    
    public function __construct() {
        AuthMiddleware::check();
    }

    public function index() {
        global $pdo; 
        
        $userModel = new User($pdo);
        $promoModel = new Promo($pdo);
        $menuModel = new Menu($pdo);

        $member_id = $_SESSION['member']['id'];

        /* =========================================================================
           1. PROSES AKSI PENGGUNA (POST/GET) - JALANKAN DI PALING ATAS
        ========================================================================= */
        // Aksi: Update Profil via Popup Modal
        if (isset($_POST['update_profile_popup'])) {
            $hp = trim($_POST['no_hp']);
            $alamat = trim($_POST['alamat']);
            $tgl_lahir = trim($_POST['tgl_lahir']);

            // Jalankan update ke database tabel users via PDO
            $update = $userModel->updateProfile($member_id, $hp, $alamat, $tgl_lahir);
            
            if ($update) {
                // SINKRONISASI DATABASE & SESSION:
                $memberTerbaru = $userModel->getById($member_id);
                $_SESSION['member'] = $memberTerbaru; 

                // Redirect bersih untuk menghancurkan riwayat POST data form
                header("Location: customer"); 
                exit();
            }
        }

        // Aksi: Klaim Voucher
        if (isset($_GET['claim_voucher'])) {
            $cekMember = $userModel->getById($member_id);
            $cek_incomplete = (empty($cekMember['no_hp']) || $cekMember['no_hp'] == '-' || empty($cekMember['alamat']) || empty($cekMember['tgl_lahir']));
            
            if ($cek_incomplete) {
                header("Location: customer?status=must_complete_profile");
                exit();
            }

            $promo_id = $_GET['claim_voucher'];
            $sudahKlaim = $promoModel->checkVoucherClaim($member_id, $promo_id);
            
            if (!$sudahKlaim) {
                $tanggal_kadaluarsa = date('Y-m-d H:i:s', strtotime('+30 days'));
                $insert = $promoModel->claimVoucher($member_id, $promo_id, $tanggal_kadaluarsa);
                
                if ($insert) {
                    header("Location: customer?status=claimed");
                    exit();
                }
            } else {
                header("Location: customer?status=already_claimed");
                exit();
            }
        }

        /* =========================================================================
           2. BACA DATA SEGAR DARI DATABASE UNTUK TAMPILAN VIEW
        ========================================================================= */
        // Ambil data profil ter-update langsung dari query DB
        $member = $userModel->getById($member_id);

        // PENGAMAN JIKA USER TIDAK DITEMUKAN (SINKRONISASI ERROR)
        if (!$member) {
            // Jika akun tidak ditemukan di DB baru, usir paksa ke halaman login
            session_destroy();
            header("Location: login.php");
            exit();
        }

        // Validasi kelengkapan data diri (Sesuai dengan standarisasi tabel users barumu)
        $is_profile_incomplete = (
            empty($member['no_hp']) || 
            $member['no_hp'] == '-' || 
            empty($member['alamat']) || 
            $member['alamat'] == '-' || 
            empty($member['tgl_lahir']) || 
            $member['tgl_lahir'] == '0000-00-00'
        );

        // Tarik kebutuhan banner, voucher, dan menu favorit
        $birthdayVoucher = null;
        $is_birthday_today = false;

        if (!empty($member['tgl_lahir']) && $member['tgl_lahir'] != '0000-00-00') {
            $today = date('m-d'); 
            $userBirthday = date('m-d', strtotime($member['tgl_lahir']));
            if ($today === $userBirthday) {
                $is_birthday_today = true;
                $birthdayVoucher = $promoModel->getBirthdayPromo();
            }
        }

        $vouchersFromAdmin = $promoModel->getStandardPromos();
        $promoToday = $menuModel->getRandomPromo(4);
        
        $favProduct = $menuModel->getFavorite($member_id);
        $favId = $favProduct ? $favProduct['id'] : 0;
        $newProducts = $menuModel->getNewExcept($favId, 12);

        // Ambil pesanan terakhir milik member yang belum selesai
        global $pdo; 
        
        $stmtTrack = $pdo->prepare("SELECT * FROM transaksi WHERE member_id = ? AND status IN ('pending', 'diproses', 'siap') ORDER BY created_at DESC LIMIT 1");
        $stmtTrack->execute([$member_id]);
        $activeOrder = $stmtTrack->fetch();

        // Setelah baris ini, baru load view-nya
        // require_once __DIR__ . '/../../../views/customer/index.php';

        /* =========================================================================
           3. OVER KE VIEW
        ========================================================================= */
        require_once __DIR__ . '/../../../views/customer/index.php';
    }
}
?>