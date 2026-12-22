<?php 
include "../../Controller/rider-registration-controller.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="../css/rider-registration.css">
<script src="../JS/rider-registration.js" defer></script>
    <title>Rider Registration</title>
</head>
<body>

    <div class="container">

        <h1>Rider Registration</h1>
        <p>Create Your Rider Account</p>

        <form id="regiForm" method="post" action=""  >

            <fieldset>
                <legend>Rider Information</legend>

                <table>

                    <tr>
                        <td><label for="riderName">Full Name:</label></td>
                        <td><input type="text" name="riderName" id="riderName" value="<?php echo htmlspecialchars($Name); ?>">
                          <p id="NameError"> </p> 

                          <span class="error">
                            <?php echo $NameError; ?>
                                </span>
                            </td>
                    </tr>

                    <tr>
                        <td><label for="riderEmail">Email:</label></td>
                        <td><input type="email" name="riderEmail" id="riderEmail" value="<?php echo htmlspecialchars($Email);?>" oninput="checkEmail()">
                        <p id="EmailError"> </p> 
                        
                          <span class="error">
                      <?php echo $EmailError; ?>
                     </span>

                     <span id="emailresponse" class="error"></span>
                     
                    </td>
                    </tr>

                    <tr>
                        <td><label for="riderPhone">Phone Number:</label></td>
                        <td><input type="tel" name="riderPhone" id="riderPhone" value="<?php echo htmlspecialchars($Phone);?>">
                         <p id="PhoneError"> </p>
                           
                           <span class="error">
                           <?php echo $PhoneError; ?>
                                </span>
                        </td>
                    </tr>

                    <tr>  
                        <td>Gender :</td>
                        <td>
                            <input type="radio" id="male" name="gender" value="Male">
                            <label for="male">Male</label>

                            <input type="radio" id="female" name="gender" value="Female">
                            <label for="female">Female</label>
                             <p id="GenderError"> </p> 

                              <span class="error">
                     <?php echo $GenderError; ?>
                                  </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="dob">Date of Birth:</label></td>
                        <td><input type="date" name="dob" id="dob" value="<?php echo htmlspecialchars($Dob); ?>">
                         <p id="DobError"> </p>
                        
                            <span class="error">
                        <?php echo $DobError; ?>
                              </span>
                        </td>
                    </tr>

                    <tr>
                        <td>Available Working Shifts:</td>
                        <td>
                            <input type="checkbox" name="shift[]" id="morning" value="Morning">
                            <label for="morning">Morning</label>
                            <br>

                           <input type="checkbox" name="shift[]" id="afternoon" value="Afternoon">
                            <label for="afternoon">Afternoon</label>
                            <br>

                            <input type="checkbox" name="shift[]" id="evening" value="Evening">
                            <label for="evening">Evening</label>
                             <p id="ShiftError"> </p>

                               <span class="error">
                            <?php echo $ShiftError; ?>
                                    </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="riderPassword">Password:</label></td>
                        <td><input type="password" name="riderPassword" id="riderPassword">
                         <p id="PasswordError"> </p>
                          <span class="error">
                          <?php echo $PasswordError; ?>
                          </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="confirmPassword">Confirm Password:</label></td>
                        <td><input type="password"  name="confirmPassword" id="confirmPassword">
                         <p id="ConfirmError"> </p> 
                         <span class="error">
                     <?php echo $ConfirmPasswordError; ?>
                                </span>
                        </td>
                    </tr>

                </table>

                <br>

                <input type="submit" id="submit" value="Signup">
                <input type="reset" id="reset" value="Reset">

            </fieldset>

        </form>

        <p>
            Already have an account?
            <a id="link" href="rider-login.php">Login Here</a>
        </p>

    </div>
              <div class="footer">
        <h5>Created By Farhan Hasin Sijan</h5>
    </div>
</body>
</html>
