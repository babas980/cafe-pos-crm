<?php
// app/Controllers/Customer/ProfileController.php

class ProfileController {
    public function index() {
        global $pdo;
        
        if (!$pdo) {
            require __DIR__ . '/../../../config/database.php';
        }
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['member'])) {
            header("Location: login");
            exit();
        }

        $member_id = $_SESSION['member']['id'];

        // =========================================================================
        // LOGIKA UPLOAD FOTO PROFIL (AJAX)
        // =========================================================================
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['foto'])) {
            header('Content-Type: application/json');
            $file = $_FILES['foto'];
            
            // Sesuaikan path folder assets kamu (mengacu dari root folder public)
            $targetDir = "assets/img/profile/"; 
            
            if (!file_exists($targetDir)) { 
                mkdir($targetDir, 0777, true); 
            }

            $fileType = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            $fileName = $member_id . "_" . time() . "." . $fileType;
            $targetFilePath = $targetDir . $fileName;

            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                // Hapus foto lama
                $stmtOld = $pdo->prepare("SELECT foto FROM users WHERE id = ?");
                $stmtOld->execute([$member_id]);
                $oldData = $stmtOld->fetch();
                
                if (!empty($oldData['foto']) && file_exists($targetDir . $oldData['foto'])) {
                    unlink($targetDir . $oldData['foto']);
                }

                // Update database
                $stmtUpdate = $pdo->prepare("UPDATE users SET foto = ? WHERE id = ?");
                $stmtUpdate->execute([$fileName, $member_id]);
                
                echo json_encode(['status' => 'success', 'file' => $fileName]);
            } else {
                echo json_encode(['status' => 'error']);
            }
            exit();
        }
        // =========================================================================

        // 1. Ambil Data User
        $stmtMember = $pdo->prepare("SELECT * FROM users WHERE id = ?");
        $stmtMember->execute([$member_id]);
        $member = $stmtMember->fetch();
        
        $foto_profil = !empty($member['foto']) ? "assets/img/profile/" . $member['foto'] : "";

        // 2. Ambil Histori Poin dari Transaksi
        $stmtPoin = $pdo->prepare("SELECT total, created_at, (total / 100) as poin_dapat 
                                   FROM transaksi 
                                   WHERE member_id = ? 
                                   ORDER BY created_at DESC LIMIT 5");
        $stmtPoin->execute([$member_id]);
        $historiPoin = $stmtPoin->fetchAll();

        // 3. Logika Kalkulasi Progress Level
        $poin_sekarang = (int)($member['poin'] ?? 0);
        $level_sekarang = $member['level'] ?? 'Silver';
        
        $target_poin = 500;
        $level_selanjutnya = 'Gold';
        
        if ($level_sekarang == 'Gold') {
            $target_poin = 1500;
            $level_selanjutnya = 'Platinum';
        } elseif ($level_sekarang == 'Platinum') {
            $target_poin = $poin_sekarang; // Sudah max level
            $level_selanjutnya = 'Max';
        }

        $kurang_poin = max(0, $target_poin - $poin_sekarang);
        $persentase = ($target_poin > 0) ? min(100, ($poin_sekarang / $target_poin) * 100) : 100;

        // Muat View
        require_once __DIR__ . '/../../../views/customer/profile.php';
    }
}
?>