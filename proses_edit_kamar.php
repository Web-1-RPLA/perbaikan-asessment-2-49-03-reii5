<?php 
require_once "koneksi.php";

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID tidak valid.");
}

$id           = (int)$_POST['id'];
$nomor_kamar  = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
$tipe_kamar   = mysqli_real_escape_string($conn, $_POST['tipe_kamar']);
$harga        = mysqli_real_escape_string($conn, $_POST['harga_per_malam']);
$status       = mysqli_real_escape_string($conn, $_POST['status']);

$sql = "UPDATE kamar SET nomor_kamar='$nomor_kamar', tipe_kamar='$tipe_kamar', harga_per_malam='$harga', status='$status' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: kamar.php");
    exit();
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}
?>
