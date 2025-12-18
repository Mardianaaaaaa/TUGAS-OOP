<?php
// controller harus bisa meng-include config & model menggunakan path relatif benar
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Mahasiswa.php";

// aktifkan display errors sementara (hapus di production jika perlu)
ini_set('display_errors', 1);
error_reporting(E_ALL);

class MahasiswaController {
    private $model;

    public function __construct() {
        $db = new Database();
        $this->model = new Mahasiswa($db->conn);
    }

    public function index() {
        return $this->model->read();
    }

    public function store($post) {
        // validasi sederhana
        $nama = trim($post['nama'] ?? '');
        $nim = trim($post['nim'] ?? '');
        $jurusan = trim($post['jurusan'] ?? '');

        if ($nama === '' || $nim === '' || $jurusan === '') {
            throw new Exception("Semua field harus diisi.");
        }

        return $this->model->create($nama, $nim, $jurusan);
    }

    public function updateData($post) {
        $id = $post['id'] ?? null;
        if (!$id) throw new Exception("ID tidak ditemukan.");
        return $this->model->update($id, $post['nama'], $post['nim'], $post['jurusan']);
    }

    public function deleteData($id) {
        return $this->model->delete($id);
    }
}

$controller = new MahasiswaController();

// HANDLER: tambah
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    try {
        $controller->store($_POST);
        $_SESSION['success'] = "Data berhasil ditambahkan.";
    } catch (Exception $e) {
        $_SESSION['error'] = "Tambah gagal: " . $e->getMessage();
    }
    header("Location: ../views/home.php");
    exit;
}

// HANDLER: update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {
    try {
        $controller->updateData($_POST);
        $_SESSION['success'] = "Data berhasil diupdate.";
    } catch (Exception $e) {
        $_SESSION['error'] = "Update gagal: " . $e->getMessage();
    }
    header("Location: ../views/home.php");
    exit;
}

// HANDLER: delete
if (isset($_GET['delete'])) {
    try {
        $controller->deleteData($_GET['delete']);
        $_SESSION['success'] = "Data berhasil dihapus.";
    } catch (Exception $e) {
        $_SESSION['error'] = "Delete gagal: " . $e->getMessage();
    }
    header("Location: ../views/home.php");
    exit;
}
