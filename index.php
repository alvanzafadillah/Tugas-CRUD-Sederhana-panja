<?php
include 'cek_login.php';
include 'koneksi.php';

$query = mysqli_query($conn, "
    SELECT p.id_produk, p.nama_produk, k.nama_kategori, p.harga, p.stok
    FROM produk AS p
    INNER JOIN kategori AS k ON p.id_kategori = k.id_kategori
    ORDER BY p.id_produk ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        nav { margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; color: white; font-size: 14px; }
        .btn-tambah { background-color: #28a745; }
        .btn-edit { background-color: #ffc107; color: black; }
        .btn-hapus { background-color: #dc3545; }
    </style>
</head>
<body>
    <nav>
        <a href="index.php" class="btn" style="background-color: #343a40;">Produk</a>
        <a href="pelanggan.php" class="btn" style="background-color: #007bff;">Pelanggan</a>
        <a href="jenis_pelanggan.php" class="btn" style="background-color: #17a2b8;">Jenis Pelanggan</a>
        <a href="logout.php" class="btn" style="background-color: #dc3545; float: right;">Logout</a>
    </nav>

    <h2>Daftar Produk</h2>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Produk</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_produk']); ?></td>
            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
            <td>Rp <?= number_format($row['harga'], 2, ',', '.'); ?></td>
            <td><?= $row['stok']; ?></td>
            <td>
                <a href="edit.php?id=<?= $row['id_produk']; ?>" class="btn btn-edit">Edit</a>
                <a href="hapus.php?id=<?= $row['id_produk']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>