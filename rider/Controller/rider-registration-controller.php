<?php

require_once __DIR__ . "/../Model/db.php";

function validateName($Name)
{
    if($Name=="")
        {
            return "Enter Your Name Please";
        }

        if(!preg_match("/^[a-zA-Z][a-zA-Z .]{5,49}$/",$Name))
            {
                return "Name must start with a letter and contain only letters, spaces or dots (6-50 characters)";
            }

            return "";
}

function validatePhone($Phone)
{
    if($Phone=="")
        {
            return "Enter your phone number please";
        }

        if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
            {
                return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
            }

            return "";
}

function validateEmail($Email)
{
    if($Email=="")
        {
            return "Please enter your email";
        }

        if(!filter_var($Email,FILTER_VALIDATE_EMAIL))
            {
                return "Enter a valid email please";
            }

            return "";
}

function validatePassword($Password)
{
    if($Password=="")
        {
            return "Please Enter your Password";
        }

        if(strlen($Password)<8)
            {
                return "Password Must be at least 8 characters";
            }

            if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))

                {
                    return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
                }
                return "";
}

function validateGender($Gender)
{
    if($Gender=="")
        {
            return "select your gender ";
        }

        return "";
}

function validateDob($Dob)
{
    if($Dob=="")
        {
            return "Enter your Date of birth";
        }

        $age= date("Y")-substr($Dob,0,4);

        if($age<18 || $age>35)
            {
                return "Age must be between 18 to 35";
            }
            return "";
}

function validateShift($Shift)
{
    if(empty($Shift))
    {
        return "Please Select  One Shift";
    }
    return "";
}

function validateConPassword($Password,$ConfirmPassword)
{
    if($ConfirmPassword=="")
        {
            return "Enter your Confirm Password";
        }

        if($Password !=$ConfirmPassword)
            {
                return "Sorry! Passwords Do Not Match";
            }
            return "";
}

if(isset($_POST["checkEmail"]))
{
    $Email=trim($_POST["riderEmail"]??"");
    $EmailError=validateEmail($Email);

    if($EmailError=="")
        {
            $db=new database();

            if($db->rider($Email))
                {
                  $EmailError="<span style='color: red;'>Email Already Exist</span>";
                }
        }

        echo $EmailError=="" ? "<span class='success' style ='color : green;'>Email Available </span>" : $EmailError;
        exit();
}  
$Name=$Phone=$Email=$Gender=$Dob=$Password=$ConfirmPassword="";

$Shift=array();

$NameError=$PhoneError=$EmailError=$GenderError=$DobError=$ShiftError=$PasswordError=$ConfirmPasswordError="";

if(($_SERVER["REQUEST_METHOD"]??"")=="POST")
    {
        $Name=trim($_POST["riderName"]?? "");
        $Phone=trim($_POST["riderPhone"]??"");
          $Email = trim($_POST["riderEmail"] ?? "");
    $Gender = $_POST["gender"] ?? "";
      $Password = $_POST["riderPassword"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";
    $Dob = $_POST["dob"] ?? "";
    $Shift=$_POST["shift"]??array();
  
  $NameError=validateName($Name);
  $PhoneError=validatePhone($Phone);
  $EmailError=validateEmail($Email);
$GenderError=validateGender($Gender);
$DobError=validateDob($Dob);
$ShiftError=validateShift($Shift);
$PasswordError=validatePassword($Password);
$ConfirmPasswordError=validateConPassword($Password,$ConfirmPassword);

   if($NameError=="" && $PhoneError=="" && $EmailError =="" && $GenderError =="" &&  $DobError == "" &&
       $ShiftError=="" && $PasswordError=="" && $ConfirmPasswordError== "")
       {
             $db=new database();

             if($db->rider($Email))
                {
                    $EmailError="EMAIL already exist";
                }

                else if($db->createRider($Name,$Email,$Phone,$Gender,$Dob,$Shift
                ,$Password))
                {
          header("Location: rider-login.php");
                exit();
                }
                else{
                    $EmailError="Registration failed";
                }



       }

    }
?>

