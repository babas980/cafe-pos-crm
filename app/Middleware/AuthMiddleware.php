<?php
// app/Middleware/AuthMiddleware.php

class AuthMiddleware {
    
    // Fungsi pengganti pengecekan session login biasa
    public static function check() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Asumsi session utama kamu bernama 'member' (sesuai file index sebelumnya)
        // atau 'login' sesuai file auth lama kamu. Kita cek keduanya untuk aman.
        if (!isset($_SESSION['member']) && !isset($_SESSION['login'])) {
            header("Location: /login");
            exit();
        }
    }

    // Fungsi pengganti function only($role) milikmu
    public static function role($allowed_role) {
        // Pastikan user login dulu
        self::check();

        // Cek apakah role sesuai
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== $allowed_role) {
            // Berikan kode status 403 Forbidden (Standar Industri)
            http_response_code(403);
            die("<h1>403 - Akses Ditolak</h1><p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>");
        }
    }
}
?>