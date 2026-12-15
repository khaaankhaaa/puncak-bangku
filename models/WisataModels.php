<?php
class WisataModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM destinasi ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM destinasi WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $stmt = $this->conn->prepare("INSERT INTO destinasi (nama, lokasi, deskripsi, harga, kapasitas, gambar) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $data['nama'], $data['lokasi'], $data['deskripsi'],
            $data['harga'], $data['kapasitas'], $data['gambar']
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->conn->prepare("UPDATE destinasi SET nama=?, lokasi=?, deskripsi=?, harga=?, kapasitas=?, gambar=? WHERE id=?");
        return $stmt->execute([
            $data['nama'], $data['lokasi'], $data['deskripsi'],
            $data['harga'], $data['kapasitas'], $data['gambar'], $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM destinasi WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
?>