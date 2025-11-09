<?php
require_once '../class/Peminjaman.php';
require_once '../class/Alat.php';
require_once '../class/Peminjam.php';

include 'header.php';

$peminjaman = new Peminjaman();
$alat = new Alat();
$peminjam = new Peminjam();

// ambil data untuk dropdown
$data_alat = $alat->getAll();
$data_peminjam = $peminjam->getAll();

// tambah data baru
if (isset($_POST['tambah'])) {
    $peminjaman->create($_POST['id_alat'], $_POST['id_peminjam'], $_POST['tanggal_pinjam'], $_POST['tanggal_kembali'], $_POST['status']);
    header("Location: peminjaman.php");
    exit;
}

// hapus data
if (isset($_GET['hapus'])) {
    $peminjaman->delete($_GET['hapus']);
    header("Location: peminjaman.php");
    exit;
}

// ambil data yang mau diedit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $peminjaman->getById($_GET['edit']);
}

// update data
if (isset($_POST['update'])) {
    $peminjaman->update($_POST['id_peminjaman'], $_POST['id_alat'], $_POST['id_peminjam'], $_POST['tanggal_pinjam'], $_POST['tanggal_kembali'], $_POST['status']);
    header("Location: peminjaman.php");
    exit;
}

// ambil semua data peminjaman
$data_peminjaman = $peminjaman->getAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Peminjaman</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="container">
    <h1>Data Peminjaman</h1>

    <form method="POST" class="form-input">
        <input type="hidden" name="id_peminjaman" value="<?= $edit_data['id_peminjaman'] ?? '' ?>">

        <!-- dropdown alat -->
        <select name="id_alat" required>
            <option value="">-- Pilih Alat --</option>
            <?php foreach ($data_alat as $a): ?>
                <option value="<?= $a['id_alat'] ?>" <?= isset($edit_data['id_alat']) && $edit_data['id_alat'] == $a['id_alat'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['nama_alat']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <!-- dropdown peminjam -->
        <select name="id_peminjam" required>
            <option value="">-- Pilih Peminjam --</option>
            <?php foreach ($data_peminjam as $p): ?>
                <option value="<?= $p['id_peminjam'] ?>" <?= isset($edit_data['id_peminjam']) && $edit_data['id_peminjam'] == $p['id_peminjam'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['prodi']) ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <label for="tanggal_pinjam">Tanggal Pinjam:</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" required value="<?= $edit_data['tanggal_pinjam'] ?? '' ?>">

        <label for="tanggal_kembali">Tanggal Pengembalian (boleh kosong):</label>
        <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="<?= $edit_data['tanggal_kembali'] ?? '' ?>">

        <select name="status" required>
            <option value="Dipinjam" <?= (isset($edit_data['status']) && $edit_data['status'] == 'Dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
            <option value="Dikembalikan" <?= (isset($edit_data['status']) && $edit_data['status'] == 'Dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
        </select>

        <?php if ($edit_data): ?>
            <button type="submit" name="update">Update</button>
            <a href="peminjaman.php" class="tombol" style="background:#aaa;">Batal</a>
        <?php else: ?>
            <button type="submit" name="tambah">Tambah</button>
        <?php endif; ?>
    </form>

    <table class="tabel-data">
        <tr>
            <th>ID</th>
            <th>Nama Alat</th>
            <th>Nama Peminjam</th>
            <th>Prodi</th>
            <th>Tanggal Pinjam</th>
            <th>Tanggal Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($data_peminjaman as $d): ?>
            <tr>
                <td><?= $d['id_peminjaman'] ?></td>
                <td><?= htmlspecialchars($d['nama_alat']) ?></td>
                <td><?= htmlspecialchars($d['nama_peminjam']) ?></td>
                <td><?= htmlspecialchars($d['prodi']) ?></td>
                <td><?= htmlspecialchars($d['tanggal_pinjam']) ?></td>
                <td><?= htmlspecialchars($d['tanggal_kembali'] ?? '-') ?></td>
                <td><?= htmlspecialchars($d['status']) ?></td>
                <td>
                    <a href="?edit=<?= $d['id_peminjaman'] ?>" class="tombol" style="background:#3498db;">Edit</a>
                    <a href="?hapus=<?= $d['id_peminjaman'] ?>" class="tombol hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
