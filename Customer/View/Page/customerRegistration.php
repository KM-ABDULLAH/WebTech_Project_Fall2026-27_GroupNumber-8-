<?php
include "../../Controller/CustomerRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <title>Customer Registration</title>
    <link rel="stylesheet" href="../Design/customer.css">
</head> 

<body>
     <img src="../Image/logo.png" id="logo" alt="ParcelPaiso logo">

    <div class = "header">
        <h1>Customer Registration</h1>
        <p>Create an account to book and track your parcels</p>
    </div>
    <div class ="topnav">
        <a href="customerRegistration.php" class="active">Registration</a>

    </div>
    <form id="registerForm" method="post" action="" novalidate>
        <fieldset>
            <legend>Personal Information</legend>
            <table>
                <tr>
                    <td><label for = "fullName">Full Name:</label></td>
                    <td><input type = "text" id="fullName" name="fullName" placeholder="Please enter your full name" value="<?php echo htmlspecialchars($FullName); ?>" required>
                    <span class="error" id="FullNameError"><?php echo $FullNameError; ?></span></td>
                </tr>
                <tr>
                    <td><label for = "email">Email:</label></td>
                    <td><input type = "email" id="email" name="email" placeholder="you@example.com" value="<?php echo htmlspecialchars($Email); ?>" required>
                     <span class="error" id="EmailError"><?php echo $EmailError; ?></span></td>
                </tr>
                <tr>
                    <td><label for = "phone">Phone Number:</label></td>
                    <td><input type = "tel" id="phone" name="phone" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" value="<?php echo htmlspecialchars($Phone); ?>" required>
                     <span class="error" id="PhoneError"><?php echo $PhoneError; ?></span></td>
                </tr>
                <tr>
                    <td><label for = "dob">Date of Birth:</label></td>
                    <td><input type = "date" id="dob" name="dob" value="<?php echo htmlspecialchars($Dob); ?>">
                     <span class="error" id="DobError"><?php echo $DobError; ?></span></td>
                </tr>
                <tr>
                    <td>Gender:</td>
                    <td>
                        <input type="radio" id = "male" name = "gender" value="male" <?php if ($Gender == "male") echo "checked"; ?>><label for="male">Male</label>
                        <input type="radio" id = "female" name = "gender" value="female" <?php if ($Gender == "female") echo "checked"; ?>><label for="female">Female</label>
                         <span class="error" id="GenderError"><?php echo $GenderError; ?></span>

                    </td>
                    </tr>
                <tr>
                    <td><label for = "city">City:</label></td>
                    <td>
                        <select id="city" name="city" required>
                            <option value="">Select city</option>
                            <option value="dhaka" <?php if ($City == "dhaka") echo "selected"; ?>>Dhaka</option>
                            <option value="chittagong" <?php if ($City == "chittagong") echo "selected"; ?>>Chittagong</option>
                            <option value="rajshahi" <?php if ($City == "rajshahi") echo "selected"; ?>>Rajshahi</option>
                            <option value="rangpur" <?php if ($City == "rangpur") echo "selected"; ?>>Rangpur</option>
                            <option value="mymensingh" <?php if ($City == "mymensingh") echo "selected"; ?>>Mymensingh</option>
                            <option value="sylhet" <?php if ($City == "sylhet") echo "selected"; ?>>Sylhet</option>
                            <option value="khulna" <?php if ($City == "khulna") echo "selected"; ?>>Khulna</option>
                            <option value="barisal" <?php if ($City == "barisal") echo "selected"; ?>>Barisal</option>
                        </select>
                          <span class="error" id="CityError"><?php echo $CityError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for = "address">Address:</label></td>
                    <td><textarea id = "address" name="address" rows="4" cols="30" placeholder="House, Road, Area"><?php echo htmlspecialchars($Address); ?></textarea>
                     <span class="error" id="AddressError"><?php echo $AddressError; ?></span></td>
                </tr>
                </table>
                </fieldset>

                <fieldset>
                    <legend>Account Information</legend>
                    <table>
                        <tr>
                            <td><label for="username">Username:</label></td>
                            <td><input type= "text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" oninput="checkUser()" required>
                              <span id="userresponse" class="error">
                                <?php echo $UserNameError; ?>
                            </span></td>
                        </tr>
                        <tr>
                            <td><label for="password">Password:</label></td>
                            <td><input type="password" id="password" name="password" minlength="8" required>
                             <span class="error" id="PasswordError"><?php echo $PasswordError; ?></span></td>
                        </tr>
                        <tr>
                            <td><label for="confirmPassword">Confirm Password:</label></td>
                            <td><input type="password" id="confirmPassword" name="confirmPassword" minlength="8" required>
                             <span class="error" id="ConfirmError"><?php echo $ConfirmError; ?></span></td>
                        </tr>
                    </table>
                </fieldset>

                <p>
                    <input type="checkbox" id="terms" name="terms" <?php if ($Terms) echo "checked"; ?> required>
                    <label for="terms">I agree to the terms and conditions</label>
                     <span class="error" id="TermsError"><?php echo $TermsError; ?></span>
                </p>

                <button type="submit" class="btn">Register</button>
                <button type="reset">Clear</button>
                <p> Already have an account? <a href="customerLogin.php">Login here</a></p>
                </form>
                

                <div class="footer">
                <h5>Created By Sumaita Tasnim</h5>
                </div>

                  <script src="../JS/customerScript.js"></script>
</body>
</html>