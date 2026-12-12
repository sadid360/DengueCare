<?php

$nameError=$genderError=$emailError=$dobError=$phoneError=$addressError=$allergyError=$usernameError=$passwordError=$confirmError=$declarationError=$hasError=$message="";

$fullname=$gender=$email=$dob=$phone=$address=$allergy=$allergy_details=$medical_history=$previous_medication=$current_medication=$username=$password=$confirm_password="";

if (isset($_POST["submit"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $gender = $_POST["gender"] ?? "";
    $email = trim($_POST["email"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $allergy = $_POST["allergy"] ?? "";
    $allergy_details = trim($_POST["allergy_details"] ?? "");
    $medical_history = trim($_POST["medical_history"] ?? "");
    $previous_medication = trim($_POST["previous_medication"] ?? "");
    $current_medication = trim($_POST["current_medication"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    $errors = array();

    if (empty($fullname)) {
        $nameError = "Full name is required.";
        $hasError=1;
    } elseif (strlen($fullname) < 3) {
        $nameError = "Full name must contain at least 3 characters.";
        $hasError=1;
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $fullname)) {
        $nameError = "Name must contain only letters and spaces.";
        $hasError=1;
    }

    if (empty($gender)) {
        $genderError = "Please select your gender.";
        $hasError=1;
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Invalid gender selection.";
        $hasError=1;
    }

    if (empty($email)) {
        $emailError = "Email is required.";
        $hasError=1;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = "Invalid email format.";
        $hasError=1;
    }

    if (empty($dob)) {
        $dobError = "Date of birth is required.";
        $hasError=1;
    } elseif (!preg_match("/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/", $dob, $matches) || !checkdate((int)$matches[2], (int)$matches[3], (int)$matches[1])) {
        $dobError = "Enter a valid calendar date.";
        $hasError=1;
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError=1;
    } elseif (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $phoneError = "Phone number must be a valid 11-digit BD mobile number.";
        $hasError=1;
    }

    if (empty($address)) {
        $addressError = "Address is required.";
        $hasError=1;
    } elseif (strlen($address) < 5) {
        $addressError = "Address must contain at least 5 characters.";
        $hasError=1;
    }

    if (empty($allergy)) {
        $allergyError = "Please select Yes or No for allergies.";
        $hasError=1;
    } elseif (!in_array($allergy, ["Yes", "No"], true)) {
        $allergyError = "Invalid allergy selection.";
        $hasError=1;
    }

    if (empty($username)) {
        $usernameError = "Username is required.";
        $hasError=1;
    } elseif (strlen($username) < 4) {
        $usernameError = "Username must contain at least 4 characters.";
        $hasError=1;
    } elseif (!ctype_alnum($username)) {
        $usernameError = "Username must contain only letters and numbers.";
        $hasError=1;
    }

    if (empty($password)) {
        $passwordError = "Password is required.";
        $hasError=1;
    } elseif (strlen($password) < 6) {
        $passwordError = "Password must contain at least 6 characters.";
        $hasError=1;
    }

    if (empty($confirm_password)) {
        $confirmError = "Confirm password is required.";
        $hasError=1;
    } elseif (strcmp($password, $confirm_password) !== 0) {
        $confirmError = "Passwords do not match.";
        $hasError=1;
    }

    if (!isset($_POST["declaration"])) {
        $declarationError = "Please confirm that the information is accurate.";
        $hasError=1;
    }

    if (empty($hasError)) {
        $message = "Patient registration information is valid.";
        // header("Location: ../view/submit.php");
    } else {
        $message = "Please correct the errors shown above.";
    }

}

?>