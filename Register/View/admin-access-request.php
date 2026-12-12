<?php include "../../control/admin_access_control.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <title>DengueCare - Admin Access Request</title>
    <link rel="stylesheet" href="sadid.css">
</head>

<body>

    <center>
        <h2>Admin Access Request</h2>
    </center>

    <p align="center">
        <a href="home.php">Registration Options</a> |
        <a href="../../Homepage/View/home.php">Home</a> |
        <a href="../../Login/View/login.php">Login</a>
    </p>

    <form action="" method="post" enctype="multipart/form-data" novalidate>

        <fieldset>
            <legend>Applicant Information</legend>

            <p>
                <label for="fullname">Name:</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo htmlspecialchars($fullname); ?>">
                <span class="validation-message"><?php echo $nameError; ?></span>
            </p>

            <p>
                <label for="email">Official Email:</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                <span class="validation-message"><?php echo $emailError; ?></span>
            </p>

            <p>
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                <span class="validation-message"><?php echo $phoneError; ?></span>
            </p>

            <p>
                <label for="organization">Organization:</label>
                <input type="text" id="organization" name="organization" value="<?php echo htmlspecialchars($organization); ?>">
                <span class="validation-message"><?php echo $organizationError; ?></span>
            </p>

            <p>
                <label for="designation">Current Designation:</label>
                <input type="text" id="designation" name="designation" value="<?php echo htmlspecialchars($designation); ?>">
                <span class="validation-message"><?php echo $designationError; ?></span>
            </p>

            <p>
                <label for="employeeid">Employee ID:</label>
                <input type="text" id="employeeid" name="employeeid" value="<?php echo htmlspecialchars($employeeid); ?>">
                <span class="validation-message"><?php echo $employeeidError; ?></span>
            </p>

        </fieldset>

        <br>

        <fieldset>
            <legend>Access Request</legend>

            <p>
                <label for="role">Requested Role:</label>
                <select id="role" name="role">
                    <option value="">Select</option>
                    <option value="Data Manager" <?php echo ($role === "Data Manager") ? "selected" : ""; ?>>Data Manager</option>
                    <option value="User Manager" <?php echo ($role === "User Manager") ? "selected" : ""; ?>>User Manager</option>
                    <option value="System Administrator" <?php echo ($role === "System Administrator") ? "selected" : ""; ?>>System Administrator</option>
                </select>
                <span class="validation-message"><?php echo $roleError; ?></span>
            </p>

            <p>
                <label for="reason">Reason for Request:</label>
                <textarea id="reason" name="reason" rows="3" cols="30"><?php echo htmlspecialchars($reason); ?></textarea>
                <span class="validation-message"><?php echo $reasonError; ?></span>
            </p>

            <p>
                <label for="document">Supporting Document:</label>
                <input type="file" id="document" name="document">
                <span class="validation-message"><?php echo $documentError; ?></span>
            </p>

        </fieldset>

        <br>

        <fieldset>
            <legend>Confirmation</legend>

            <p>
                <input type="checkbox" id="declaration" name="declaration" <?php echo isset($_POST["declaration"]) ? "checked" : ""; ?>>
                <label for="declaration">
                    I confirm that the information provided is accurate.
                </label>
                <span class="validation-message"><?php echo $declarationError; ?></span>
            </p>

            <center>
                <input type="submit" name="submit" value="Submit">
                <input type="reset" value="Reset">
            </center>

        </fieldset>

        <p class="validation-message"><?php echo $message; ?></p>

    </form>

    <p align="center">
        Admin access is restricted and must be approved by an authorized administrator.
    </p>

</body>
</html>
