<?php
include "../../Controller/AdminRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/AdminStyle.css">
    <title>Admin Registration</title>
</head>
<body>
    <div class="logobox">
        <video src="../Design/logo.mp4" poster="../Design/logo.png" id="logo" autoplay muted playsinline></video>
    </div>

    <h1>Admin Registration</h1>
    <form method="post" action="">
        <fieldset>
            <legend>Admin Registration</legend>
            <table>
                <tr>
                    <td><label for="AdminName">Name: </label></td>
                    <td>
                        <input type="text" name="AdminName" id="AdminName" placeholder="Enter Your Name" value="<?php echo htmlspecialchars($Name); ?>">
                        <p id="NameError"><?php echo $NameError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="AdminEmail">Email: </label></td>
                    <td>
                        <input type="text" name="AdminEmail" id="AdminEmail" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($Email); ?>" oninput="checkEmail()">
                        <p id="EmailError"><?php echo $EmailError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="AdminPhone">Phone: </label></td>
                    <td>
                        <input type="text" name="AdminPhone" id="AdminPhone" placeholder="Enter Your Phone Number" value="<?php echo htmlspecialchars($Phone); ?>">
                        <p id="PhoneError"><?php echo $PhoneError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" name="AdminGender" id="Male" value="Male" <?php if($Gender == "Male") echo "checked"; ?>>Male
                        <input type="radio" name="AdminGender" id="Female" value="Female" <?php if($Gender == "Female") echo "checked"; ?>>Female
                        <input type="radio" name="AdminGender" id="Other" value="Other" <?php if($Gender == "Other") echo "checked"; ?>>Other
                        <p id="GenderError"><?php echo $GenderError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="AdminPassword">Password:</label></td>
                    <td>
                        <input type="password" name="AdminPassword" id="AdminPassword" placeholder="Enter Your Password">
                        <p id="PasswordError"><?php echo $PasswordError; ?></p>
                    </td>
                </tr>
                <tr>
                    <td><label for="ConfirmPassword">Confirm Password: </label></td>
                    <td>
                        <input type="password" name="ConfirmPassword" id="ConfirmPassword" placeholder="Re-enter Your Password">
                        <p id="ConfirmError"><?php echo $ConfirmError; ?></p>
                    </td>
                </tr>
            </table>
        </fieldset>

        <p id="FormMessage"><?php echo $Message; ?></p>

        <div class="buttons">
            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset">
        </div>
        <div class="loginlink">Already have an account? <a href="AdminLogin.php">Login</a></div>
    </form>
    <script src="../JS/AdminValidation.js"></script>
    <script src="../JS/checkEmail.js"></script>
</body>
</html>