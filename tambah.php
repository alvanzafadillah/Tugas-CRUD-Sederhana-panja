<?php
include 'cek_login.php';
include 'koneksi.php';

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['simpan'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = (int) $_POST['id_kategori'];
    $harga       = (float) $_POST['harga'];
    $stok        = (int) $_POST['stok'];

    $sql = "INSERT INTO produk (id_kategori, nama_produk, harga, stok) 
            VALUES ($id_kategori, '$nama_produk', $harga, $stok)";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal menambah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        a { display: inline-block; margin-top: 15px; text-decoration: none; color: #555; }
    </style>
</head>
<body>
    <h2>Tambah Produk Baru</h2>
    <form method="POST">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" required>

        <label>Kategori</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $k['id_kategori']; ?>"><?= htmlspecialchars($k['nama_kategori']); ?></option>
            <?php } ?>
        </select>

        <label>Harga</label>
        <input type="number" step="0.01" name="harga" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" required>

        <button type="submit" name="simpan">Simpan</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>