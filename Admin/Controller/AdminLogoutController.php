<?php
session_start();
session_unset();      // removes everything stored in the session
session_destroy();    // ends the session
header("Location: ../View/Pages/AdminLogin.php");
exit();
?>