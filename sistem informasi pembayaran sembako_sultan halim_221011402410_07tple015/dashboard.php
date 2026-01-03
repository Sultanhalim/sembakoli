<?php
session_start();

if (!isset($_SESSION["is_login"])) {
    header("location: index.php");
    exit;
}

if (isset($_POST['logout'])) {
    session_destroy();
    header("location: index.php");
}
?>

<!DOCTYPE html>
<html>
<body>

<?php include "layout/header.html"; ?>

<div class="container">
    <div class="card">
        <h3>Welcome, <?= htmlspecialchars($_SESSION["username"]); ?></h3>
            <a href="sembako.php">Reservasi Sembako</a>
            <a href="reservasi_sembako.php">Riwayat Sembako</a>
            
        <form method="POST">
            <button name="logout">Logout</button>
        </form>
    </div>
</div>

<?php include "layout/footer.html"; ?>
</body>
</html>
