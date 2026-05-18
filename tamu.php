<?php 
require_once "koneksi.php";

$sql = "SELECT * FROM tamu";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>4903 607062500041 Sofian Triadi</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; padding: 40px; color: #333; }
        h2 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        a.btn-nav { margin-right: 10px; text-decoration: none; color: #3498db; font-weight: bold; }
        a.btn-nav:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px 0; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #3498db; color: white; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #f1f1f1; }
        .btn-edit { text-decoration: none; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; background-color: #f1c40f; color: #000; margin-right: 4px; }
        .btn-hapus { text-decoration: none; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; background-color: #e74c3c; color: #fff; }
        .pesan-kosong { background: white; padding: 20px; border-radius: 8px; color: #888; font-style: italic; }
    </style>
</head>
<body>
    <h2>Data Tamu</h2>
    <a href="index.php" class="btn-nav">Home</a>
    <a href="create_tamu.php" class="btn-nav">Tambah Tamu</a>

    <script>
        function konfirmasiHapus() {
            return confirm("Yakin ingin menghapus?");
        }
    </script>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <p class="pesan-kosong">Belum ada data tamu.</p>
    <?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>No KTP</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Aksi</th>
        </tr>
        <?php $nomor = 0; while ($row = mysqli_fetch_assoc($result)): $nomor++; ?>
        <tr>
            <td><?= $nomor ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['no_ktp']) ?></td>
            <td><?= htmlspecialchars($row['no_hp']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td>
                <a href="edit_tamu.php?id=<?= $row['id'] ?>" class="btn-edit">Edit</a>
                <a href="delete_tamu.php?id=<?= $row['id'] ?>" class="btn-hapus" onclick="return konfirmasiHapus()">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php endif; ?>

</body>
</html>
