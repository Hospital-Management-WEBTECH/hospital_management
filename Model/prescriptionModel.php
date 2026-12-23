<?php

function addPrescription($conn, $appointmentId, $doctorId, $patientId, $medicine, $quantity, $advice, $date) {
    $stmt = $conn->prepare("INSERT INTO prescriptions (appointment_id, doctor_id, patient_id, medicine, quantity, advice, prescription_date) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisiss", $appointmentId, $doctorId, $patientId, $medicine, $quantity, $advice, $date);
    return $stmt->execute();
}

function getDoctorPrescriptions($conn, $doctorId) {
    $stmt = $conn->prepare("SELECT * FROM prescriptions WHERE doctor_id = ?");
    $stmt->bind_param("i", $doctorId);
    $stmt->execute();
    return $stmt->get_result();
}

function getPatientPrescriptions($conn, $patientId) {
    $stmt = $conn->prepare("SELECT * FROM prescriptions WHERE patient_id = ?");
    $stmt->bind_param("i", $patientId);
    $stmt->execute();
    return $stmt->get_result();
}

function getAllPrescriptions($conn) {
    $stmt = $conn->prepare("SELECT * FROM prescriptions");
    $stmt->execute();
    return $stmt->get_result();
}

function getPrescription($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM prescriptions WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function setPrescriptionDispensed($conn, $id) {
    $stmt = $conn->prepare("UPDATE prescriptions SET status = 'Dispensed' WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function deleteUserPrescriptions($conn, $userId) {
    $stmt = $conn->prepare("DELETE FROM prescriptions WHERE patient_id = ? OR doctor_id = ?");
    $stmt->bind_param("ii", $userId, $userId);
    return $stmt->execute();
}
