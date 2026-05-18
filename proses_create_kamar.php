<?php 
require_once "koneksi.php";

if (!isset($_POST['nomor_kamar']) || trim($_POST['nomor_kamar']) == "") {
    echo "<p>Nomor kamar tidak boleh kosong.</p>"; exit();
}
if (!isset($_POST['tipe_kamar']) || $_POST['tipe_kamar'] == "") {
    echo "<p>Tipe kamar tidak boleh kosong.</p>"; exit();
}
if (!isset($_POST['harga_per_malam']) || trim($_POST['harga_per_malam']) == "") {
    echo "<p>Harga tidak boleh kosong.</p>"; exit();
}

$nomor_kamar    = mysqli_real_escape_string($conn, $_POST['nomor_kamar']);
$tipe_kamar     = mysqli_real_escape_string($conn, $_POST['tipe_kamar']);
$harga_per_malam = mysqli_real_escape_string($conn, $_POST['harga_per_malam']);
$status         = 'Tersedia';

$sql = "INSERT INTO kamar (nomor_kamar, tipe_kamar, harga_per_malam, status) VALUES ('$nomor_kamar', '$tipe_kamar', '$harga_per_malam', '$status')";

if (!mysqli_query($conn, $sql)) {
    echo "Gagal menyimpan: " . mysqli_error($conn);
    exit();
}

header("Location: kamar.php");
exit();
?>
