<?php
require_once __DIR__ . "/../Model/customerDb.php";

function validateFullName($FullName)
{
    if($FullName == "")
    {
        return "Full Name Is Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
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
        return "Enter a Valid Email Address";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Number Is Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateDob($Dob)
{
    if($Dob == "")
    {
        return "Date of Birth Is Required";
    }
    $Date = DateTime::createFromFormat("Y-m-d", $Dob);
    if(!$Date || $Date->format("Y-m-d") != $Dob)
    {
        return "Enter a valid date";
    }
    if($Date > new DateTime())
    {
        return "Date of Birth cannot be in the future";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Please select a gender";
    }
    if($Gender != "male" && $Gender != "female")
    {
        return "Invalid gender selected";
    }
    return "";
}

function validateCity($City)
{
    $Allowed = ["dhaka","chittagong","rajshahi","rangpur","mymensingh","sylhet","khulna","barisal"];
    if($City == "")
    {
        return "Please select a city";
    }
    if(!in_array($City, $Allowed))
    {
        return "Invalid city selected";
    }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
    {
        return "Address Is Required";
    }
    if(strlen($Address) < 5)
    {
        return "Address is too short";
    }
    return "";
}

function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username Is Required";
    }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
    {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }
    // Requires: 8+ chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirm($Password, $Confirm)
{
    if($Confirm == "")
    {
        return "Please confirm your password";
    }
    if($Confirm != $Password)
    {
        return "Passwords do not match";
    }
    return "";
}

$FullName = $Email = $Phone = $Dob = $Gender = $City = $Address = $UserName = $Password = "";
$FullNameError = $EmailError = $PhoneError = $DobError = $GenderError = $CityError = $AddressError = "";
$UserNameError = $PasswordError = $ConfirmError = $TermsError = "";
$Terms = false;

if(isset($_POST["checkUser"]))
    {
       $UserName = trim($_POST["username"] ?? "");
       $UserNameError = validateUserName($UserName);
       if($UserNameError=="")
        {
             $db = new Database();
            if($db->userExist($UserName))
                {
                    $UserNameError ="UserName Already Exists";
                }
        }
            
        
        echo $UserNameError =="" ? "<span class= 'success'> User Name Available  </span>" :$UserNameError;
        exit(); 

    }
        
    


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $FullName = trim($_POST["fullName"] ?? "");
    $Email    = trim($_POST["email"] ?? "");
    $Phone    = trim($_POST["phone"] ?? "");
    $Dob      = $_POST["dob"] ?? "";
    $Gender   = $_POST["gender"] ?? "";
    $City     = $_POST["city"] ?? "";
    $Address  = trim($_POST["address"] ?? "");
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Confirm  = $_POST["confirmPassword"] ?? "";
    $Terms    = isset($_POST["terms"]);

    $FullNameError = validateFullName($FullName);
    $EmailError    = validateEmail($Email);
    $PhoneError    = validatePhone($Phone);
    $DobError      = validateDob($Dob);
    $GenderError   = validateGender($Gender);
    $CityError     = validateCity($City);
    $AddressError  = validateAddress($Address);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);
    $ConfirmError  = validateConfirm($Password, $Confirm);
    if(!$Terms)
    {
        $TermsError = "You must agree to the terms and conditions";
    }

    if($FullNameError == "" && $EmailError == "" && $PhoneError == "" && $DobError == ""
        && $GenderError == "" && $CityError == "" && $AddressError == ""
        && $UserNameError == "" && $PasswordError == "" && $ConfirmError == "" && $TermsError == "")
    {
        $db = new Database();
        if($db->userExist($UserName))
        {
            $UserNameError = "UserName Already Exists";
        }
        else if ($db->emailExists($Email))
            {
                $EmailError="Email Already in Use";
            }
        else if($db->createuser($FullName, $Phone, $Email, $UserName, $Password, $Dob, $Gender, $City, $Address))
        {
            header("Location: customerLogin.php");
            exit();
        }
        else
        {
            $UserNameError = "Registration Failed, try again";
        }
    }
}
?>