<?php
session_start();
include "service/database.php";

/* proteksi halaman */
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

$user = $_SESSION["username"];
$data = $db->query("SELECT * FROM reservasi_sembako WHERE username='$user'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Reservasi Sembako</title>
</head>
<body>

<?php include "layout/header.html"; ?>

<div class="container">
    <div class="card">

        <h3 class="title">Riwayat Reservasi Sembako</h3>

        <table class="table-border">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Harga (Rp)</th>
                    <th>Jumlah</th>
                    <th>Total (Rp)</th>
                    <th>Tanggal Reservasi</th>
                </tr>
            </thead>

            <tbody>
            <?php
            if ($data->num_rows > 0) {
                $no = 1;
                while ($r = $data->fetch_assoc()) {
            ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['barang']) ?></td>
                    <td class="right"><?= number_format($r['harga']) ?></td>
                    <td><?= $r['jumlah'] ?></td>
                    <td class="right bold"><?= number_format($r['total']) ?></td>
                    <td><?= $r['tanggal'] ?></td>
                </tr>
            <?php
                }
            } else {
            ?>
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data reservasi</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>

    </div>
</div>

<?php include "layout/footer.html"; ?>

</body>
</html>
