<?php

$nameError=$genderError=$dobError=$phoneError=$addressError=$degreeError=$specializationError=$bmdcError=$experienceError=$institutionError=$workplaceError=$chamberError=$consultationError=$daysError=$hoursError=$usernameError=$passwordError=$declarationError=$hasError=$message="";

$fullname=$gender=$dob=$phone=$address=$degree=$specialization=$bmdc=$experience=$institution=$workplace=$chamber=$consultation=$days=$hours=$username=$password=$declaration="";

if (isset($_POST["submit"])) {

    $fullname = trim($_POST["fullname"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $degree = trim($_POST["degree"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $bmdc = trim($_POST["bmdc"] ?? "");
    $experience = trim($_POST["experience"] ?? "");
    $institution = trim($_POST["institution"] ?? "");
    $workplace = trim($_POST["workplace"] ?? "");
    $chamber = trim($_POST["chamber"] ?? "");
    $consultation = trim($_POST["consultation"] ?? "");
    $days = trim($_POST["days"] ?? "");
    $hours = trim($_POST["hours"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $declaration = isset($_POST["declaration"]) ? "on" : "";

    if (empty($fullname)) {
        $nameError = "Name is required.";
        $hasError = 1;
    } elseif (strlen($fullname) < 3 || !preg_match("/^[A-Za-z ]+$/", $fullname)) {
        $nameError = "Enter a valid name (minimum 3 letters).";
        $hasError = 1;
    }

    if (empty($gender)) {
        $genderError = "Select your gender.";
        $hasError = 1;
    } elseif (!in_array($gender, ["Male", "Female", "Other"], true)) {
        $genderError = "Invalid gender selected.";
        $hasError = 1;
    }

    if (empty($dob)) {
        $dobError = "Date of birth is required.";
        $hasError = 1;
    } else {
        $dobParts = explode("-", $dob);
        if (count($dobParts) !== 3 || !checkdate((int)$dobParts[1], (int)$dobParts[2], (int)$dobParts[0])) {
            $dobError = "Enter a valid date of birth.";
            $hasError = 1;
        } else {
            $birthDate = new DateTime($dob);
            $today = new DateTime();
            $age = $today->diff($birthDate)->y;
            if ($birthDate > $today || $age < 18) {
                $dobError = "Doctor must be at least 18 years old.";
                $hasError = 1;
            }
        }
    }

    if (empty($phone)) {
        $phoneError = "Phone number is required.";
        $hasError = 1;
    } elseif (!ctype_digit($phone) || !preg_match("/^01[3-9][0-9]{8}$/D", $phone)) {
        $phoneError = "Enter a valid 11-digit phone number.";
        $hasError = 1;
    }

    if (empty($address) || strlen($address) < 8) {
        $addressError = "Enter your address (minimum 8 characters).";
        $hasError = 1;
    }

    if (empty($degree)) {
        $degreeError = "Select your degree.";
        $hasError = 1;
    } elseif (!in_array($degree, ["MBBS", "BDS", "Other"], true)) {
        $degreeError = "Invalid medical degree.";
        $hasError = 1;
    }

    if (empty($specialization)) {
        $specializationError = "Enter your specialization.";
        $hasError = 1;
    }

    if (empty($bmdc)) {
        $bmdcError = "BMDC registration number is required.";
        $hasError = 1;
    } elseif (!preg_match("/^[A-Za-z0-9\/-]{4,20}$/", $bmdc)) {
        $bmdcError = "Enter a valid BMDC number.";
        $hasError = 1;
    }

    if ($experience === "") {
        $experienceError = "Years of experience is required.";
        $hasError = 1;
    } elseif (!is_numeric($experience) || filter_var($experience, FILTER_VALIDATE_INT) === false || (int)$experience < 0) {
        $experienceError = "Enter valid experience.";
        $hasError = 1;
    }

    if (empty($institution)) {
        $institutionError = "Enter your institution.";
        $hasError = 1;
    }

    if (empty($workplace)) {
        $workplaceError = "Enter your workplace.";
        $hasError = 1;
    }

    if (empty($chamber)) {
        $chamberError = "Enter your chamber address.";
        $hasError = 1;
    }

    if (empty($consultation)) {
        $consultationError = "Select consultation type.";
        $hasError = 1;
    } elseif (!in_array($consultation, ["In-person", "Online", "Both"], true)) {
        $consultationError = "Invalid consultation type.";
        $hasError = 1;
    }

    if (empty($days)) {
        $daysError = "Enter available days.";
        $hasError = 1;
    }

    if (empty($hours)) {
        $hoursError = "Enter available hours.";
        $hasError = 1;
    }

    if (empty($username)) {
        $usernameError = "Username is required.";
        $hasError = 1;
    } elseif (strlen($username) < 4 || !ctype_alnum($username)) {
        $usernameError = "Username must contain at least 4 alphanumeric characters.";
        $hasError = 1;
    }

    if (empty($password) && $password !== "0") {
        $passwordError = "Password is required.";
        $hasError = 1;
    } elseif (strlen($password) < 8 || !preg_match("/[A-Z]/", $password) || !preg_match("/[a-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $passwordError = "Password needs 8 characters, uppercase, lowercase and a number.";
        $hasError = 1;
    }

    if (!isset($_POST["declaration"])) {
        $declarationError = "Please accept the declaration.";
        $hasError = 1;
    }

    if (empty($hasError)) {
        $message = "Registration Successful! Doctor details are valid and pending verification.";
    } else {
        $message = "Please correct the errors above.";
    }

}

?>
]