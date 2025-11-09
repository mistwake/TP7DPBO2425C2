<?php
require_once __DIR__ . '/../config/db.php';

class Peminjam {
    private $conn;
    private $table_name = "peminjam";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // CREATE
    public function create($nama, $nim, $prodi, $no_hp) {
        $query = "INSERT INTO " . $this->table_name . " (nama, nim, prodi, no_hp) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama, $nim, $prodi, $no_hp]);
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
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_peminjam = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($id, $nama, $nim, $prodi, $no_hp) {
        $query = "UPDATE " . $this->table_name . " SET nama=?, nim=?, prodi=?, no_hp=? WHERE id_peminjam=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$nama, $nim, $prodi, $no_hp, $id]);
    }

    // DELETE
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_peminjam=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
