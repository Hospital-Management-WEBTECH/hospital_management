<?php
session_start();
header("Content-Type: application/json");
require "../Model/db.php";
require "../Model/userModel.php";
require "../Model/appointmentModel.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Doctor") {
    echo json_encode(array("error" => "Please log in as a doctor"));
    exit;
}

$id = (int) ($_GET["id"] ?? 0);
$appointment = getAppointment($conn, $id, $_SESSION["user_id"]);

if ($appointment) {
    $patient = getUserById($conn, $appointment["patient_id"]);
    echo json_encode(array(
        "id" => $appointment["id"],
        "name" => htmlspecialchars($patient["full_name"]),
        "email" => htmlspecialchars($patient["email"]),
        "phone" => htmlspecialchars($patient["phone"]),
        "age" => $patient["age"],
        "gender" => $patient["gender"],
        "reason" => htmlspecialchars($appointment["reason"])
    ));
} else {
    echo json_encode(array("error" => "Appointment not found"));
}
