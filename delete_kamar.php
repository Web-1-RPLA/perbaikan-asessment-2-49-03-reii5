<?php
require_once "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}

$id = (int)$_GET['id'];
$sql = "DELETE FROM kamar WHERE id=$id";

if (mysqli_query($conn, $sql)) {
    header("Location: kamar.php");
    exit();
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
