<?php

$usernameError=$passwordError=$roleError=$hasError=$message="";

$username=$password=$role="";

if (isset($_POST["submit"])) {

    $username = trim(is_string($_POST["username"] ?? null) ? $_POST["username"] : "");
    $password = is_string($_POST["password"] ?? null) ? $_POST["password"] : "";
    $role = trim(is_string($_POST["role"] ?? null) ? $_POST["role"] : "");

    if (empty($username)) {
        $usernameError = "Username or Email is required.";
        $hasError=1;
    } elseif (str_contains($username, "@") && (!filter_var($username, FILTER_VALIDATE_EMAIL) || !preg_match("/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/", $username))) {
        $usernameError = "Enter a valid email address.";
        $hasError=1;
    }

    if (empty($password) && $password !== "0") {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError=1;
    }

    if (empty($role)) {
        $roleError = "Please select your account type.";
        $hasError=1;
    } elseif (!in_array($role, ["Patient / User", "Doctor", "Health Worker", "Approved Admin"], true)) {
        $roleError = "Invalid account type.";
        $hasError=1;
    }

    if (empty($hasError)) {
        $message = "Login information is valid. Backend authentication is required.";
    } else {
        $message = "Please correct the errors shown above.";
    }

}

?>
