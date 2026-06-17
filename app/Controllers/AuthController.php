<?php
// app/Controllers/AuthController.php

require_once '../app/Models/User.php';

class AuthController {
    
    // ==========================================
    // LOGIKA LOGIN (1 PINTU)
    // ==========================================
    public function login() {
        global $pdo;
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // JIKA SUDAH LOGIN, LEMPAR KE DASHBOARD SESUAI ROLE (PERBAIKAN: Hapus / di awal)
        if (isset($_SESSION['member'])) {
            $this->redirectBasedOnRole($_SESSION['member']['role']);
            exit();
        }

        $error = null;

        if (isset($_POST['login'])) {
            $userModel = new User($pdo);
            $user = $userModel->login($_POST['email'], $_POST['password']);

            if ($user) {
                $_SESSION['member'] = $user;
                
                $role = isset($user['role']) ? $user['role'] : 'customer';
                $this->redirectBasedOnRole($role);
                exit();
            } else {
                $error = "Email atau password salah.";
            }
        }

        require_once '../views/auth/login.php';
    }

    // ==========================================
    // LOGIKA REGISTER (KHUSUS CUSTOMER)
    // ==========================================
    public function register() {
        global $pdo;
        if (session_status() === PHP_SESSION_NONE) session_start();
        
        // PERBAIKAN: Ubah "/customer" menjadi "customer"
        if (isset($_SESSION['member'])) {
            header("Location: customer");
            exit();
        }

        $error = null;

        if (isset($_POST['register'])) {
            $userModel = new User($pdo);
            
            if ($userModel->checkEmail($_POST['email'])) {
                $error = "Email sudah terdaftar!";
            } else {
                $insert = $userModel->register($_POST['nama'], $_POST['email'], $_POST['password']);
                if ($insert) {
                    // PERBAIKAN: Ubah window.location='/login' menjadi window.location='login'
                    echo "<script>alert('Pendaftaran berhasil! Silakan Login'); window.location='login';</script>"; 
                    exit();
                } else {
                    $error = "Gagal mendaftar. Silakan coba lagi.";
                }
            }
        }

        require_once '../views/auth/register.php';
    }

    // ==========================================
    // LOGIKA LOGOUT
    // ==========================================
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        session_destroy();
        // PERBAIKAN: Ubah "/login" menjadi "login"
        header("Location: login");
        exit();
    }

    // ==========================================
    // FUNGSI BANTUAN: REDIRECT BERDASARKAN ROLE
    // ==========================================
    private function redirectBasedOnRole($role) {
        // PERBAIKAN: Semua tanda / di awal lokasi tujuan dihapus agar tidak nyasar ke root localhost
        if ($role === 'admin' || $role === 'owner') {
            header("Location: admin/dashboard");
        } elseif ($role === 'kasir') {
            header("Location: kasir/dashboard");
        } elseif ($role === 'barista') {
            header("Location: barista");
        } else {
            header("Location: customer"); 
        }
    }
}
?>