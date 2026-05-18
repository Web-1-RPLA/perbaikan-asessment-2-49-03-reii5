<?php 
require_once "koneksi.php";

if (!isset($_POST['id_tamu']) || $_POST['id_tamu'] == "") {
    echo "<p>Tamu harus dipilih.</p>"; exit();
}
if (!isset($_POST['id_kamar']) || $_POST['id_kamar'] == "") {
    echo "<p>Kamar harus dipilih.</p>"; exit();
}
if (!isset($_POST['tanggal_checkin']) || $_POST['tanggal_checkin'] == "") {
    echo "<p>Tanggal check-in tidak boleh kosong.</p>"; exit();
}
if (!isset($_POST['tanggal_checkout']) || $_POST['tanggal_checkout'] == "") {
    echo "<p>Tanggal check-out tidak boleh kosong.</p>"; exit();
}

$id_tamu          = (int)$_POST['id_tamu'];
$id_kamar         = (int)$_POST['id_kamar'];
$tanggal_checkin  = mysqli_real_escape_string($conn, $_POST['tanggal_checkin']);
$tanggal_checkout = mysqli_real_escape_string($conn, $_POST['tanggal_checkout']);
$status           = 'Aktif';

$sql = "INSERT INTO reservasi (id_tamu, id_kamar, tanggal_checkin, tanggal_checkout, status)
        VALUES ('$id_tamu', '$id_kamar', '$tanggal_checkin', '$tanggal_checkout', '$status')";

if (!mysqli_query($conn, $sql)) {
    echo "Gagal menyimpan reservasi: " . mysqli_error($conn);
    exit();
}

header("Location: reservasi.php");
exit();
?>
