<?php 
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email is required to login.";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Invalid email format! (e.g., name@domain.com)";
    }
    return "";
}

function validatePassword($Password)
{
    if ($Password == "") {
        return "Password is required to login.";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Must be 8+ chars (upper, lower, number & special char).";
    }
    return "";
}

$Email = "";
$Password = "";
$EmailError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

// Cookie চেক করা
if (isset($_COOKIE["remember_user"])) {
    $Email = $_COOKIE["remember_user"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Email = trim($_POST["loginEmail"] ?? "");
    $Password = $_POST["loginPass"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if ($EmailError == "" && $PasswordError == "") {
        $db = new Database();
        $Admin = $db->loginAdmin($Email, $Password);

        if ($Admin) {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["admin_id"] = $Admin["id"];
            $_SESSION["admin_name"] = $Admin["name"];
            $_SESSION["admin_email"] = $Admin["email"];

            if ($Remember) {
                setcookie("remember_user", $Email, time() + (86400 * 3), "/");
            } else {
                setcookie("remember_user", "", time() - 86400 * 3, "/");
            }

            header("Location: AdminDashboard.php");
            exit();
        } else {
            $Message = "Invalid Email or Password!";
        }
    }
}
?>