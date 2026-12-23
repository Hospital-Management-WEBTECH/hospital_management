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

$status = $_GET["status"] ?? "All";

if (!in_array($status, array("All", "Pending", "Approved", "Completed", "Cancelled"))) {
    $status = "All";
}

$result = getDoctorAppointments($conn, $_SESSION["user_id"], $status);
$list = array();

while ($row = $result->fetch_assoc()) {
    $patient = getUserById($conn, $row["patient_id"]);
    $list[] = array(
        "id" => $row["id"],
        "patient" => htmlspecialchars($patient["full_name"]),
        "date" => $row["appointment_date"],
        "time" => htmlspecialchars($row["appointment_time"]),
        "status" => $row["status"]
    );
}

echo json_encode($list);
