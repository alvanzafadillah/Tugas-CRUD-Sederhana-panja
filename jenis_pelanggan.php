<?php
include 'cek_login.php';
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM jenis_pelanggan ORDER BY id_jenis ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Jenis Pelanggan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        nav { margin-bottom: 20px; }
        table { border-collapse: collapse; width: 100%; max-width: 600px; margin-top: 15px; }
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

    <h2>Daftar Jenis Pelanggan</h2>
    <a href="tambah_jenis.php" class="btn btn-tambah">+ Tambah Jenis</a>

    <table>
        <tr>
            <th>No</th>
            <th>Jenis Pelanggan</th>
            <th>Aksi</th>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($query)) { ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['jenis']); ?></td>
            <td>
                <a href="edit_jenis.php?id=<?= $row['id_jenis']; ?>" class="btn btn-edit">Edit</a>
                <a href="hapus_jenis.php?id=<?= $row['id_jenis']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus jenis pelanggan ini?')">Hapus</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>