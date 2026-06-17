<?php
class Promo {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Mengambil promo ulang tahun yang sedang aktif
    public function getBirthdayPromo() {
        $stmt = $this->pdo->prepare("SELECT * FROM promo WHERE is_birthday = 1 AND status = 'aktif' LIMIT 1");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Mengambil promo reguler (bukan ulang tahun)
    public function getStandardPromos() {
        $stmt = $this->pdo->prepare("SELECT * FROM promo WHERE is_birthday = 0 AND status = 'aktif'");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengecek apakah user sudah pernah klaim voucher tertentu
    public function checkVoucherClaim($member_id, $promo_id) {
        $stmt = $this->pdo->prepare("SELECT * FROM member_vouchers WHERE member_id = :member_id AND promo_id = :promo_id");
        $stmt->execute(['member_id' => $member_id, 'promo_id' => $promo_id]);
        return $stmt->rowCount() > 0;
    }

    // Memasukkan data klaim voucher baru ke database
    public function claimVoucher($member_id, $promo_id, $tanggal_kadaluarsa) {
        $stmt = $this->pdo->prepare("INSERT INTO member_vouchers (member_id, promo_id, tanggal_kadaluarsa) 
                                     VALUES (:member_id, :promo_id, :tanggal_kadaluarsa)");
        return $stmt->execute([
            'member_id' => $member_id,
            'promo_id' => $promo_id,
            'tanggal_kadaluarsa' => $tanggal_kadaluarsa
        ]);
    }
}
?>