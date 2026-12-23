<?php
session_start();
require "../Model/db.php";
require "../Model/userModel.php";
require "../Model/appointmentModel.php";
require "../Model/prescriptionModel.php";
require "../Controller/validation.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "Administrator") {
    header("Location: login.php");
    exit;
}

$admin = getUserById($conn, $_SESSION["user_id"]);
$statuses = array("Pending", "Approved", "Completed", "Cancelled");

$message = "";
$messageClass = "success";

$editDoctorId = 0;
$dName = $dEmail = $dPhone = $dGender = $dSpecialization = $dDays = $dFee = "";
$dNameErr = $dEmailErr = $dPhoneErr = $dGenderErr = $dSpecializationErr = $dDaysErr = $dFeeErr = $dPasswordErr = "";

$editPatientId = 0;
$pName = $pPhone = $pGender = $pAge = "";
$pNameErr = $pPhoneErr = $pGenderErr = $pAgeErr = "";

if (isset($_GET["msg"])) {
    if ($_GET["msg"] == "doctor_saved") {
        $message = "Doctor saved.";
    } elseif ($_GET["msg"] == "doctor_deleted") {
        $message = "Doctor deleted.";
    } elseif ($_GET["msg"] == "patient_saved") {
        $message = "Patient saved.";
    } elseif ($_GET["msg"] == "patient_deleted") {
        $message = "Patient deleted.";
    } elseif ($_GET["msg"] == "status") {
        $message = "Appointment status updated.";
    } elseif ($_GET["msg"] == "appointment_deleted") {
        $message = "Appointment deleted.";
    }
}

if (isset($_GET["edit_doctor"])) {
    $doctor = getUserById($conn, (int) $_GET["edit_doctor"]);
    if ($doctor && $doctor["role"] == "Doctor") {
        $editDoctorId = $doctor["id"];
        $dName = $doctor["full_name"];
        $dEmail = $doctor["email"];
        $dPhone = $doctor["phone"];
        $dGender = $doctor["gender"];
        $dSpecialization = $doctor["specialization"];
        $dDays = $doctor["available_days"];
        $dFee = $doctor["fee"];
    }
}

