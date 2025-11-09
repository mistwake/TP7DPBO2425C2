<?php
require_once '../class/Peminjam.php';
include 'header.php';
$peminjam = new Peminjam();

// tambah data baru
if (isset($_POST['tambah'])) {
    $peminjam->create($_POST['nama'], $_POST['nim'], $_POST['prodi'], $_POST['no_hp']);
    header("Location: peminjam.php");
    exit;
}

// hapus data
if (isset($_GET['hapus'])) {
    $peminjam->delete($_GET['hapus']);
    header("Location: peminjam.php");
    exit;
}

// ambil data yang mau diedit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $peminjam->getById($_GET['edit']);
}

// update data peminjam
if (isset($_POST['update'])) {
    $peminjam->update($_POST['id_peminjam'], $_POST['nama'], $_POST['nim'], $_POST['prodi'], $_POST['no_hp']);
    header("Location: peminjam.php");
    exit;
}

// ambil semua data peminjam
$data_peminjam = $peminjam->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjam</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h1>Data Peminjam</h1>

    <form method="POST" class="form-input">
        <input type="hidden" name="id_peminjam" value="<?= $edit_data['id_peminjam'] ?? '' ?>">
        <input type="text" name="nama" placeholder="Nama" required 
               value="<?= htmlspecialchars($edit_data['nama'] ?? '') ?>">
        <input type="number" name="nim" placeholder="NIM" required 
               value="<?= htmlspecialchars($edit_data['nim'] ?? '') ?>">
        <input type="text" name="prodi" placeholder="Program Studi" required 
               value="<?= htmlspecialchars($edit_data['prodi'] ?? '') ?>">
        <input type="number" name="no_hp" placeholder="No HP" required 
               value="<?= htmlspecialchars($edit_data['no_hp'] ?? '') ?>">

        <?php if ($edit_data): ?>
            <button type="submit" name="update">Update</button>
            <a href="peminjam.php" class="tombol" style="background:#aaa;">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah</button>
        <?php endif; ?>
    </form>

    <table class="tabel-data">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Prodi</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($data_peminjam as $p): ?>
            <tr>
                <td><?= $p['id_peminjam'] ?></td>
                <td><?= htmlspecialchars($p['nama']) ?></td>
                <td><?= htmlspecialchars($p['nim']) ?></td>
                <td><?= htmlspecialchars($p['prodi']) ?></td>
                <td><?= htmlspecialchars($p['no_hp']) ?></td>
                <td>
                    <a href="?edit=<?= $p['id_peminjam'] ?>" class="tombol" style="background:#3498db;">Edit</a>
                    <a href="?hapus=<?= $p['id_peminjam'] ?>" class="tombol hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
