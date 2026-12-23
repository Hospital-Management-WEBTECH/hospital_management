<?php

function getUserByEmail($conn, $email) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getUserById($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getUsersByRole($conn, $role) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE role = ?");
    $stmt->bind_param("s", $role);
    $stmt->execute();
    return $stmt->get_result();
}

function addUser($conn, $role, $name, $email, $phone, $gender, $age, $specialization, $hash) {
    $stmt = $conn->prepare("INSERT INTO users (role, full_name, email, phone, gender, age, specialization, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssiss", $role, $name, $email, $phone, $gender, $age, $specialization, $hash);
    return $stmt->execute();
}

function addDoctor($conn, $name, $email, $phone, $gender, $specialization, $days, $fee, $hash) {
    $role = "Doctor";
    $stmt = $conn->prepare("INSERT INTO users (role, full_name, email, phone, gender, specialization, available_days, fee, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssis", $role, $name, $email, $phone, $gender, $specialization, $days, $fee, $hash);
    return $stmt->execute();
}

function updateProfile($conn, $id, $name, $phone, $gender, $age, $specialization) {
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, gender = ?, age = ?, specialization = ? WHERE id = ?");
    $stmt->bind_param("sssisi", $name, $phone, $gender, $age, $specialization, $id);
    return $stmt->execute();
}

function updateDoctor($conn, $id, $name, $phone, $gender, $specialization, $days, $fee) {
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, gender = ?, specialization = ?, available_days = ?, fee = ? WHERE id = ? AND role = 'Doctor'");
    $stmt->bind_param("sssssii", $name, $phone, $gender, $specialization, $days, $fee, $id);
    return $stmt->execute();
}

function updatePatient($conn, $id, $name, $phone, $gender, $age) {
    $stmt = $conn->prepare("UPDATE users SET full_name = ?, phone = ?, gender = ?, age = ? WHERE id = ? AND role = 'Patient'");
    $stmt->bind_param("sssii", $name, $phone, $gender, $age, $id);
    return $stmt->execute();
}

function updatePassword($conn, $id, $hash) {
    $stmt = $conn->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
    $stmt->bind_param("si", $hash, $id);
    return $stmt->execute();
}

function deleteUser($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
