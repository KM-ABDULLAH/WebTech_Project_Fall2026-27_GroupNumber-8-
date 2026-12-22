<?php
include "../../Controller/AdminLoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <title>Admin Login</title>
</head>
<body>
    <div class="logobox">
        <video src="../Design/logo.mp4" poster="../Design/logo.png" id="logo" autoplay muted playsinline></video>
    </div>

    <h1>Admin Login</h1>
    <form method="post" action="">
        <fieldset>
            <legend>Login Information</legend>
            <table>
                <tr>
                    <td><label for="AdminEmail">Email : </label></td>
                    <td>
                        <input type="text" name="AdminEmail" id="AdminEmail" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($Email); ?>">
                        <p id="EmailError"><?php echo $EmailError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="AdminPassword">Password : </label></td>
                    <td>
                        <input type="password" name="AdminPassword" id="AdminPassword" placeholder="Enter Password">
                        <p id="PasswordError"><?php echo $PasswordError; ?></p>
                    </td>
                </tr>
            </table>
            <div class="options">
                <div>
                    <input type="checkbox" id="remember" name="remember" <?php if($Remember) echo "checked"; ?>>
                    <label for="remember"> Remember me </label>
                </div>
                <a href="#"> Forgot password? </a>
            </div>
        </fieldset>

        <p id="LoginError"><?php echo $Message; ?></p>
        <p id="SuccessMessage"><?php echo $Success; ?></p>

        <div class="buttons">
            <input type="submit" id="submit" value="Login">
        </div>
        <div class="loginlink"> Don't have an account? <a href="AdminRegistration.php">Register</a> </div>
    </form>
    <script src="../JS/AdminLogin.js"></script>
</body>
</html>