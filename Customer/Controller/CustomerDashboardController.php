<?php 
require_once __DIR__ . "/../Model/customerDb.php";
session_start();
if(isset($_GET["logout"]))
{
    session_destroy();
    header("Location: customerLogin.php");
    exit();
}
if(!isset($_SESSION["logged_in"]))
    {
        header("Location: customerLogin.php");
        exit();
    }

    function statusLabel($Status)
{
    if($Status == "transit") return "On The Way";
    if($Status == "delivered") return "Delivered";
    return "Pending";
}

function validateParcelId($ParcelId)
{
    if($ParcelId == "")
    {
        return "Parcel ID Is Required";
    }
    if(!preg_match("/^PP-[0-9]{4}$/", $ParcelId))
    {
        return "Parcel ID must look like PP-1042";
    }
    return "";
}

$db = new Database();
$UserId = $_SESSION["user_id"];
$Parcels = $db->getParcelsByUser($UserId);

$TotalOrders = count($Parcels);
$DeliveredCount = 0;
foreach($Parcels as $P)
{
    if($P["status"] == "delivered") $DeliveredCount++;
}

$ParcelId = "";
$ParcelError = "";
$TrackResult = null;

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $ParcelId = trim($_POST["parcelId"] ?? "");
    $ParcelError = validateParcelId($ParcelId);

    if($ParcelError == "")
    {
        $Found = $db->trackParcel($UserId, $ParcelId);
        if($Found)
        {
            $TrackResult = $Found;
        }
        else
        {
            $ParcelError = "No parcel found with that ID";
        }
    }
}
?>

