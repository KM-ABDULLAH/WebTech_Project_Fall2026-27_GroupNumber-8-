<?php
require_once __DIR__ . "/../Model/db.php";

// One validate function per field: returns an error text, or "" if the field is fine
function validateName($Name)
{
    if($Name == "")
    {
        return "Please Enter The Name";
    }
    if(strlen($Name) < 6)
    {
        return "Name Must be at least 6 Char";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Please Enter The Email";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Please Enter The Right Email Format";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Please Enter The Phone Number";
    }
    if(!preg_match("/^01[3-9]\d{8}$/", $Phone))
    {
        return "Phone Must be 11 Digits, like 01XXXXXXXXX";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Please Select The Gender";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Please Enter The Password";
    }
    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 Char";
    }
    if(!preg_match("/\d/", $Password))
    {
        return "Password Must Contain at least One Number";
    }
    return "";
}

function validateConfirm($Confirm, $Password)
{
    if($Confirm == "")
    {
        return "Please Confirm The Password";
    }
    if($Confirm !== $Password)
    {
        return "Passwords Do Not Match";
    }
    return "";
}

// Variables the view will print
$Name = $Email = $Phone = $Gender = $Password = $Confirm = "";
$NameError = $EmailError = $PhoneError = $GenderError = $PasswordError = $ConfirmError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["AdminName"] ?? "");
    $Email = trim($_POST["AdminEmail"] ?? "");
    $Phone = trim($_POST["AdminPhone"] ?? "");
    $Gender = $_POST["AdminGender"] ?? "";
    $Password = $_POST["AdminPassword"] ?? "";
    $Confirm = $_POST["ConfirmPassword"] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $GenderError = validateGender($Gender);
    $PasswordError = validatePassword($Password);
    $ConfirmError = validateConfirm($Confirm, $Password);

    // Only touch the database if every field is valid
    if($NameError == "" && $EmailError == "" && $PhoneError == "" && $GenderError == "" && $PasswordError == "" && $ConfirmError == "")
    {
        $db = new Database();
        if($db->adminExist($Email))
        {
            $EmailError = "This Email is Already Registered";
        }
        else if($db->createAdmin($Name, $Email, $Phone, $Gender, $Password))
        {
            header("Location: AdminLogin.php");
            exit();
        }
        else
        {
            $Message = "Registration Failed, try again";
        }
    }
}
?>