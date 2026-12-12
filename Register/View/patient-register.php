<?php include "../../control/patient_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>DengueCare - Patient Registration</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h2 align="center">Patient Registration</h2>

    <p align="center">
        <a href="home.php">Registration Options</a> |
        <a href="../../Homepage/View/home.php">Home</a> |
        <a href="../../Login/View/login.php">Login</a>
    </p>

    <hr>

    <form action="" method="post" novalidate>

        <fieldset>
            <legend>Personal Information</legend>

            <table>
                <tr>
                    <td><label for="fullname">Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
                        <span class="validation-message"><?php echo $nameError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" id="gender_male" name="gender" value="Male" <?php echo ($gender === "Male") ? "checked" : ""; ?>>
                        <label for="gender_male">Male</label>
                        <input type="radio" id="gender_female" name="gender" value="Female" <?php echo ($gender === "Female") ? "checked" : ""; ?>>
                        <label for="gender_female">Female</label>
                        <input type="radio" id="gender_other" name="gender" value="Other" <?php echo ($gender === "Other") ? "checked" : ""; ?>>
                        <label for="gender_other">Other</label>
                        <span class="validation-message"><?php echo $genderError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="email">Email:</label></td>
                    <td>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                        <span class="validation-message"><?php echo $emailError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="dob">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>">
                        <span class="validation-message"><?php echo $dobError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="phone">Phone:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                        <span class="validation-message"><?php echo $phoneError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="address">Address:</label></td>
                    <td>
                        <textarea id="address" name="address" rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea>
                        <span class="validation-message"><?php echo $addressError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Patient Medical History</legend>

            <table>
                <tr>
                    <td><label>Do you have any allergies?</label></td>
                    <td>
                        <input type="radio" id="allergy_yes" name="allergy" value="Yes" <?php echo ($allergy === "Yes") ? "checked" : ""; ?>>
                        <label for="allergy_yes">Yes</label>
                        <input type="radio" id="allergy_no" name="allergy" value="No" <?php echo ($allergy === "No") ? "checked" : ""; ?>>
                        <label for="allergy_no">No</label>
                        <span class="validation-message"><?php echo $allergyError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="allergy_details">Allergy Details:</label></td>
                    <td><textarea id="allergy_details" name="allergy_details" rows="3" cols="30" placeholder="Mention your allergies"><?php echo htmlspecialchars($allergy_details); ?></textarea></td>
                </tr>
                <tr>
                    <td><label for="medical_history">Previous Illnesses or Surgeries:</label></td>
                    <td><textarea id="medical_history" name="medical_history" rows="3" cols="30" placeholder="Describe previous illnesses or surgeries"><?php echo htmlspecialchars($medical_history); ?></textarea></td>
                </tr>
                <tr>
                    <td><label for="previous_medication">Previous Medication:</label></td>
                    <td><textarea id="previous_medication" name="previous_medication" rows="3" cols="30" placeholder="Mention previous medicines"><?php echo htmlspecialchars($previous_medication); ?></textarea></td>
                </tr>
                <tr>
                    <td><label for="current_medication">Current Medication:</label></td>
                    <td><textarea id="current_medication" name="current_medication" rows="3" cols="30" placeholder="Mention medicines you currently take"><?php echo htmlspecialchars($current_medication); ?></textarea></td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Account Details</legend>

            <table>
                <tr>
                    <td><label for="username">Username:</label></td>
                    <td>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
                        <span class="validation-message"><?php echo $usernameError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password">
                        <span class="validation-message"><?php echo $passwordError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="confirm_password">Confirm Password:</label></td>
                    <td>
                        <input type="password" id="confirm_password" name="confirm_password">
                        <span class="validation-message"><?php echo $confirmError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Confirmation</legend>

            <p>
                <input type="checkbox" id="declaration" name="declaration" <?php echo isset($_POST["declaration"]) ? "checked" : ""; ?>>
                <label for="declaration">I confirm that the information provided is accurate.</label>
                <span class="validation-message"><?php echo $declarationError; ?></span>
            </p>

            <p align="center">
                <input type="submit" name="submit" value="Submit">
                <input type="reset" value="Reset">
            </p>
        </fieldset>

        <p class="validation-message"><?php echo $message; ?></p>

    </form>

    <hr>

    <p align="center">
        DengueCare | Dengue Awareness & Care System | 2026
        <br>
        Prototype only: Saving accounts and matching passwords require backend logic.
        <br>
    </p>

</body>
</html>
