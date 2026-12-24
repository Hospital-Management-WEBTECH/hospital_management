<?php

function getDoctorAppointments($conn, $doctorId, $status) {
    if ($status == "All") {
        $stmt = $conn->prepare("SELECT * FROM appointments WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctorId);
    } else {
        $stmt = $conn->prepare("SELECT * FROM appointments WHERE doctor_id = ? AND status = ?");
        $stmt->bind_param("is", $doctorId, $status);
    }
    $stmt->execute();
    return $stmt->get_result();
}

function getPatientAppointments($conn, $patientId) {
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE patient_id = ?");
    $stmt->bind_param("i", $patientId);
    $stmt->execute();
    return $stmt->get_result();
}

function getAllAppointments($conn, $status) {
    if ($status == "All") {
        $stmt = $conn->prepare("SELECT * FROM appointments");
    } else {
        $stmt = $conn->prepare("SELECT * FROM appointments WHERE status = ?");
        $stmt->bind_param("s", $status);
    }
    $stmt->execute();
    return $stmt->get_result();
}

function getAppointment($conn, $id, $doctorId) {
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $id, $doctorId);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getAppointmentById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function isSlotTaken($conn, $doctorId, $date, $time) {
    $stmt = $conn->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ? AND status != 'Cancelled'");
    $stmt->bind_param("iss", $doctorId, $date, $time);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function addAppointment($conn, $patientId, $doctorId, $date, $time, $reason) {
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, reason) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $patientId, $doctorId, $date, $time, $reason);
    return $stmt->execute();
}

function updateAppointmentStatus($conn, $id, $doctorId, $status) {
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ? AND doctor_id = ?");
    $stmt->bind_param("sii", $status, $id, $doctorId);
    return $stmt->execute();
}

function setAppointmentStatus($conn, $id, $status) {
    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    return $stmt->execute();
}

function deleteAppointment($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

function deleteUserAppointments($conn, $userId) {
    $stmt = $conn->prepare("DELETE FROM appointments WHERE patient_id = ? OR doctor_id = ?");
    $stmt->bind_param("ii", $userId, $userId);
    return $stmt->execute();
}
