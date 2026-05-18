<?php 
require_once "koneksi.php";

// Ambil data tamu untuk combo box
$sql_tamu = "SELECT * FROM tamu";
$result_tamu = mysqli_query($conn, $sql_tamu);

// Ambil data kamar untuk combo box
$sql_kamar = "SELECT * FROM kamar";
$result_kamar = mysqli_query($conn, $sql_kamar);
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
        form { display: inline-block; background: #fff; padding: 30px; border: 1px solid #ccc; border-radius: 8px; text-align: left; min-width: 340px; }
        label { font-weight: bold; display: block; margin-top: 10px; }
        select, input[type="date"] { width: 100%; padding: 8px; margin-top: 4px; border-radius: 4px; border: 1px solid #ddd; box-sizing: border-box; }
        .btn-group { margin-top: 15px; }
        input[type="submit"] { background-color: #8e44ad; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; }
        input[type="submit"]:hover { background-color: #7d3c98; }
        a.btn-batal { margin-left: 10px; text-decoration: none; color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Tambah Reservasi Baru</h2>
    <form action="proses_create_reservasi.php" method="POST">

        <label>Tamu</label>
        <select id="tamu" name="id_tamu" required>
            <option value="">Pilih Tamu</option>
            <?php
            if (mysqli_num_rows($result_tamu) > 0) {
                while ($row = mysqli_fetch_assoc($result_tamu)) {
                    echo "<option value='" . $row['id'] . "'>" . htmlspecialchars($row['nama']) . " (" . htmlspecialchars($row['no_ktp']) . ")</option>";
                }
            } else {
                echo "<option value=''>Tidak ada tamu</option>";
            }
            ?>
        </select>

        <label>Kamar</label>
        <select id="kamar" name="id_kamar" required>
            <option value="">Pilih Kamar</option>
            <?php
            if (mysqli_num_rows($result_kamar) > 0) {
                while ($row = mysqli_fetch_assoc($result_kamar)) {
                    echo "<option value='" . $row['id'] . "'>No. " . htmlspecialchars($row['nomor_kamar']) . " - " . htmlspecialchars($row['tipe_kamar']) . "</option>";
                }
            } else {
                echo "<option value=''>Tidak ada kamar</option>";
            }
            ?>
        </select>

        <label>Tanggal Check-in</label>
        <input type="date" name="tanggal_checkin" required>

        <label>Tanggal Check-out</label>
        <input type="date" name="tanggal_checkout" required>

        <div class="btn-group">
            <input type="submit" value="Simpan Reservasi">
            <a href="reservasi.php" class="btn-batal">Batal</a>
        </div>
    </form>
</body>
</html>
