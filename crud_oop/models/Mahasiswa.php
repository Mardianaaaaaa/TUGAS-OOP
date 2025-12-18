<?php
class Mahasiswa {
    private $conn;
    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function create($nama, $nim, $jurusan) {
        $sql = "INSERT INTO mahasiswa (nama, nim, jurusan) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nama, $nim, $jurusan]);
    }

    public function read() {
        $sql = "SELECT * FROM mahasiswa ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function update($id, $nama, $nim, $jurusan) {
        $sql = "UPDATE mahasiswa SET nama=?, nim=?, jurusan=? WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$nama, $nim, $jurusan, $id]);
    }

    public function delete($id) {
        $sql = "DELETE FROM mahasiswa WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([$id]);
    }
}
