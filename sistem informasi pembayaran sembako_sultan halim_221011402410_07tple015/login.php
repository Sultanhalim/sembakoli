<?php
session_start();
include "service/database.php";

$message = "";

if (isset($_SESSION["is_login"])) {
    header("location: dashboard.php");
    exit;
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $db->query($sql);

    if ($result->num_rows > 0) {
        $_SESSION["username"] = $username;
        $_SESSION["is_login"] = true;
        header("location: dashboard.php");
    } else {
        $message = "Username atau password salah";
    }
}
?>

<!DOCTYPE html>
<html>
<body>

<?php include "layout/header.html"; ?>

<div class="container">
    <div class="card">
        <h3>Login</h3>
        <div class="message"><?= $message ?></div>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button name="login">Login</button>
        </form>
    </div>
</div>

<?php include "layout/footer.html"; ?>
</body>
</html>
