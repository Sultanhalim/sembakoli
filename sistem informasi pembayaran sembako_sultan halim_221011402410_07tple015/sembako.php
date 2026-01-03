<?php
session_start();
include "service/database.php";
if (!isset($_SESSION["is_login"])) {
    header("location: login.php");
    exit;
}

$pesan = "";

if (isset($_POST['pesan'])) {
    $barang = explode("|", $_POST['barang']);
    $nama = $barang[0];
    $harga = $barang[1];
    $jumlah = $_POST['jumlah'];
    $total = $harga * $jumlah;
    $user = $_SESSION["username"];

    $sql = "INSERT INTO reservasi_sembako 
            (username, barang, harga, jumlah, total)
            VALUES ('$user','$nama','$harga','$jumlah','$total')";

    $pesan = $db->query($sql)
        ? "Reservasi berhasil, silakan ambil di lokasi"
        : "Reservasi gagal";
}
?>

<!DOCTYPE html>
<html>
<body>
<?php include "layout/header.html"; ?>

<div class="container">
    <div class="card">
        <h3>Reservasi Pembelian Sembako Murah</h3>
        <p class="message"><?= $pesan ?></p>

        <form method="POST">
            <select name="barang" required>
                <option value="">-- Pilih Sembako --</option>
                <?php
                $data = $db->query("SELECT * FROM sembako");
                while ($s = $data->fetch_assoc()) {
                    echo "<option value='{$s['nama_barang']}|{$s['harga']}'>
                          {$s['nama_barang']} - Rp ".number_format($s['harga'])."
                          </option>";
                }
                ?>
            </select>

            <input type="number" name="jumlah" placeholder="Jumlah" required>

            <button name="pesan">Reservasi</button>
        </form>
    </div>
</div>

<?php include "layout/footer.html"; ?>
</body>
</html>
