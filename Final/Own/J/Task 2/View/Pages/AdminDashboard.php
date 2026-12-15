<?php
session_start();
if (!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true) {
    header("Location: AdminLogin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - SAHAYATA</title>
    <link rel="stylesheet" href="../Design/style.css">
</head>
<body>
    <div class="form-container" style="text-align: center;">
        <h2 style="color: #2c3e50;">Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?>!</h2>
        <p><strong>Active Session Email:</strong> <?php echo htmlspecialchars($_SESSION["admin_email"]); ?></p>
        <p><strong>Saved Cookie (remember_user):</strong> <?php echo htmlspecialchars($_COOKIE["remember_user"] ?? "Not Set"); ?></p>
        <br>
        <a href="../../Controller/LogoutController.php" class="btn btn-admin" style="text-decoration: none; padding: 10px 20px;">Logout</a>
    </div>
</body>
</html>