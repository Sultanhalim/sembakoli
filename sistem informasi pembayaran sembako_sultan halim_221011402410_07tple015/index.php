<?php session_start(); ?>
<!DOCTYPE html>
<html>
<body>

<?php include "layout/header.html"; ?>

<div class="container">
    <div class="card">
        <h3>Welcome</h3>
        <p style="text-align:center;">
            <a href="login.php">Login</a> | 
            <a href="register.php">Register</a>
        </p>
    </div>
</div>

<?php include "layout/footer.html"; ?>
</body>
</html>
