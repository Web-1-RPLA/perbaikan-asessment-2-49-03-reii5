<?php 
require_once "koneksi.php";

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID tidak valid.");
}

$id = (int)$_GET['id'];
$data = mysqli_query($conn, "SELECT * FROM tamu WHERE id=$id");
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
        .btn-group { margin-top: 15px; }
        input[type="submit"] { background-color: #3498db; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        input[type="submit"]:hover { background-color: #2980b9; }
        a.btn-batal { margin-left: 10px; text-decoration: none; color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Edit Data Tamu</h2>
    <form action="proses_edit_tamu.php" method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>Nama Lengkap</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" required>

        <label>No KTP</label>
        <input type="text" name="no_ktp" value="<?= htmlspecialchars($row['no_ktp']) ?>" required>

        <label>No HP</label>
        <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']) ?>" required>

        <label>Alamat</label>
        <input type="text" name="alamat" value="<?= htmlspecialchars($row['alamat']) ?>" required>

        <div class="btn-group">
            <input type="submit" value="Update Tamu">
            <a href="tamu.php" class="btn-batal">Batal</a>
        </div>
    </form>
</body>
</html>
