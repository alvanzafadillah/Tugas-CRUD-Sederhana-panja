<?php
include 'cek_login.php';
include 'koneksi.php';

$id = (int) $_GET['id'];
$produk = mysqli_query($conn, "SELECT * FROM produk WHERE id_produk = $id");
$data = mysqli_fetch_assoc($produk);

if (!$data) {
    die("Data produk tidak ditemukan.");
}

$kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");

if (isset($_POST['update'])) {
    $nama_produk = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $id_kategori = (int) $_POST['id_kategori'];
    $harga       = (float) $_POST['harga'];
    $stok        = (int) $_POST['stok'];

    $sql = "UPDATE produk 
            SET id_kategori = $id_kategori, nama_produk = '$nama_produk', harga = $harga, stok = $stok 
            WHERE id_produk = $id";

    if (mysqli_query($conn, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal mengubah data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        a { display: inline-block; margin-top: 15px; text-decoration: none; color: #555; }
    </style>
</head>
<body>
    <h2>Edit Produk</h2>
    <form method="POST">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" value="<?= htmlspecialchars($data['nama_produk']); ?>" required>

        <label>Kategori</label>
        <select name="id_kategori" required>
            <?php while ($k = mysqli_fetch_assoc($kategori)) { ?>
                <option value="<?= $k['id_kategori']; ?>" <?= ($k['id_kategori'] == $data['id_kategori']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($k['nama_kategori']); ?>
                </option>
            <?php } ?>
        </select>

        <label>Harga</label>
        <input type="number" step="0.01" name="harga" value="<?= $data['harga']; ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" min="0" value="<?= $data['stok']; ?>" required>

        <button type="submit" name="update">Update</button>
        <a href="index.php">Batal</a>
    </form>
</body>
</html>