<?php include "../../control/login_control.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <title>DengueCare - Login</title>
    <link rel="stylesheet" href="sadid.css">
</head>

<body>

    <h2 align="center">DengueCare Login</h2>

    <p align="right">
        <a href="../../Homepage/View/home.php">Home</a> |
        <a href="../../Register/View/home.php">Register</a>
    </p>

    <form id="loginForm" action="" method="post" novalidate>

        <fieldset>
            <legend>Account Details</legend>

            <table>

                <tr>
                    <td>
                        <label for="username">Username or Email:</label>
                    </td>
                    <td>
                        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username); ?>">
                        <span id="username-error" class="validation-message"><?php echo $usernameError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="password">Password:</label>
                    </td>
                    <td>
                        <input type="password" id="password" name="password">
                        <span id="password-error" class="validation-message"><?php echo $passwordError; ?></span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <label for="role">Account Type:</label>
                    </td>
                    <td>
                        <select id="role" name="role">

                            <option value="">Select</option>
                            <option value="Patient / User" <?php echo ($role === "Patient / User") ? "selected" : ""; ?>>Patient / User</option>
                            <option value="Doctor" <?php echo ($role === "Doctor") ? "selected" : ""; ?>>Doctor</option>
                            <option value="Health Worker" <?php echo ($role === "Health Worker") ? "selected" : ""; ?>>Health Worker</option>
                            <option value="Approved Admin" <?php echo ($role === "Approved Admin") ? "selected" : ""; ?>>Approved Admin</option>

                        </select>

                        <span id="role-error" class="validation-message"><?php echo $roleError; ?></span>
                    </td>
                </tr>

            </table>

            <br>

            <center>
                <input type="submit" name="submit" value="Login">
                <input type="reset" value="Reset">
            </center>

        </fieldset>

        <p id="login-message" class="validation-message"><?php echo $message; ?></p>

    </form>

    <p align="center">
        Need admin access?
        <a href="../../Register/View/admin-access-request.php">
            Request Admin Access
        </a>
    </p>

    <p align="center">
        Authentication requires backend support.
    </p>

</body>
</html>
