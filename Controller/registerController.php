<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Controller/validation.php";

$role = $name = $email = $phone = $gender = $age = $specialization = "";
$roleErr = $nameErr = $emailErr = $phoneErr = $genderErr = $ageErr = $specializationErr = $passwordErr = $confirmErr = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $role = test_input($_POST["role"] ?? "");
    $name = test_input($_POST["name"] ?? "");
    $email = test_input($_POST["email"] ?? "");
    $phone = test_input($_POST["phone"] ?? "");
    $gender = test_input($_POST["gender"] ?? "");
    $age = test_input($_POST["age"] ?? "");
    $specialization = test_input($_POST["specialization"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm = $_POST["confirm"] ?? "";

    if (!in_array($role, array("Patient", "Doctor", "Pharmacist", "Administrator"))) {
        $roleErr = "Please select a user type";
    }

    if ($name === "") {
        $nameErr = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z-'. ]*$/", $name)) {
        $nameErr = "Only letters and white space allowed";
    }

    if ($email === "") {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    } elseif (getUserByEmail($conn, $email)) {
        $emailErr = "This email is already registered";
    }

    if ($phone === "") {
        $phoneErr = "Phone number is required";
    } elseif (!preg_match("/^01[0-9]{9}$/", $phone)) {
        $phoneErr = "Phone must be 11 digits and start with 01";
    }

    if (!in_array($gender, array("Male", "Female", "Other"))) {
        $genderErr = "Gender is required";
    }

    if ($role == "Patient") {
        if ($age === "") {
            $ageErr = "Age is required";
        } elseif (!filter_var($age, FILTER_VALIDATE_INT) || $age < 1 || $age > 120) {
            $ageErr = "Age must be a number from 1 to 120";
        }
    }

    if ($role == "Doctor") {
        if ($specialization === "") {
            $specializationErr = "Specialization is required";
        } elseif (!preg_match("/^[a-zA-Z ]*$/", $specialization)) {
            $specializationErr = "Only letters and white space allowed";
        }
    }

    if (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters";
    }

    if ($password !== $confirm) {
        $confirmErr = "Passwords do not match";
    }

    if (!$roleErr && !$nameErr && !$emailErr && !$phoneErr && !$genderErr && !$ageErr && !$specializationErr && !$passwordErr && !$confirmErr) {
        $saveAge = null;
        $saveSpecialization = null;

        if ($role == "Patient") {
            $saveAge = (int) $age;
        }

        if ($role == "Doctor") {
            $saveSpecialization = $specialization;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        addUser($conn, $role, $name, $email, $phone, $gender, $saveAge, $saveSpecialization, $hash);

        header("Location: login.php?registered=1");
        exit;
    }
}
