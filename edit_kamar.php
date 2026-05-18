<?php 
require_once "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}

$id = (int)$_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM kamar WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (!$row) {
    die("Data tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4903 607062500041 Sofian Triadi</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f0f0f0; text-align: center; padding-top: 50px; }
        h2 { color: #333; }
        form { display: inline-block; background: #fff; padding: 30px; border: 1px solid #ccc; border-radius: 8px; text-align: left; min-width: 320px; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        input[type="text"] { width: 100%; padding: 8px; margin-top: 4px; border-radius: 4px; border: 1px solid #ddd; box-sizing: border-box; }
        select { width: 100%; padding: 8px; margin-top: 4px; border-radius: 4px; border: 1px solid #ddd; box-sizing: border-box; }
        .btn-group { margin-top: 15px; }
        input[type="submit"] { background-color: #27ae60; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        input[type="submit"]:hover { background-color: #219150; }
        a.btn-batal { margin-left: 10px; text-decoration: none; color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Edit Data Kamar</h2>
    <form action="proses_edit_kamar.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Nomor Kamar</label>
        <input type="text" name="nomor_kamar" value="<?= htmlspecialchars($row['nomor_kamar']) ?>" required>

        <label>Tipe Kamar</label>
        <select name="tipe_kamar" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="Single" <?= $row['tipe_kamar'] == 'Single' ? 'selected' : '' ?>>Single</option>
            <option value="Double" <?= $row['tipe_kamar'] == 'Double' ? 'selected' : '' ?>>Double</option>
            <option value="Suite"  <?= $row['tipe_kamar'] == 'Suite'  ? 'selected' : '' ?>>Suite</option>
        </select>

        <label>Harga per Malam</label>
        <input type="text" name="harga_per_malam" value="<?= htmlspecialchars($row['harga_per_malam']) ?>" required>

        <label>Status</label>
        <select name="status" required>
            <option value="Tersedia" <?= $row['status'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
            <option value="Terisi"   <?= $row['status'] == 'Terisi'   ? 'selected' : '' ?>>Terisi</option>
        </select>

        <div class="btn-group">
            <input type="submit" value="Update Kamar">
            <a href="kamar.php" class="btn-batal">Batal</a>
        </div>
    </form>
</body>
</html>
