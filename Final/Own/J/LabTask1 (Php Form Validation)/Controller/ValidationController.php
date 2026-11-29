<?php

function validateName($Name)
{
    if($Name == "")
    {
        return "Name Is Required";
    }
    if(!preg_match("/^[a-zA-Z-' ]*$/", $Name))
    {
        return "Only letters and white space allowed";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Invalid email format";
    }
    return "";
}

function validateWebsite($Website)
{
    if($Website != "" && !filter_var($Website, FILTER_VALIDATE_URL))
    {
        return "Invalid URL";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Gender Is Required";
    }
    return "";
}


$Name = "";
$Email = "";
$Website = "";
$Comment = "";
$Gender = "";

$NameError = "";
$EmailError = "";
$WebsiteError = "";
$GenderError = "";

$GenderFemaleChecked = "";
$GenderMaleChecked = "";
$GenderOtherChecked = "";

$isSubmitted = false;

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim(stripslashes($_POST["Name"] ?? ""));
    $Email = trim(stripslashes($_POST["Email"] ?? ""));
    $Website = trim(stripslashes($_POST["Website"] ?? ""));
    $Comment = trim(stripslashes($_POST["Comment"] ?? ""));
    $Gender = $_POST["Gender"] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $GenderError = validateGender($Gender);

    if($Gender == "Female")
    {
        $GenderFemaleChecked = "checked";
    }
    elseif($Gender == "Male")
    {
        $GenderMaleChecked = "checked";
    }
    elseif($Gender == "Other")
    {
        $GenderOtherChecked = "checked";
    }

    if($NameError == "" && $EmailError == "" && $WebsiteError == "" && $GenderError == "")
    {
        $isSubmitted = true;
    }
}

?>