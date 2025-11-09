<?php
require_once '../class/Alat.php';
include 'header.php';
$alat = new Alat();

// tambah data baru
if (isset($_POST['tambah'])) {
    $alat->create($_POST['nama_alat'], $_POST['kategori'], $_POST['stok']);
    header("Location: alat.php");
    exit;
}

// hapus data
if (isset($_GET['hapus'])) {
    $alat->delete($_GET['hapus']);
    header("Location: alat.php");
    exit;
}

// ambil data yang mau diedit
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_data = $alat->getById($_GET['edit']);
}

// update data alat
if (isset($_POST['update'])) {
    $alat->update($_POST['id_alat'], $_POST['nama_alat'], $_POST['kategori'], $_POST['stok']);
    header("Location: alat.php");
    exit;
}

// ambil semua data alat
$data_alat = $alat->getAll();
?>
        <div class="container">
            <h1>Data Alat</h1>
            
            <form method="POST" class="form-input">
                <input type="hidden" name="id_alat" value="<?= $edit_data['id_alat'] ?? '' ?>">
                <input type="text" name="nama_alat" placeholder="Nama Alat" required 
                value="<?= htmlspecialchars($edit_data['nama_alat'] ?? '') ?>">
                <input type="text" name="kategori" placeholder="Kategori" required 
                value="<?= htmlspecialchars($edit_data['kategori'] ?? '') ?>">
                <input type="number" name="stok" placeholder="Stok" required 
                value="<?= htmlspecialchars($edit_data['stok'] ?? '') ?>">
                
                <?php if ($edit_data): ?>
                    <button type="submit" name="update">Update</button>
                    <a href="alat.php" class="tombol" style="background:#aaa;">Batal</a>
                    <?php else: ?>
                        <button type="submit" name="tambah">Tambah</button>
                        <?php endif; ?>
                    </form>
                    
                    <table class="tabel-data">
                        <tr>
                            <th>ID</th>
                            <th>Nama Alat</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                        <?php foreach ($data_alat as $a): ?>
                            <tr>
                                <td><?= $a['id_alat'] ?></td>
                                <td><?= htmlspecialchars($a['nama_alat']) ?></td>
                                <td><?= htmlspecialchars($a['kategori']) ?></td>
                                <td><?= htmlspecialchars($a['stok']) ?></td>
                                <td>
                                    <a href="?edit=<?= $a['id_alat'] ?>" class="tombol" style="background:#3498db;">Edit</a>
                                    <a href="?hapus=<?= $a['id_alat'] ?>" class="tombol hapus" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </table>
                    </div>
                    
                </body>
                </html>
                