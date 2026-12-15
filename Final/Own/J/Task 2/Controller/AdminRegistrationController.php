<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateName($Name)
{
    if ($Name == "") {
        return "Full Name Is Required";
    }
    if (!preg_match("/^[a-zA-Z. ]{4,50}$/", $Name)) {
        return "Full name must be 4-50 characters (letters, space & dot allowed)";
    }
    return "";
}

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email Is Required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Please enter a valid email address";
    }
    return "";
}

function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if ($Phone == "") {
        return "Phone Number Is Required";
    }
    if (!preg_match($pattern, $Phone)) {
        return "Enter a valid 11-digit BD phone number";
    }
    return "";
}

function validateGender($Gender)
{
    if ($Gender == "") {
        return "Please select your gender";
    }
    return "";
}

function validateAge($Age)
{
    if ($Age == "") {
        return "Age Is Required";
    }
    if (!is_numeric($Age) || $Age < 18 || $Age > 80) {
        return "Age must be between 18 and 80";
    }
    return "";
}

function validateAddress($Address)
{
    if ($Address == "") {
        return "Address Is Required";
    }
    if (strlen($Address) < 6) {
        return "Please enter your full address (min 6 chars)";
    }
    return "";
}

function validateNid($Nid)
{
    if ($Nid == "") {
        return "NID Number Is Required";
    }
    if (!preg_match('/^(\d{10}|\d{17})$/', $Nid)) {
        return "NID Number must be 10 or 17 digits";
    }
    return "";
}

function validatePassword($Password)
{
    if ($Password == "") {
        return "Password Is Required";
    }
    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password)) {
        return "Must be 8+ chars (upper, lower, number & special char)";
    }
    return "";
}

$Name = $Email = $Phone = $Gender = $Age = $Address = $Nid = "";
$NameError = $EmailError = $PhoneError = $GenderError = $AgeError = $AddressError = $NidError = $NidDocError = $PasswordError = $ConfirmPassError = "";

if (isset($_POST["checkEmail"])) {
    $Email = trim($_POST["email"] ?? "");
    $EmailError = validateEmail($Email);
    if ($EmailError == "") {
        $db = new Database();
        if ($db->adminExist($Email, "")) {
            $EmailError = "Email Already Exist";
        }
    }
    echo $EmailError == "" ? "<span class='success'>Email Available</span>" : $EmailError;
    exit();
}


if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $Name = trim($_POST["regName"] ?? "");
    $Email = trim($_POST["regEmail"] ?? "");
    $Phone = trim($_POST["regPhone"] ?? "");
    $Gender = $_POST["gender"] ?? "";
    $Age = trim($_POST["regAge"] ?? "");
    $Address = trim($_POST["regAddress"] ?? "");
    $Nid = trim($_POST["regNid"] ?? "");
    $Password = $_POST["regPass"] ?? "";
    $ConfirmPass = $_POST["regConfirmPass"] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $GenderError = validateGender($Gender);
    $AgeError = validateAge($Age);
    $AddressError = validateAddress($Address);
    $NidError = validateNid($Nid);
    $PasswordError = validatePassword($Password);

    if ($ConfirmPass == "") {
        $ConfirmPassError = "Please confirm your password";
    } elseif ($Password !== $ConfirmPass) {
        $ConfirmPassError = "Passwords do not match";
    }


    $nidDocName = "";
    if (!isset($_FILES["regNidDoc"]) || $_FILES["regNidDoc"]["error"] == UPLOAD_ERR_NO_FILE) {
        $NidDocError = "Please upload your NID document (PDF/JPG/PNG)";
    } else {
        $allowedExt = ["pdf", "jpg", "jpeg", "png"];
        $fileName = $_FILES["regNidDoc"]["name"];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if (!in_array($fileExt, $allowedExt)) {
            $NidDocError = "Only PDF, JPG, PNG files are allowed";
        } else {
            $nidDocName = time() . "_" . basename($fileName);
        }
    }

    if ($NameError == "" && $EmailError == "" && $PhoneError == "" && $GenderError == "" && $AgeError == "" && $AddressError == "" && $NidError == "" && $NidDocError == "" && $PasswordError == "" && $ConfirmPassError == "") {
        $db = new Database();
        if ($db->adminExist($Email, "")) {
            $EmailError = "Email Already Exist";
        } elseif ($db->adminExist("", $Nid)) {
            $NidError = "NID Number Already Registered";
        } else {
            $uploadDir = __DIR__ . "/../View/Uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            move_uploaded_file($_FILES["regNidDoc"]["tmp_name"], $uploadDir . $nidDocName);

            if ($db->createAdmin($Name, $Email, $Phone, $Gender, $Age, $Address, $Nid, $nidDocName, $Password)) {
        
                setcookie("remember_user", $Email, time() + (86400 * 3), "/");
                $_SESSION["reg_success"] = "Admin Registration Successful! Please Log In.";
                header("Location: AdminLogin.php");
                exit();
            } else {
                $NameError = "Registration Failed";
            }
        }
    }
}
?>