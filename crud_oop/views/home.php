<?php
session_start();

// include controller dengan path absolut relatif terhadap file ini
require_once __DIR__ . "/../controllers/MahasiswaController.php";

// ambil data
$data = $controller->index();

// ambil flash message kalau ada
$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['error']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Data  Mahasiswa  Berbasis OOP</title>
    <!-- Bootstrap CDN untuk warna & style -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="mb-4">Data  Mahasiswa  Berbasis OOP</h1>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= nl2br(htmlspecialchars($error)) ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">Tambah Mahasiswa</div>
        <div class="card-body">
            <!-- action benar: kirim ke controller -->
            <form method="POST" action="../controllers/MahasiswaController.php" class="row g-3">
                <div class="col-12">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" placeholder="NIM" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Jurusan</label>
                    <input type="text" name="jurusan" class="form-control" placeholder="Jurusan" required>
                </div>
                <div class="col-12">
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <h3>Data Mahasiswa</h3>
    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Nama</th><th>NIM</th><th>Jurusan</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($data)): ?>
                    <?php $i=1; foreach ($data as $m): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($m['nama']) ?></td>
                            <td><?= htmlspecialchars($m['nim']) ?></td>
                            <td><?= htmlspecialchars($m['jurusan']) ?></td>
                            <td>
                                <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="../controllers/MahasiswaController.php?delete=<?= $m['id'] ?>"
                                   onclick="return confirm('Hapus?')" class="btn btn-sm btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">Data kosong</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</body>
</html>
