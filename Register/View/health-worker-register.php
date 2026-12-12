<?php include "../../control/health_worker_registration_control.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Health Worker Registration - DengueCare</title>
    <link rel="stylesheet" href="sadid.css">
</head>
<body>
    <center>
        <h2>DengueCare - Health Worker Registration</h2>
    </center>
    <p align="center">
        <a href="home.php">Registration Options</a> |
        <a href="../../Homepage/View/home.php">Home</a> |
        <a href="../../Login/View/login.php">Login</a>
    </p>
    <form action="" method="post" novalidate>
        <fieldset>
            <legend>Personal Information</legend>
            <table>
                <tr>
                    <td><label for="fullname">Full Name:</label></td>
                    <td><input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>"><span class="validation-message"><?php echo $nameError; ?></span></td>
                    <td><label>Gender:</label></td>
                    <td>
                        <input type="radio" id="male" name="gender" value="Male" <?php echo ($gender === "Male") ? "checked" : ""; ?>><label for="male">Male</label>
                        <input type="radio" id="female" name="gender" value="Female" <?php echo ($gender === "Female") ? "checked" : ""; ?>><label for="female">Female</label>
                        <input type="radio" id="other" name="gender" value="Other" <?php echo ($gender === "Other") ? "checked" : ""; ?>><label for="other">Other</label>
                        <span class="validation-message"><?php echo $genderError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="email">Email:</label></td>
                    <td><input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>"><span class="validation-message"><?php echo $emailError; ?></span></td>
                    <td><label for="phone">Phone:</label></td>
                    <td><input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>"><span class="validation-message"><?php echo $phoneError; ?></span></td>
                </tr>
                <tr>
                    <td><label for="address">Present Address:</label></td>
                    <td><textarea id="address" name="address" rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea><span class="validation-message"><?php echo $addressError; ?></span></td>
                </tr>
            </table>
        </fieldset>
        <br>
        <fieldset>
            <legend>Work Information</legend>
            <table>
                <tr>
                    <td><label for="designation">Designation:</label></td>
                    <td>
                        <select id="designation" name="designation">
                            <option value=""> Select </option>
                            <option value="Health Assistant" <?php echo ($designation === "Health Assistant") ? "selected" : ""; ?>>Health Assistant</option>
                            <option value="Community Health Worker" <?php echo ($designation === "Community Health Worker") ? "selected" : ""; ?>>Community Health Worker</option>
                            <option value="Field Supervisor" <?php echo ($designation === "Field Supervisor") ? "selected" : ""; ?>>Field Supervisor</option>
                            <option value="Other" <?php echo ($designation === "Other") ? "selected" : ""; ?>>Other</option>
                        </select>
                        <span class="validation-message"><?php echo $designationError; ?></span>
                    </td>
                    <td><label for="organization">Organization:</label></td>
                    <td><input type="text" id="organization" name="organization" value="<?php echo htmlspecialchars($organization); ?>"><span class="validation-message"><?php echo $organizationError; ?></span></td>
                </tr>
                <tr>
                    <td><label for="workerid">Employee ID:</label></td>
                    <td><input type="text" id="workerid" name="workerid" value="<?php echo htmlspecialchars($workerid); ?>"><span class="validation-message"><?php echo $workeridError; ?></span></td>
                    <td><label for="education">Education / Training:</label></td>
                    <td><input type="text" id="education" name="education" value="<?php echo htmlspecialchars($education); ?>"><span class="validation-message"><?php echo $educationError; ?></span></td>
                </tr>
                <tr>
                    <td><label for="experience">Years of Experience:</label></td>
                    <td><input type="number" id="experience" name="experience" min="0" max="50" value="<?php echo htmlspecialchars($experience); ?>"><span class="validation-message"><?php echo $experienceError; ?></span></td>
                </tr>
            </table>
        </fieldset>
        <br>
        <fieldset>
            <legend>Assigned Area (area where you will update dengue cases)</legend>
            <table>
                <tr>
                    <td><label for="division">Division:</label></td>
                    <td>
                        <select id="division" name="division">
                            <option value=""> Select </option>
                            <option value="Dhaka" <?php echo ($division === "Dhaka") ? "selected" : ""; ?>>Dhaka</option>
                            <option value="Chattogram" <?php echo ($division === "Chattogram") ? "selected" : ""; ?>>Chattogram</option>
                            <option value="Rajshahi" <?php echo ($division === "Rajshahi") ? "selected" : ""; ?>>Rajshahi</option>
                            <option value="Khulna" <?php echo ($division === "Khulna") ? "selected" : ""; ?>>Khulna</option>
                            <option value="Barishal" <?php echo ($division === "Barishal") ? "selected" : ""; ?>>Barishal</option>
                            <option value="Sylhet" <?php echo ($division === "Sylhet") ? "selected" : ""; ?>>Sylhet</option>
                            <option value="Rangpur" <?php echo ($division === "Rangpur") ? "selected" : ""; ?>>Rangpur</option>
                            <option value="Mymensingh" <?php echo ($division === "Mymensingh") ? "selected" : ""; ?>>Mymensingh</option>
                        </select>
                        <span class="validation-message"><?php echo $divisionError; ?></span>
                    </td>
                    <td><label for="district">District:</label></td>
                    <td><input type="text" id="district" name="district" value="<?php echo htmlspecialchars($district); ?>"><span class="validation-message"><?php echo $districtError; ?></span></td>
                </tr>
                <tr>
                    <td><label for="area">Upazila / Ward / Area:</label></td>
                    <td><input type="text" id="area" name="area" value="<?php echo htmlspecialchars($area); ?>"><span class="validation-message"><?php echo $areaError; ?></span></td>
                </tr>
            </table>
        </fieldset>
        <br>
        <fieldset>
            <legend>Account Details</legend>
            <table>
                <tr>
                    <td><label for="username">Username:</label></td>
                    <td><input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>"><span class="validation-message"><?php echo $usernameError; ?></span></td>
                    <td><label for="password">Password:</label></td>
                    <td><input type="password" id="password" name="password"><span class="validation-message"><?php echo $passwordError; ?></span></td>
                </tr>
                <tr>
                    <td><label for="confirm">Confirm Password:</label></td>
                    <td><input type="password" id="confirm" name="confirm"><span class="validation-message"><?php echo $confirmError; ?></span></td>
                    <td><label for="question">Security Question:</label></td>
                    <td>
                        <select id="question" name="question">
                            <option value=""> Select </option>
                            <option value="pet" <?php echo ($question === "pet") ? "selected" : ""; ?>>What was the name of your first pet?</option>
                            <option value="school" <?php echo ($question === "school") ? "selected" : ""; ?>>What was the name of your primary school?</option>
                            <option value="city" <?php echo ($question === "city") ? "selected" : ""; ?>>In which city were you born?</option>
                            <option value="friend" <?php echo ($question === "friend") ? "selected" : ""; ?>>What is your best friend's name?</option>
                        </select>
                        <span class="validation-message"><?php echo $questionError; ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="answer">Answer:</label></td>
                    <td><input type="text" id="answer" name="answer" value="<?php echo htmlspecialchars($answer); ?>"><span class="validation-message"><?php echo $answerError; ?></span></td>
                </tr>
            </table>
        </fieldset>
        <br>
        <fieldset>
            <legend>Confirmation</legend>
            <table>
                <tr>
                    <td>
                        <input type="checkbox" id="agree1" name="agree1" <?php echo isset($_POST["agree1"]) ? "checked" : ""; ?>>
                        <label for="agree1">I confirm that my organization and employee ID are correct.</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" id="agree2" name="agree2" <?php echo isset($_POST["agree2"]) ? "checked" : ""; ?>>
                        <label for="agree2">I understand my account will be activated only after Admin approval.</label>
                    </td>
                </tr>
                <tr>
                    <td>
                        <input type="checkbox" id="agree3" name="agree3" <?php echo isset($_POST["agree3"]) ? "checked" : ""; ?>>
                        <label for="agree3">I agree to keep patient and case information confidential.</label>
                    </td>
                </tr>
            </table>
            <span class="validation-message"><?php echo $agreeError; ?></span>
            <br>
            <center>
                <input type="submit" name="submit" value="Submit">
                <input type="reset" value="Reset">
            </center>
        </fieldset>
        <p class="validation-message"><?php echo $message; ?></p>
    </form>
</body>
</html>
