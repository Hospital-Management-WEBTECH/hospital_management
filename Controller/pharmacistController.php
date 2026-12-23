<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Model/prescriptionModel.php";
require "../Model/medicineModel.php";
require "../Controller/validation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Pharmacist") {
    header("Location: login.php");
    exit;
}

$pharmacist = getUserById($conn, $_SESSION["user_id"]);

$message = "";
$messageClass = "success";

$editId = 0;
$name = $price = $stock = "";
$nameErr = $priceErr = $stockErr = "";

if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "dispensed") {
        $message = "Prescription dispensed.";
    } elseif ($_GET["msg"] == "saved") {
        $message = "Medicine saved.";
    } elseif ($_GET["msg"] == "deleted") {
        $message = "Medicine deleted.";
    } elseif ($_GET["msg"] == "stock") {
        $message = "Stock updated.";
    }
}

if (isset($_GET["edit"])) {
    $medicine = getMedicine($conn, (int) $_GET["edit"]);
    if ($medicine) {
        $editId = $medicine["id"];
        $name = $medicine["name"];
        $price = $medicine["price"];
        $stock = $medicine["stock"];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["dispense"])) {
    $id = (int) ($_POST["prescription_id"] ?? 0);
    $prescription = getPrescription($conn, $id);
    $messageClass = "error";

    if (!$prescription) {
        $message = "Prescription not found.";
    } elseif ($prescription["status"] != "Pending") {
        $message = "This prescription is already dispensed.";
    } else {
        $medicine = getMedicineByName($conn, $prescription["medicine"]);

        if (!$medicine) {
            $message = "Medicine " . htmlspecialchars($prescription["medicine"]) . " is not in the medicine list.";
        } elseif ($medicine["stock"] < $prescription["quantity"]) {
            $message = "Not enough stock for " . htmlspecialchars($medicine["name"]) . ".";
        } else {
            updateStock($conn, $medicine["id"], $medicine["stock"] - $prescription["quantity"]);
            setPrescriptionDispensed($conn, $id);
            header("Location: pharmacist.php?msg=dispensed");
            exit;
        }
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_medicine"])) {
    $editId = (int) ($_POST["edit_id"] ?? 0);
    $name = test_input($_POST["name"] ?? "");
    $price = test_input($_POST["price"] ?? "");
    $stock = test_input($_POST["stock"] ?? "");

    if ($name === "") {
        $nameErr = "Medicine name is required";
    } elseif (!preg_match("/^[a-zA-Z0-9 .-]*$/", $name)) {
        $nameErr = "Only letters, numbers, space, dot and hyphen allowed";
    } else {
        $same = getMedicineByName($conn, $name);
        if ($same && $same["id"] != $editId) {
            $nameErr = "This medicine already exists";
        }
    }

    if ($price === "") {
        $priceErr = "Price is required";
    } elseif (filter_var($price, FILTER_VALIDATE_INT) === false || $price < 1) {
        $priceErr = "Price must be a whole number of at least 1";
    }

    if ($stock === "") {
        $stockErr = "Stock is required";
    } elseif (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $stockErr = "Stock must be a whole number of 0 or more";
    }

    if (!$nameErr && !$priceErr && !$stockErr) {
        if ($editId == 0) {
            addMedicine($conn, $name, (int) $price, (int) $stock);
        } else {
            updateMedicine($conn, $editId, $name, (int) $price, (int) $stock);
        }
        header("Location: pharmacist.php?msg=saved#medicines");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_medicine"])) {
    $id = (int) ($_POST["medicine_id"] ?? 0);
    deleteMedicine($conn, $id);
    header("Location: pharmacist.php?msg=deleted#medicines");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_stock"])) {
    $id = (int) ($_POST["medicine_id"] ?? 0);
    $newStock = test_input($_POST["new_stock"] ?? "");

    if (filter_var($newStock, FILTER_VALIDATE_INT) === false || $newStock < 0) {
        $message = "Stock must be a whole number of 0 or more.";
        $messageClass = "error";
    } else {
        updateStock($conn, $id, (int) $newStock);
        header("Location: pharmacist.php?msg=stock#stock");
        exit;
    }
}

$medicines = array();
$result = getAllMedicines($conn);

while ($row = $result->fetch_assoc()) {
    $medicines[] = $row;
}

$low = $out = 0;

foreach ($medicines as $m) {
    if ($m["stock"] == 0) {
        $out++;
    } elseif ($m["stock"] <= 20) {
        $low++;
    }
}

$prescriptions = array();
$result = getAllPrescriptions($conn);
$pendingCount = 0;

while ($row = $result->fetch_assoc()) {
    $prescriptions[] = $row;
    if ($row["status"] == "Pending") {
        $pendingCount++;
    }
}

function stockStatus($stock) {
    if ($stock == 0) {
        return "<span class='red'>Out of stock</span>";
    }
    if ($stock <= 20) {
        return "<span class='orange'>Low stock</span>";
    }
    return "<span class='green'>In stock</span>";
}
