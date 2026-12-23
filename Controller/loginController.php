<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Controller/validation.php";

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}

$email = $password = "";
$emailErr = $passwordErr = $error = $message = "";

if (isset($_COOKIE["remember_email"])) {
    $email = $_COOKIE["remember_email"];
}

if (isset($_GET["registered"])) {
    $message = "Registration successful. Please log in.";
}

if (isset($_GET["logout"])) {
    $message = "You have been logged out.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = test_input($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "") {
        $emailErr = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format";
    }

    if ($password === "") {
        $passwordErr = "Password is required";
    }

    if ($emailErr === "" && $passwordErr === "") {
        $user = getUserByEmail($conn, $email);

        if ($user && password_verify($password, $user["password_hash"])) {
            if (isset($_POST["remember"])) {
                setcookie("remember_email", $email, time() + (86400 * 30), "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            session_regenerate_id(true);
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];

            header("Location: dashboard.php");
            exit;
        }

        $error = "Wrong email or password";
    }
}
