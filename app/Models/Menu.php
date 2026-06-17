<?php
class Menu {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Mencari 1 menu yang paling sering dibeli oleh user tertentu
    public function getFavorite($member_id) {
        $query = "SELECT m.*, SUM(dt.qty) as total_beli 
                  FROM detail_transaksi dt 
                  JOIN transaksi t ON dt.transaksi_id = t.id 
                  JOIN menu m ON dt.menu_id = m.id 
                  WHERE t.member_id = :member_id 
                  GROUP BY dt.menu_id 
                  ORDER BY total_beli DESC 
                  LIMIT 1";
        
        $stmt = $this->pdo->prepare($query);
        $stmt->execute(['member_id' => $member_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil beberapa menu secara acak untuk bagian rekomendasi/promo
    public function getRandomPromo($limit) {
        // Karena limit di PDO agak sensitif jika di-bind langsung, kita pastikan dia integer
        $limit = (int) $limit;
        $stmt = $this->pdo->prepare("SELECT * FROM menu ORDER BY RAND() LIMIT $limit");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil menu terbaru, kecuali menu yang sudah jadi favorit
    public function getNewExcept($favId, $limit) {
        $limit = (int) $limit;
        $stmt = $this->pdo->prepare("SELECT * FROM menu WHERE id != :favId ORDER BY created_at DESC LIMIT $limit");
        $stmt->execute(['favId' => $favId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getCategories() {
        $stmt = $this->pdo->prepare("SELECT DISTINCT kategori FROM menu WHERE kategori IS NOT NULL AND kategori != ''");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil semua menu (Kategori: All)
    public function getAll() {
        $stmt = $this->pdo->prepare("SELECT * FROM menu ORDER BY nama_menu ASC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil menu berdasarkan kategori yang dipilih
    public function getByCategory($category) {
        $stmt = $this->pdo->prepare("SELECT * FROM menu WHERE kategori = :category ORDER BY nama_menu ASC");
        $stmt->execute(['category' => $category]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>