<?php
session_start();
include "service/database.php";

$message = "";

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
    exit;
}

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, password) VALUES ('$username','$password')";
    $message = $db->query($sql)
        ? "Registrasi berhasil, silakan login"
        : "Registrasi gagal";
}
?>

<!DOCTYPE html>
<html>
<body>

<?php include "layout/header.html"; ?>

<div class="container">
    <div class="card">
        <h3>Register</h3>
        <div class="message"><?= $message ?></div>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="register">Register</button>
        </form>
    </div>
</div>

<?php include "layout/footer.html"; ?>
</body>
</html>
