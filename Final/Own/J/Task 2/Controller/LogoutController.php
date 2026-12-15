<?php
session_start();
session_unset();
session_destroy();
header("Location: ../View/Pages/AdminLogin.php");
exit();
?>