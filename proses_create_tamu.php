<?php 
require_once "koneksi.php";

if (!isset($_POST['nama']) || trim($_POST['nama']) == "") {
    echo "<p>Nama tidak boleh kosong.</p>";
    exit();
}
if (!isset($_POST['no_ktp']) || trim($_POST['no_ktp']) == "") {
    echo "<p>No KTP tidak boleh kosong.</p>";
    exit();
}
if (!isset($_POST['no_hp']) || trim($_POST['no_hp']) == "") {
    echo "<p>No HP tidak boleh kosong.</p>";
    exit();
}
if (!isset($_POST['alamat']) || trim($_POST['alamat']) == "") {
    echo "<p>Alamat tidak boleh kosong.</p>";
    exit();
}

$nama   = mysqli_real_escape_string($conn, $_POST['nama']);
$no_ktp = mysqli_real_escape_string($conn, $_POST['no_ktp']);
$no_hp  = mysqli_real_escape_string($conn, $_POST['no_hp']);
$alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

$sql = "INSERT INTO tamu (nama, no_ktp, no_hp, alamat) VALUES ('$nama', '$no_ktp', '$no_hp', '$alamat')";

if (!mysqli_query($conn, $sql)) {
    echo "Gagal menyimpan data: " . mysqli_error($conn);
    exit();
}

header("Location: tamu.php");
exit();
?>
