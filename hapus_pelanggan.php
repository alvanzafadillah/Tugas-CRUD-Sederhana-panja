<?php
include 'cek_login.php';
include 'koneksi.php';

$id = (int) $_GET['id'];
$sql = "DELETE FROM pelanggan WHERE id_pelanggan = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: pelanggan.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>