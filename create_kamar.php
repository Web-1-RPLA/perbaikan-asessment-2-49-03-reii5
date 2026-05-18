<?php 
require_once "koneksi.php";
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
    <h2>Tambah Kamar Baru</h2>
    <form action="proses_create_kamar.php" method="POST">
        <label>Nomor Kamar</label>
        <input type="text" name="nomor_kamar" required>

        <label>Tipe Kamar</label>
        <select name="tipe_kamar" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Suite">Suite</option>
        </select>

        <label>Harga per Malam</label>
        <input type="text" name="harga_per_malam" required>

        <div class="btn-group">
            <input type="submit" value="Simpan Kamar">
            <a href="kamar.php" class="btn-batal">Batal</a>
        </div>
    </form>
</body>
</html>
