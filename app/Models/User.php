<?php
// app/Models/User.php

class User {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ==========================================
    // LOGIKA LOGIN
    // ==========================================
    public function login($email, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email AND password = :password");
        $stmt->execute(['email' => $email, 'password' => $password]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ==========================================
    // LOGIKA REGISTER
    // ==========================================
    public function checkEmail($email) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->rowCount() > 0;
    }

    public function register($nama, $email, $password) {
        $stmt = $this->pdo->prepare("INSERT INTO users (nama, email, password, no_hp, poin, level, role) 
                                     VALUES (:nama, :email, :password, '-', 0, 'Silver', 'customer')");
        return $stmt->execute([
            'nama'     => $nama,
            'email'    => $email,
            'password' => $password
        ]);
    }

    // ==========================================
    // LOGIKA PROFIL CUSTOMER (YANG MENYEBABKAN ERROR)
    // ==========================================
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // app/Models/User.php

public function updateProfile($id, $hp, $alamat, $tgl_lahir) {
    try {
        $query = "UPDATE users SET no_hp = :hp, alamat = :alamat, tgl_lahir = :tgl_lahir WHERE id = :id";
        $stmt = $this->pdo->prepare($query);
        
        $result = $stmt->execute([
            'hp'        => $hp,
            'alamat'    => $alamat,
            'tgl_lahir' => $tgl_lahir,
            'id'        => $id
        ]);
        
        return $result;
    } catch (PDOException $e) {
        // Jika ada error database, akan memunculkan pesan error di layar agar gampang didebug
        die("Gagal update profil ke database: " . $e->getMessage());
    }
    }
}