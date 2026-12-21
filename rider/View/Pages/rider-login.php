<?php 
include "../../Controller/rider-login-controller.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link rel="stylesheet" href="../css/rider-login.css">
<script src="../JS/rider-login.js" defer></script>
    <title>Rider Login</title>

</head>
<body>
    <div class="container">
        <h1>Rider Login</h1>
        <p>Login To Your Rider Account</p>
        <form id="LoginForm"  method="post" action="" >
            <fieldset>
                <legend>Login Information</legend>
                <table>
                    <tr>
                        <td>
                            <label for="riderEmail">Email</label>
                        </td>
                        <td>
                            <input type="email" id="riderEmail" name="riderEmail" value="<?php echo htmlspecialchars($Email); ?>">
                            <p id="EmailError"></p>

                            <span class="error">
                                <?php echo $EmailError;?>
                          </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <label for="riderPassword">Password</label>
                        </td>
                        <td>
                            <input type="password" id="riderPassword" name="riderPassword" value="<?php echo $Password ?>">
                            <p id="PasswordError"></p>
                            <span class="error">
                                <?php echo $PasswordError?>
                                </span>
                        </td>

                       
                    </tr>

                     
                </table>

                <P>
                             <input type="checkbox" id="remember" name="remember"
                             <?php if($Remember) echo "checked"; ?>>

                             Remember ME
                        </p>

                <br>
                <input type="submit" id="submit" value="Login">
                <input type="reset" id="reset" value="Reset">
            </fieldset>
        </form>

        <p class="error" style="color : red;">
            <?php echo $Message; ?>
</p>

        <p>Dont have an account? <a href="rider-registration.php">Register here</a></p>

    </div>
    <div class="footer">
        <h5>Created By Farhan Hasin Sijan</h5>
    </div>
</body>
</html>