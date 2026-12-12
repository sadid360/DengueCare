<?php include "../../control/doctor_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>DengueCare - Doctor Registration</title>
    <link rel="stylesheet" href="sadid.css">
</head>

<body>

    <div class="fixed-heading">
        <center>
            <h2>Doctor Registration</h2>
        </center>

        <p class="navigation" align="right">
            <a href="home.php">Registration Options</a> |
            <a href="../../Homepage/View/home.php">Home</a> |
            <a href="../../Login/View/login.php">Login</a>
        </p>
    </div>

    <form id="doctorForm" action="" method="post" novalidate>

        <fieldset>
            <legend>Personal Information</legend>

            <table>
                <tr>
                    <td><label for="fullname">Name:</label></td>
                    <td>
                        <input type="text" id="fullname" name="fullname"
                               value="<?php echo htmlspecialchars($fullname); ?>">
                        <span id="name-error" class="validation-message"><?php echo $nameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td>Gender:</td>
                    <td>
                        <input type="radio" name="gender" value="Male"
                               <?php echo ($gender === "Male") ? "checked" : ""; ?>> Male

                        <input type="radio" name="gender" value="Female"
                               <?php echo ($gender === "Female") ? "checked" : ""; ?>> Female

                        <input type="radio" name="gender" value="Other"
                               <?php echo ($gender === "Other") ? "checked" : ""; ?>> Other

                        <span id="gender-error" class="validation-message"><?php echo $genderError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="dob">Date of Birth:</label></td>
                    <td>
                        <input type="date" id="dob" name="dob"
                               max="2026-10-31"
                               value="<?php echo htmlspecialchars($dob); ?>">
                        <span id="dob-error" class="validation-message"><?php echo $dobError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="phone">Phone:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone"
                               value="<?php echo htmlspecialchars($phone); ?>">
                        <span id="phone-error" class="validation-message"><?php echo $phoneError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="address">Address:</label></td>
                    <td>
                        <textarea id="address" name="address"
                                  rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea>
                        <span id="address-error" class="validation-message"><?php echo $addressError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Professional Information</legend>

            <table>
                <tr>
                    <td><label for="degree">Medical Degree:</label></td>
                    <td>
                        <select id="degree" name="degree">
                            <option value="">Select</option>
                            <option value="MBBS" <?php echo ($degree === "MBBS") ? "selected" : ""; ?>>MBBS</option>
                            <option value="BDS" <?php echo ($degree === "BDS") ? "selected" : ""; ?>>BDS</option>
                            <option value="Other" <?php echo ($degree === "Other") ? "selected" : ""; ?>>Other</option>
                        </select>
                        <span id="degree-error" class="validation-message"><?php echo $degreeError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="specialization">Specialization:</label></td>
                    <td>
                        <input type="text" id="specialization"
                               name="specialization"
                               value="<?php echo htmlspecialchars($specialization); ?>">
                        <span id="specialization-error" class="validation-message"><?php echo $specializationError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="bmdc">BMDC Registration Number:</label></td>
                    <td>
                        <input type="text" id="bmdc" name="bmdc"
                               value="<?php echo htmlspecialchars($bmdc); ?>">
                        <span id="bmdc-error" class="validation-message"><?php echo $bmdcError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="experience">Years of Experience:</label></td>
                    <td>
                        <input type="number" id="experience"
                               name="experience" min="0"
                               value="<?php echo htmlspecialchars($experience); ?>">
                        <span id="experience-error" class="validation-message"><?php echo $experienceError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="institution">Medical Institution:</label></td>
                    <td>
                        <input type="text" id="institution"
                               name="institution"
                               value="<?php echo htmlspecialchars($institution); ?>">
                        <span id="institution-error" class="validation-message"><?php echo $institutionError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Workplace &amp; Availability</legend>

            <table>
                <tr>
                    <td><label for="workplace">Hospital / Clinic:</label></td>
                    <td>
                        <input type="text" id="workplace" name="workplace"
                               value="<?php echo htmlspecialchars($workplace); ?>">
                        <span id="workplace-error" class="validation-message"><?php echo $workplaceError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="chamber">Chamber Address:</label></td>
                    <td>
                        <textarea id="chamber" name="chamber"
                                  rows="3" cols="30"><?php echo htmlspecialchars($chamber); ?></textarea>
                        <span id="chamber-error" class="validation-message"><?php echo $chamberError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="consultation">Consultation Type:</label></td>
                    <td>
                        <select id="consultation" name="consultation">
                            <option value="">Select</option>
                            <option value="In-person" <?php echo ($consultation === "In-person") ? "selected" : ""; ?>>In-person</option>
                            <option value="Online" <?php echo ($consultation === "Online") ? "selected" : ""; ?>>Online</option>
                            <option value="Both" <?php echo ($consultation === "Both") ? "selected" : ""; ?>>Both</option>
                        </select>
                        <span id="consultation-error" class="validation-message"><?php echo $consultationError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="days">Available Days:</label></td>
                    <td>
                        <input type="text" id="days" name="days"
                               value="<?php echo htmlspecialchars($days); ?>">
                        <span id="days-error" class="validation-message"><?php echo $daysError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="hours">Available Hours:</label></td>
                    <td>
                        <input type="text" id="hours" name="hours"
                               value="<?php echo htmlspecialchars($hours); ?>">
                        <span id="hours-error" class="validation-message"><?php echo $hoursError; ?></span>
                    </td>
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
                        <input type="text" id="username" name="username"
                               value="<?php echo htmlspecialchars($username); ?>">
                        <span id="username-error" class="validation-message"><?php echo $usernameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td><label for="password">Password:</label></td>
                    <td>
                        <input type="password" id="password" name="password">
                        <span id="password-error" class="validation-message"><?php echo $passwordError; ?></span>
                    </td>
                </tr>
            </table>
        </fieldset>

        <br>

        <fieldset>
            <legend>Confirmation</legend>

            <p>
                <input type="checkbox" id="declaration"
                       name="declaration"
                       <?php echo ($declaration === "on") ? "checked" : ""; ?>>

                <label for="declaration">
                    I confirm that the information provided is accurate.
                </label>

                <span id="declaration-error" class="validation-message"><?php echo $declarationError; ?></span>
            </p>

            <center>
                <input type="submit" name="submit" value="Submit">
                <input type="reset" value="Reset">
            </center>
        </fieldset>

        <p id="doctor-message" class="validation-message"><?php echo $message; ?></p>

    </form>

    <p align="center">
        Doctor details should be verified before account activation.
    </p>

</body>
</html>
