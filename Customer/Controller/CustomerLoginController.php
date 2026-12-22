<?php
require_once __DIR__ . "/../Model/customerDb.php";

session_start();

function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username Is Required";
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
            return "Password must be at least 8 characters";
        }
   
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;


if(isset($_COOKIE["remember_user"]))
{
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new Database();
        $User = $db->loginUser($UserName, $Password);

        if($User)
        {
            session_regenerate_id(true);
            $_SESSION["logged_in"] = true;
            $_SESSION["username"] = $UserName;
            $_SESSION["user_id"]=$User["id"];
            $Message="Login Successful";

            if($Remember)
            {
                setcookie("remember_user", $UserName, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_user", "", time() - 86400, "/");
            }

            header("Location: customerDashboard.php");
            exit();
        }
        else
        {
            $Message = "Invalid Username or Password";
        }
    }
}
?>