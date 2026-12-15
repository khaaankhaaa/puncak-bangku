<?php
class BookingModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO bookings (user_id, destinasi_id, tanggal_mulai, durasi_hari, jumlah_orang, total_harga) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['user_id'], $data['destinasi_id'], $data['tanggal_mulai'],
            $data['durasi_hari'], $data['jumlah_orang'], $data['total_harga']
        ]);
    }

    public function getByUser($userId) {
        $sql = "SELECT b.*, d.nama AS nama_destinasi, d.lokasi, d.gambar 
                FROM bookings b 
                JOIN destinasi d ON b.destinasi_id = d.id 
                WHERE b.user_id = ? ORDER BY b.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $sql = "SELECT b.*, u.nama AS nama_user, u.email, d.nama AS nama_destinasi 
                FROM bookings b 
                JOIN users u ON b.user_id = u.id 
                JOIN destinasi d ON b.destinasi_id = d.id 
                ORDER BY b.created_at DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        return $stmt->execute([$status, $id]);
    }
}
?>