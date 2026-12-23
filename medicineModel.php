<?php

function getAllMedicines($conn) {
    $stmt = $conn->prepare("SELECT * FROM medicines");
    $stmt->execute();
    return $stmt->get_result();
}

function getMedicine($conn, $id) {
    $stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function getMedicineByName($conn, $name) {
    $stmt = $conn->prepare("SELECT * FROM medicines WHERE name = ?");
    $stmt->bind_param("s", $name);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

function addMedicine($conn, $name, $price, $stock) {
    $stmt = $conn->prepare("INSERT INTO medicines (name, price, stock) VALUES (?, ?, ?)");
    $stmt->bind_param("sii", $name, $price, $stock);
    return $stmt->execute();
}

function updateMedicine($conn, $id, $name, $price, $stock) {
    $stmt = $conn->prepare("UPDATE medicines SET name = ?, price = ?, stock = ? WHERE id = ?");
    $stmt->bind_param("siii", $name, $price, $stock, $id);
    return $stmt->execute();
}

function updateStock($conn, $id, $stock) {
    $stmt = $conn->prepare("UPDATE medicines SET stock = ? WHERE id = ?");
    $stmt->bind_param("ii", $stock, $id);
    return $stmt->execute();
}

function deleteMedicine($conn, $id) {
    $stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
