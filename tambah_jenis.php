<?php
include 'cek_login.php';
include 'koneksi.php';

if (isset($_POST['simpan'])) {
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis']);
    $sql   = "INSERT INTO jenis_pelanggan (jenis) VALUES ('$jenis')";

    if (mysqli_query($conn, $sql)) {
        header("Location: jenis_pelanggan.php");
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
    <title>Tambah Jenis Pelanggan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        form { max-width: 400px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input { width: 100%; padding: 8px; margin-top: 5px; box-sizing: border-box; }
        button { margin-top: 15px; padding: 10px 15px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        a { display: inline-block; margin-top: 15px; text-decoration: none; color: #555; }
    </style>
</head>
<body>
    <h2>Tambah Jenis Pelanggan</h2>
    <form method="POST">
        <label>Jenis Pelanggan (contoh: Member / Biasa / VIP)</label>
        <input type="text" name="jenis" required>

        <button type="submit" name="simpan">Simpan</button>
        <a href="jenis_pelanggan.php">Batal</a>
    </form>
</body>
</html>