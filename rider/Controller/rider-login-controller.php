<?php 

require_once __DIR__."/../Model/db.php";
  
  session_start();

  function validateEmail($Email)
  {
    if($Email=="")
        {
            return "Please Enter your Email";
        }

        else if(!filter_var($Email,FILTER_VALIDATE_EMAIL ))
            {
                return"Enter a Valid Email Address";
            }
               return "";

  }

  function validateLoginPass($Password)
  {
    if($Password=="")
        {
            return "Enter your valid pass please";
        }

        else if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
            {
                return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
            }

            return "";
  }

  $Email=$Password="";

  $EmailError=$PasswordError="";

  $Message="";

  $Remember=false;

  if(isset($_COOKIE["remember_email"]))
    {
        $Email=$_COOKIE["remember_email"];
        $Remember=true;
    }

     if(($_SERVER["REQUEST_METHOD"]?? "")=="POST")
        {
            $Email=trim($_POST["riderEmail"]?? "");
            $Password=$_POST["riderPassword"]??"";
            $EmailError=validateEmail($Email);
            $PasswordError=validateLoginPass($Password);
             $Remember=isset($_POST["remember"]);

            if($EmailError=="" && $PasswordError=="")
            {
                 $db=new database();

                 $Rider=$db->loginRider($Email,$Password);


                if($Rider)
                    {
                        session_regenerate_id(true);
                        $_SESSION["rider_logged_in"]=true;
                        $_SESSION["rider_email"]=$Rider["rider_email"];

                       if($Remember)
                    {
                        setcookie("remember_email",$Email,time()+86400,"/");
                    }
                    else{
                      setcookie("remember_email","",time()-86400,"/");
                    }



                header("Location: rider-dashboard.php");
                exit();

                    }
                    else{
                        $Message="Invalid your email or password";
                    }



             
            }
        }

        

?>