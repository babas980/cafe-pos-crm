<?php
// app/Controllers/Customer/EditProfileController.php

class EditProfileController {
    
    // Fungsi untuk menampilkan halaman form edit
    public function index() {
        global $pdo;
        if (!$pdo) { require __DIR__ . '/../../../config/database.php'; }
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        // Pastikan user sudah login
        if (!isset($_SESSION['member'])) {
            header("Location: login");
            exit();
        }

        $member_id = $_SESSION['member']['id'];

        // Ambil data terbaru dari database untuk ditampilkan di form
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$member_id]);
        $member = $stmt->fetch();

        // Panggil file tampilannya (View) yang tadi kita buat
        require_once __DIR__ . '/../../../views/customer/edit_profile.php';
    }

    // Fungsi untuk memproses data saat tombol "Simpan Perubahan" diklik
    public function update() {
        global $pdo;
        if (!$pdo) { require __DIR__ . '/../../../config/database.php'; }
        if (session_status() === PHP_SESSION_NONE) { session_start(); }

        if (!isset($_SESSION['member'])) {
            header("Location: login");
            exit();
        }

        $member_id = $_SESSION['member']['id'];

        // Tangkap data dari form
        $nama = $_POST['nama'] ?? '';
        $no_hp = $_POST['no_hp'] ?? '';
        $tgl_lahir = $_POST['tgl_lahir'] ?? '';
        $alamat = $_POST['alamat'] ?? '';

        try {
            // Update data ke database
            $stmt = $pdo->prepare("UPDATE users SET nama = ?, no_hp = ?, tgl_lahir = ?, alamat = ? WHERE id = ?");
            $stmt->execute([$nama, $no_hp, $tgl_lahir, $alamat, $member_id]);

            // Update juga data di Session agar perubahan langsung terlihat di seluruh sistem
            $_SESSION['member']['nama'] = $nama;
            $_SESSION['member']['no_hp'] = $no_hp;
            $_SESSION['member']['tgl_lahir'] = $tgl_lahir;
            $_SESSION['member']['alamat'] = $alamat;

            // Arahkan kembali ke dashboard/profil dengan pesan sukses
            echo "<script>alert('Profil berhasil diperbarui!'); window.location.href='customer';</script>";
            exit();

        } catch (PDOException $e) {
            echo "Gagal mengupdate profil: " . $e->getMessage();
            exit();
        }
    }
}
?>