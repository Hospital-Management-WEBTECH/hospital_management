<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Model/appointmentModel.php";
require "../Model/prescriptionModel.php";
require "../Model/medicineModel.php";
require "../Controller/validation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Doctor") {
    header("Location: login.php");
    exit;
}

$doctorId = $_SESSION["user_id"];
$doctor = getUserById($conn, $doctorId);

$message = "";
$messageClass = "success";

$appointmentId = $medicine = $quantity = $advice = $date = "";
$medicineErr = $quantityErr = $dateErr = "";
$showPrescription = false;
$prescriptionFor = "";

$medicineNames = array();
$medicineResult = getAllMedicines($conn);

while ($m = $medicineResult->fetch_assoc()) {
    $medicineNames[] = $m["name"];
}

if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "updated") {
        $message = "Appointment status updated.";
    } elseif ($_GET["msg"] == "saved") {
        $message = "Prescription saved.";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status"])) {
    $id = (int) ($_POST["appointment_id"] ?? 0);
    $status = test_input($_POST["status"] ?? "");
    $appointment = getAppointment($conn, $id, $doctorId);
    $messageClass = "error";

    if (!$appointment) {
        $message = "Appointment not found.";
    } elseif (!in_array($status, array("Pending", "Approved", "Completed"))) {
        $message = "Please choose a valid status.";
    } elseif ($appointment["status"] == "Completed" || $appointment["status"] == "Cancelled") {
        $message = "Appointment " . $id . " is " . $appointment["status"] . " and can not be changed.";
    } elseif ($appointment["status"] == $status) {
        $message = "Status is already " . $status . ".";
    } else {
        updateAppointmentStatus($conn, $id, $doctorId, $status);
        header("Location: doctor.php?msg=updated");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_prescription"])) {
    $appointmentId = (int) ($_POST["appointment_id"] ?? 0);
    $medicine = test_input($_POST["medicine"] ?? "");
    $quantity = test_input($_POST["quantity"] ?? "");
    $advice = test_input($_POST["advice"] ?? "");
    $date = test_input($_POST["date"] ?? "");
    $appointment = getAppointment($conn, $appointmentId, $doctorId);

    if (!$appointment || ($appointment["status"] != "Approved" && $appointment["status"] != "Completed")) {
        $message = "A prescription can be written only for an approved or completed appointment.";
        $messageClass = "error";
    } else {
        $patient = getUserById($conn, $appointment["patient_id"]);
        $prescriptionFor = $patient["full_name"];
        $showPrescription = true;

        if ($medicine === "") {
            $medicineErr = "Please select a medicine";
        } elseif (!in_array($medicine, $medicineNames)) {
            $medicineErr = "This medicine is not in the pharmacy list";
        }

        if ($quantity === "") {
            $quantityErr = "Quantity is required";
        } elseif (!filter_var($quantity, FILTER_VALIDATE_INT) || $quantity < 1 || $quantity > 100) {
            $quantityErr = "Quantity must be a number from 1 to 100";
        }

        if ($date === "") {
            $dateErr = "Date is required";
        } elseif (!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $date)) {
            $dateErr = "Invalid date";
        }

        if (!$medicineErr && !$quantityErr && !$dateErr) {
            addPrescription($conn, $appointmentId, $doctorId, $appointment["patient_id"], $medicine, (int) $quantity, $advice, $date);
            header("Location: doctor.php?msg=saved");
            exit;
        }
    }
}

$total = $pending = $approved = $completed = 0;
$result = getDoctorAppointments($conn, $doctorId, "All");

while ($row = $result->fetch_assoc()) {
    $total++;
    if ($row["status"] == "Pending") {
        $pending++;
    } elseif ($row["status"] == "Approved") {
        $approved++;
    } elseif ($row["status"] == "Completed") {
        $completed++;
    }
}

$prescriptions = getDoctorPrescriptions($conn, $doctorId);
