 <?php
include 'cek_login.php';
include 'koneksi.php';

$id = (int) $_GET['id'];
$sql = "DELETE FROM produk WHERE id_produk = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php");
    exit;
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>