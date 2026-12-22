<?php
require_once __DIR__ . "/../Model/db.php";

session_start();   // needed to remember the logged-in admin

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

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Please Enter The Password";
    }
    return "";
}

$Email = "";
$Password = "";
$EmailError = "";
$PasswordError = "";
$Message = "";
$Success = "";
$Remember = false;

// If "Remember me" was ticked last time, fill the email box from the cookie
if(isset($_COOKIE["remember_admin"]))
{
    $Email = $_COOKIE["remember_admin"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Email = trim($_POST["AdminEmail"] ?? "");
    $Password = $_POST["AdminPassword"] ?? "";
    $Remember = isset($_POST["remember"]);

    $EmailError = validateEmail($Email);
    $PasswordError = validatePassword($Password);

    if($EmailError == "" && $PasswordError == "")
    {
        $db = new Database();
        $Admin = $db->loginAdmin($Email, $Password);

        if($Admin)
        {
            session_regenerate_id(true);
            $_SESSION["logged_in"] = true;
            $_SESSION["admin_name"] = $Admin["name"];
            $_SESSION["admin_email"] = $Admin["email"];

            if($Remember)
            {
                setcookie("remember_admin", $Email, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_admin", "", time() - 86400, "/");
            }

            $Success = "Login Successful";
            // The dashboard is not converted yet. When it is, uncomment these two lines:
            // header("Location: AdminDashboard.php");
            // exit();
        }
        else
        {
            $Message = "Wrong Email or Password";
        }
    }
}
?>