if (isset($_GET["edit_patient"])) {
    $patient = getUserById($conn, (int) $_GET["edit_patient"]);
    if ($patient && $patient["role"] == "Patient") {
        $editPatientId = $patient["id"];
        $pName = $patient["full_name"];
        $pPhone = $patient["phone"];
        $pGender = $patient["gender"];
        $pAge = $patient["age"];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_doctor"])) {
    $editDoctorId = (int) ($_POST["edit_id"] ?? 0);
    $dName = test_input($_POST["name"] ?? "");
    $dEmail = test_input($_POST["email"] ?? "");
    $dPhone = test_input($_POST["phone"] ?? "");
    $dGender = test_input($_POST["gender"] ?? "");
    $dSpecialization = test_input($_POST["specialization"] ?? "");
    $dDays = test_input($_POST["days"] ?? "");
    $dFee = test_input($_POST["fee"] ?? "");
    $dPassword = $_POST["password"] ?? "";

    if ($dName === "") {
        $dNameErr = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z-'. ]*$/", $dName)) {
        $dNameErr = "Only letters and white space allowed";
    }

    if ($editDoctorId == 0) {
        if ($dEmail === "") {
            $dEmailErr = "Email is required";
        } elseif (!filter_var($dEmail, FILTER_VALIDATE_EMAIL)) {
            $dEmailErr = "Invalid email format";
        } elseif (getUserByEmail($conn, $dEmail)) {
            $dEmailErr = "This email is already registered";
        }

        if (strlen($dPassword) < 6) {
            $dPasswordErr = "Password must be at least 6 characters";
        }
    }

    if ($dPhone === "") {
        $dPhoneErr = "Phone number is required";
    } elseif (!preg_match("/^01[0-9]{9}$/", $dPhone)) {
        $dPhoneErr = "Phone must be 11 digits and start with 01";
    }

    if (!in_array($dGender, array("Male", "Female", "Other"))) {
        $dGenderErr = "Gender is required";
    }

    if ($dSpecialization === "") {
        $dSpecializationErr = "Specialization is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $dSpecialization)) {
        $dSpecializationErr = "Only letters and white space allowed";
    }

    if ($dDays === "") {
        $dDaysErr = "Available days are required";
    } elseif (!preg_match("/^[a-zA-Z, ]*$/", $dDays)) {
        $dDaysErr = "Use day names separated by commas";
    }

    if ($dFee === "") {
        $dFeeErr = "Fee is required";
    } elseif (filter_var($dFee, FILTER_VALIDATE_INT) === false || $dFee < 1) {
        $dFeeErr = "Fee must be a whole number of at least 1";
    }

    if (!$dNameErr && !$dEmailErr && !$dPhoneErr && !$dGenderErr && !$dSpecializationErr && !$dDaysErr && !$dFeeErr && !$dPasswordErr) {
        if ($editDoctorId == 0) {
            $hash = password_hash($dPassword, PASSWORD_DEFAULT);
            addDoctor($conn, $dName, $dEmail, $dPhone, $dGender, $dSpecialization, $dDays, (int) $dFee, $hash);
        } else {
            updateDoctor($conn, $editDoctorId, $dName, $dPhone, $dGender, $dSpecialization, $dDays, (int) $dFee);
        }
        header("Location: admin.php?msg=doctor_saved#doctors");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_doctor"])) {
    $id = (int) ($_POST["user_id"] ?? 0);
    $doctor = getUserById($conn, $id);

    if ($doctor && $doctor["role"] == "Doctor") {
        deleteUserAppointments($conn, $id);
        deleteUserPrescriptions($conn, $id);
        deleteUser($conn, $id);
    }
    header("Location: admin.php?msg=doctor_deleted#doctors");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_patient"])) {
    $editPatientId = (int) ($_POST["edit_id"] ?? 0);
    $pName = test_input($_POST["name"] ?? "");
    $pPhone = test_input($_POST["phone"] ?? "");
    $pGender = test_input($_POST["gender"] ?? "");
    $pAge = test_input($_POST["age"] ?? "");

    if ($pName === "") {
        $pNameErr = "Name is required";
    } elseif (!preg_match("/^[a-zA-Z-'. ]*$/", $pName)) {
        $pNameErr = "Only letters and white space allowed";
    }

    if ($pPhone === "") {
        $pPhoneErr = "Phone number is required";
    } elseif (!preg_match("/^01[0-9]{9}$/", $pPhone)) {
        $pPhoneErr = "Phone must be 11 digits and start with 01";
    }

    if (!in_array($pGender, array("Male", "Female", "Other"))) {
        $pGenderErr = "Gender is required";
    }

    if ($pAge === "") {
        $pAgeErr = "Age is required";
    } elseif (!filter_var($pAge, FILTER_VALIDATE_INT) || $pAge < 1 || $pAge > 120) {
        $pAgeErr = "Age must be a number from 1 to 120";
    }

    if (!$pNameErr && !$pPhoneErr && !$pGenderErr && !$pAgeErr) {
        updatePatient($conn, $editPatientId, $pName, $pPhone, $pGender, (int) $pAge);
        header("Location: admin.php?msg=patient_saved#patients");
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_patient"])) {
    $id = (int) ($_POST["user_id"] ?? 0);
    $patient = getUserById($conn, $id);

    if ($patient && $patient["role"] == "Patient") {
        deleteUserAppointments($conn, $id);
        deleteUserPrescriptions($conn, $id);
        deleteUser($conn, $id);
    }
    header("Location: admin.php?msg=patient_deleted#patients");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["update_status"])) {
    $id = (int) ($_POST["appointment_id"] ?? 0);
    $status = test_input($_POST["status"] ?? "");

    if (in_array($status, $statuses) && getAppointmentById($conn, $id)) {
        setAppointmentStatus($conn, $id, $status);
        header("Location: admin.php?msg=status#appointments");
        exit;
    }
    $message = "Please choose a valid status.";
    $messageClass = "error";
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["delete_appointment"])) {
    $id = (int) ($_POST["appointment_id"] ?? 0);
    deleteAppointment($conn, $id);
    header("Location: admin.php?msg=appointment_deleted#appointments");
    exit;
}

$filter = $_GET["status"] ?? "All";

if (!in_array($filter, $statuses)) {
    $filter = "All";
}

$doctors = array();
$result = getUsersByRole($conn, "Doctor");

while ($row = $result->fetch_assoc()) {
    $doctors[] = $row;
}

$patients = array();
$result = getUsersByRole($conn, "Patient");

while ($row = $result->fetch_assoc()) {
    $patients[] = $row;
}

$allAppointments = array();
$result = getAllAppointments($conn, "All");
$pendingCount = 0;

while ($row = $result->fetch_assoc()) {
    $allAppointments[] = $row;
    if ($row["status"] == "Pending") {
        $pendingCount++;
    }
}

$appointments = array();
$result = getAllAppointments($conn, $filter);

while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

function makeOption($value, $current) {
    if ($value == $current) {
        return "<option value='" . $value . "' selected>" . $value . "</option>";
    }
    return "<option value='" . $value . "'>" . $value . "</option>";
}
