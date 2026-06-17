<?php
// =========================================================================
// PINTU MASUK UTAMA (FRONT CONTROLLER) - PUBLIC/INDEX.PHP
// =========================================================================

// 1. Jalankan PHP Session secara global untuk manajemen login semua role
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Panggil konfigurasi database berbasis PDO (Hanya di-include 1 kali di sini)
//    Mundur 1 tingkat ke folder utama, lalu masuk ke folder config
require_once '../config/database.php';

// 3. Panggil sistem pengatur rute (Router) untuk memproses URL di browser
//    Mundur 1 tingkat ke folder utama, lalu masuk ke folder routes
require_once '../routes/web.php';