<?php
class Database {
    private $host = "localhost";                 
    private $db_name = "db_peminjaman_alat";     
    private $username = "root";                  
    private $password = "";                      
    private $conn;                             

    // Fungsi untuk membuat dan mengembalikan koneksi
    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );

            // debugging
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exception) {
            echo "❌ Koneksi gagal: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>
