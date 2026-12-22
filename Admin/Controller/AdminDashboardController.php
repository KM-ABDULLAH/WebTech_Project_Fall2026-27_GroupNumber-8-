<?php
session_start();

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true)
{
    header("Location: AdminLogin.php");
    exit();
}

$AdminName = $_SESSION["admin_name"] ?? "Admin";
?>