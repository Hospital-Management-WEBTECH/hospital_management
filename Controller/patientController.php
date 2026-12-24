<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Model/appointmentModel.php";
require "../Model/prescriptionModel.php";
require "../Controller/validation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Patient") {
    header("Location: login.php");
    exit;
}

$patientId = $_SESSION["user_id"];
$patient = getUserById($conn, $patientId);

$times = array("09:00 AM", "10:00 AM", "11:00 AM", "12:00 PM", "04:00 PM", "05:00 PM", "06:00 PM");
$badge = array("Pending" => "orange", "Approved" => "blue", "Completed" => "green", "Cancelled" => "red", "Dispensed" => "green");

$message = "";
$messageClass = "success";

$doctorId = $date = $time = $reason = "";
$doctorErr = $dateErr = $timeErr = $reasonErr = "";

if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "booked") {
        $message = "Appointment booked. Status: Pending";
    } elseif ($_GET["msg"] == "cancelled") {
        $message = "Appointment cancelled.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["book_appointment"])) {
    $doctorId = test_input($_POST["doctor_id"] ?? "");
    $date = test_input($_POST["date"] ?? "");
    $time = test_input($_POST["time"] ?? "");
    $reason = test_input($_POST["reason"] ?? "");

    $doctor = getUserById($conn, (int) $doctorId);

    if ($doctorId === "") {
        $doctorErr = "Please select a doctor";
    } elseif (!$doctor || $doctor["role"] != "Doctor") {
        $doctorErr = "Doctor not found";
    }

    if ($date === "") {
        $dateErr = "Date is required";
    } elseif (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $date)) {
        $dateErr = "Invalid date";
    }

    if (!in_array($time, $times)) {
        $timeErr = "Please select a time";
    }

    if ($reason === "") {
        $reasonErr = "Reason is required";
    } elseif (!preg_match("/^[a-zA-Z0-9 .,-]*$/", $reason)) {
        $reasonErr = "Only letters, numbers, space, dot, comma and hyphen allowed";
    }

    if (!$doctorErr && !$dateErr && !$timeErr && isSlotTaken($conn, (int) $doctorId, $date, $time)) {
        $timeErr = "This time slot is already booked. Please choose another time.";
    }

    if (!$doctorErr && !$dateErr && !$timeErr && !$reasonErr) {
        addAppointment($conn, $patientId, (int) $doctorId, $date, $time, $reason);
        header("Location: patient.php?msg=booked#appointments");
        exit;
    }

    $message = "Please fix the errors in the booking form.";
    $messageClass = "error";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cancel_appointment"])) {
    $id = (int) ($_POST["appointment_id"] ?? 0);
    $appointment = getAppointmentById($conn, $id);

    if (!$appointment || $appointment["patient_id"] != $patientId) {
        $message = "Appointment not found.";
        $messageClass = "error";
    } elseif ($appointment["status"] != "Pending" && $appointment["status"] != "Approved") {
        $message = "Only pending or approved appointments can be cancelled.";
        $messageClass = "error";
    } else {
        setAppointmentStatus($conn, $id, "Cancelled");
        header("Location: patient.php?msg=cancelled#appointments");
        exit;
    }
}

$doctors = getUsersByRole($conn, "Doctor");

$appointments = array();
$result = getPatientAppointments($conn, $patientId);

while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

$total = count($appointments);
$pending = $approved = $completed = 0;

foreach ($appointments as $a) {
    if ($a["status"] == "Pending") {
        $pending++;
    } elseif ($a["status"] == "Approved") {
        $approved++;
    } elseif ($a["status"] == "Completed") {
        $completed++;
    }
}

$prescriptions = getPatientPrescriptions($conn, $patientId);
