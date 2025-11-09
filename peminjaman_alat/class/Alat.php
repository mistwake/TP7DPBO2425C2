<?php
require_once __DIR__ . '/../config/db.php';

class Alat {
    private $conn;
    private $table_name = "alat";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // CREATE
    public function create($nama, $kategori, $stok) {
        $query = "INSERT INTO " . $this->table_name . " (nama_alat, kategori, stok) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama, $kategori, $stok]);
    }

    // READ ALL
    public function getAll() {
        $query = "SELECT * FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ BY ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_alat = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($id, $nama, $kategori, $stok) {
        $query = "UPDATE " . $this->table_name . " SET nama_alat=?, kategori=?, stok=? WHERE id_alat=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama, $kategori, $stok, $id]);
    }

    // DELETE
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_alat=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
