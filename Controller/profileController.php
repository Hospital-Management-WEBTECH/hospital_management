<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Controller/validation.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user = getUserById($conn, $_SESSION["user_id"]);

$name = $user["full_name"];
$phone = $user["phone"];
$gender = $user["gender"];
$age = $user["age"];
$specialization = $user["specialization"];

$nameErr = $phoneErr = $genderErr = $ageErr = $specializationErr = "";
$currentErr = $newErr = $confirmErr = "";
$message = "";

if (isset($_GET["saved"])) {
    $message = "Profile saved successfully.";
}

if (isset($_GET["changed"])) {
    $message = "Password changed successfully.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_profile"])) {
    $name = test_input($_POST["name"] ?? "");
    $phone = test_input($_POST["phone"] ?? "");
    $gender = test_input($_POST["gender"] ?? "");
    $age = test_input($_POST["age"] ?? "");
    $specialization = test_input($_POST["specialization"] ?? "");

    if ($name === "") {
        $nameErr = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z-'. ]*$/", $name)) {
        $nameErr = "Only letters and white space allowed";
    }

    if ($phone === "") {
        $phoneErr = "Phone number is required";
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneErr = "Phone must be 11 digits and start with 01";
    }

    if (!in_array($gender, array("Male", "Female", "Other"))) {
        $genderErr = "Gender is required";
    }

    if ($user["role"] == "Patient") {
        if ($age === "") {
            $ageErr = "Age is required";
        } elseif (!filter_var($age, FILTER_VALIDATE_INT) || $age < 1 || $age > 120) {
            $ageErr = "Age must be a number from 1 to 120";
        }
    }

    if ($user["role"] == "Doctor") {
        if ($specialization === "") {
            $specializationErr = "Specialization is required";
        } elseif (!preg_match("/^[a-zA-Z ]*$/", $specialization)) {
            $specializationErr = "Only letters and white space allowed";
        }
    }

    if (!$nameErr && !$phoneErr && !$genderErr && !$ageErr && !$specializationErr) {
        $saveAge = null;
        $saveSpecialization = null;

        if ($user["role"] == "Patient") {
            $saveAge = (int) $age;
        }

        if ($user["role"] == "Doctor") {
            $saveSpecialization = $specialization;
        }

        updateProfile($conn, $user["id"], $name, $phone, $gender, $saveAge, $saveSpecialization);
        $_SESSION["name"] = $name;

        header("Location: profile.php?saved=1");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["change_password"])) {
    $current = $_POST["current"] ?? "";
    $new = $_POST["new"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if ($current === "") {
        $currentErr = "Current password is required";
    } elseif (!password_verify($current, $user["password_hash"])) {
        $currentErr = "Current password is wrong";
    }

    if (strlen($new) < 6) {
        $newErr = "New password must be at least 6 characters";
    } elseif ($new === $current) {
        $newErr = "New password must be different";
    }

    if ($new !== $confirm) {
        $confirmErr = "Passwords do not match";
    }

    if (!$currentErr && !$newErr && !$confirmErr) {
        $hash = password_hash($new, PASSWORD_DEFAULT);
        updatePassword($conn, $user["id"], $hash);

        header("Location: profile.php?changed=1");
        exit;
    }
}
