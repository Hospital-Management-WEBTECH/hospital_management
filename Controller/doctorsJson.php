<?php
session_start();
header("Content-Type: application/json");
require "../Model/db.php";
require "../Model/userModel.php";

if (!isset($_SESSION["user_id"])) {
    echo json_encode(array("error" => "Please log in"));
    exit;
}

$result = getUsersByRole($conn, "Doctor");
$list = array();

while ($row = $result->fetch_assoc()) {
    $list[] = array(
        "id" => $row["id"],
        "name" => htmlspecialchars($row["full_name"]),
        "specialization" => htmlspecialchars($row["specialization"]),
        "days" => htmlspecialchars($row["available_days"]),
        "fee" => $row["fee"]
    );
}

echo json_encode($list);
