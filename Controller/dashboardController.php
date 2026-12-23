<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$pages = array(
    "Administrator" => "admin.php",
    "Doctor" => "doctor.php",
    "Patient" => "patient.php",
    "Pharmacist" => "pharmacist.php"
);

header("Location: " . $pages[$_SESSION["role"]]);
exit;
