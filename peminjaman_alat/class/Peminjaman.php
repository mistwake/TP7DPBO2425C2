<?php
require_once __DIR__ . '/../config/db.php';

class Peminjaman {
    private $conn;
    private $table_name = "peminjaman";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // CREATE
    public function create($id_alat, $id_peminjam, $tanggal_pinjam, $tanggal_kembali, $status) {
        $query = "INSERT INTO " . $this->table_name . " (id_alat, id_peminjam, tanggal_pinjam, tanggal_kembali, status)
                  VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id_alat, $id_peminjam, $tanggal_pinjam, $tanggal_kembali, $status]);
    }

    // READ ALL(join)
    public function getAll() {
        $query = "SELECT p.id_peminjaman, 
                        a.nama_alat, 
                        pm.nama AS nama_peminjam,
                        pm.prodi,
                        p.tanggal_pinjam, 
                        p.tanggal_kembali, 
                        p.status
                FROM " . $this->table_name . " p
                JOIN alat a ON p.id_alat = a.id_alat
                JOIN peminjam pm ON p.id_peminjam = pm.id_peminjam
                ORDER BY p.id_peminjaman DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ BY ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_peminjaman = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
    public function update($id, $id_alat, $id_peminjam, $tanggal_pinjam, $tanggal_kembali, $status) {
        $query = "UPDATE " . $this->table_name . " 
                  SET id_alat=?, id_peminjam=?, tanggal_pinjam=?, tanggal_kembali=?, status=? 
                  WHERE id_peminjaman=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id_alat, $id_peminjam, $tanggal_pinjam, $tanggal_kembali, $status, $id]);
    }

    // DELETE
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_peminjaman=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }
}
?>
