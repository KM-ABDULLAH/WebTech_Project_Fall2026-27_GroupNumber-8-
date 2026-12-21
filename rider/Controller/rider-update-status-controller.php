<?php

function validateTrackId($TrackingId)
{
    if($TrackingId=="")
        {
            return "Please Enter Tracking Id";
        }

        else if(!preg_match("/^CR[0-9]{3}$/i",$TrackingId))
            {
                return "Enter a valid tracking id (Example: CR001) ";
            }

            return "";
}

function validateOtp($Otp)
{
    if($Otp=="")
        {
            return "Please Enter delivary Otp";
        }

        return "";
}


$TrackingId=$Otp="";

$TrackingError=$OtpError=$Message="";

if(($_SERVER["REQUEST_METHOD"]??"")=="POST")
    {
        $TrackingId=trim($_POST["trackingId"]?? "");
        $Otp=trim($_POST["otp"]??"");

       $TrackingError=validateTrackId($TrackingId);
       $OtpError=validateOtp($Otp);

       if($TrackingError=="" && $OtpError=="")
        {
            $Message="PHP track id and otp validation passed";
        }
    }

?>