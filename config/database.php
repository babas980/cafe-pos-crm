<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "coffeshop"; 

try {
    // Membuat DSN (Data Source Name)
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    
    // Opsi standar industri untuk PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Menampilkan error sebagai Exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Default format data berupa Array Asosiatif
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Memaksa query diproses secara native (Anti SQL-Injection)
    ];

    // Membuat instance PDO baru
    $pdo = new PDO($dsn, $user, $pass, $options);

} catch (PDOException $e) {
    // Menghentikan eksekusi jika gagal terkoneksi
    die("Koneksi gagal: " . $e->getMessage());
}
?>