<?php
class Database {
    private $host = "127.0.0.1";
    private $user = "root";
    private $pass = "HENDRIJASWANDI";
    private $db   = "crud_oop";
    public $conn;

    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host=".$this->host.";dbname=".$this->db,
                $this->user,
                $this->pass
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Koneksi gagal: " . $e->getMessage());
        }
    }
}
