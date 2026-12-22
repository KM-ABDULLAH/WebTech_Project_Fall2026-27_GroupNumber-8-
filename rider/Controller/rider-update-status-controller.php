<?php
require_once __DIR__ . "/../Model/db.php";

function validateTrackId($TrackingId)
{
    if($TrackingId=="")
    {
        return "Please Enter Tracking Id";
    }
    else if(!preg_match("/^CR[0-9]{3}$/i",$TrackingId))
    {
        return "Enter a valid tracking id (Example: CR001)";
    }

    return "";
}

function validateStatus($NewStatus)
{
    if($NewStatus=="")
    {
        return "Please Select New Status";
    }
    else if($NewStatus!="Pending" && $NewStatus!="In Progress" && $NewStatus!="Delivered")
    {
        return "Invalid Status";
    }

    return "";
}

function validateOtp($Otp)
{
    if($Otp=="")
    {
        return "Please Enter delivery Otp";
    }

    return "";
}

$TrackingId=$NewStatus=$Otp="";

$TrackingError=$StatusError=$OtpError=$Message="";

if(($_SERVER["REQUEST_METHOD"]??"")=="POST")
{
    $TrackingId=trim($_POST["trackingId"]??"");
    $NewStatus=trim($_POST["newStatus"]??"");
    $Otp=trim($_POST["otp"]??"");

    $TrackingError=validateTrackId($TrackingId);
    $StatusError=validateStatus($NewStatus);
    $OtpError=validateOtp($Otp);

    if($TrackingError=="" && $StatusError=="" && $OtpError=="")
    {
        $db=new database();

        if($db->parcelExists($TrackingId))
        {
            if($db->updateParcelStatus($TrackingId,$NewStatus,$Otp))
            {
                $Message="Parcel Status Updated Successfully";
            }
            else
            {
                $Message="Parcel Status Update Failed";
            }
        }
        else
        {
            $TrackingError="Tracking ID Not Found";
        }
    }
}

?>