<?php
require_once "../controllers/MahasiswaController.php";

// cek apakah ada id
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan!");
}

$id = $_GET['id'];

// ambil semua data mahasiswa lalu filter by id
$data = $controller->index();

$mahasiswa = null;
foreach ($data as $m) {
    if ($m['id'] == $id) {
        $mahasiswa = $m;
        break;
    }
}

if (!$mahasiswa) {
    die("Data mahasiswa tidak ditemukan!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Mahasiswa</title>
    <style>
        input { margin: 5px 0; padding: 6px; width: 250px; }
    </style>
</head>
<body>

<h2>Edit Data Mahasiswa</h2>

<form method="POST" action="../controllers/MahasiswaController.php">

    <input type="hidden" name="id" value="<?= $mahasiswa['id'] ?>">

    <input type="text" name="nama" value="<?= $mahasiswa['nama'] ?>" required><br>

    <input type="text" name="nim" value="<?= $mahasiswa['nim'] ?>" required><br>

    <input type="text" name="jurusan" value="<?= $mahasiswa['jurusan'] ?>" required><br>

    <button type="submit" name="update">Update Data</button>
</form>

<br>
<a href="index.php">⬅ Kembali ke daftar mahasiswa</a>

</body>
</html>
