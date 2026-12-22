<?php
session_start();

// Guard: only a logged-in admin may see this page
if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true)
{
    header("Location: AdminLogin.php");
    exit();
}

// The name saved in the session at login
$AdminName = $_SESSION["admin_name"] ?? "Admin";
?>