<?php 
require_once "koneksi.php";

$sql = "SELECT reservasi.id, tamu.nama AS nama_tamu, kamar.nomor_kamar, kamar.tipe_kamar,
               reservasi.tanggal_checkin, reservasi.tanggal_checkout, reservasi.status
        FROM reservasi
        INNER JOIN tamu ON reservasi.id_tamu = tamu.id
        INNER JOIN kamar ON reservasi.id_kamar = kamar.id";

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
        h2 { color: #2c3e50; border-bottom: 2px solid #8e44ad; padding-bottom: 10px; }
        a.btn-nav { margin-right: 10px; text-decoration: none; color: #8e44ad; font-weight: bold; }
        a.btn-nav:hover { text-decoration: underline; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 4px 15px rgba(0,0,0,0.05); margin: 20px 0; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #8e44ad; color: white; text-transform: uppercase; font-size: 13px; }
        tr:hover { background-color: #f1f1f1; }
        .pesan-kosong { background: white; padding: 20px; border-radius: 8px; color: #888; font-style: italic; }
        .status-aktif { color: #27ae60; font-weight: bold; }
        .status-selesai { color: #2980b9; font-weight: bold; }
        .status-batal { color: #e74c3c; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Data Reservasi</h2>
    <a href="index.php" class="btn-nav">Home</a>
    <a href="create_reservasi.php" class="btn-nav">Tambah Reservasi</a>

    <?php if (mysqli_num_rows($result) == 0): ?>
        <p class="pesan-kosong">Belum ada data reservasi.</p>
    <?php else: ?>
    <table>
        <tr>
            <th>ID</th>
            <th>Tamu</th>
            <th>Kamar</th>
            <th>Tipe</th>
            <th>Check-in</th>
            <th>Check-out</th>
            <th>Status</th>
        </tr>
        <?php $nomor = 0; while ($row = mysqli_fetch_assoc($result)): $nomor++; ?>
        <tr>
            <td><?= $nomor ?></td>
            <td><?= htmlspecialchars($row['nama_tamu']) ?></td>
            <td><?= htmlspecialchars($row['nomor_kamar']) ?></td>
            <td><?= htmlspecialchars($row['tipe_kamar']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_checkin']) ?></td>
            <td><?= htmlspecialchars($row['tanggal_checkout']) ?></td>
            <td class="status-<?= strtolower($row['status']) ?>"><?= htmlspecialchars($row['status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <?php endif; ?>

</body>
</html>
