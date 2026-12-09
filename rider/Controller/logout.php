<?php

session_start();

session_destroy();



header("Location:../View/Pages/rider-login.php");
exit();

?>