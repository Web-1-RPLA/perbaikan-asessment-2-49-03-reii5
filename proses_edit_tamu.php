<?php 
require_once "koneksi.php";

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("ID tidak valid.");
}

$id     = (int)$_POST['id'];
$nama   = mysqli_real_escape_string($conn, $_POST['nama']);
$no_ktp = mysqli_real_escape_string($conn, $_POST['no_ktp']);
$no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

$sql = "UPDATE tamu SET nama='$nama', no_ktp='$no_ktp', no_hp='$no_hp', alamat='$alamat' WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: tamu.php");
    exit();
} else {
    echo "<p>Error: " . mysqli_error($conn) . "</p>";
}
?>
