<?php

$conn = new mysqli("localhost", "root", "");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("CREATE DATABASE IF NOT EXISTS hospital_db_complete");
$conn->select_db("hospital_db_complete");

$conn->query("CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role ENUM('Administrator', 'Doctor', 'Patient', 'Pharmacist') NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    gender ENUM('Male', 'Female', 'Other') NOT NULL,
    age INT,
    specialization VARCHAR(50),
    available_days VARCHAR(50),
    fee INT,
    password_hash VARCHAR(255) NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time VARCHAR(20) NOT NULL,
    reason VARCHAR(255) NOT NULL,
    status ENUM('Pending', 'Approved', 'Completed', 'Cancelled') DEFAULT 'Pending'
)");

$conn->query("CREATE TABLE IF NOT EXISTS medicines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    price INT NOT NULL,
    stock INT NOT NULL
)");

$conn->query("CREATE TABLE IF NOT EXISTS prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    doctor_id INT NOT NULL,
    patient_id INT NOT NULL,
    medicine VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    advice TEXT,
    prescription_date DATE NOT NULL,
    status ENUM('Pending', 'Dispensed') DEFAULT 'Pending'
)");

$hash = password_hash("123456", PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT IGNORE INTO users (id, role, full_name, email, phone, gender, age, specialization, available_days, fee, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$users = array(
    array(1, "Administrator", "Soharab Hossain", "admin@hms.com", "01711111111", "Male", null, null, null, null),
    array(2, "Doctor", "Dr. Ashfaq Khandaker", "doctor@hms.com", "01722222222", "Male", null, "Medicine", "Sat, Mon, Wed", 800),
    array(3, "Doctor", "Dr. Farhana Akter", "farhana@hms.com", "01733333333", "Female", null, "Cardiology", "Sun, Tue, Thu", 1200),
    array(4, "Doctor", "Dr. Imran Hossain", "imran@hms.com", "01744444444", "Male", null, "Orthopedics", "Sat, Tue, Thu", 1000),
    array(5, "Patient", "Trisha Sarker", "patient@hms.com", "01811000000", "Female", 22, null, null, null),
    array(6, "Patient", "Rahim Uddin", "rahim@hms.com", "01911000000", "Male", 45, null, null, null),
    array(7, "Pharmacist", "Md. Ahnaf Azam Jafin", "pharmacist@hms.com", "01711000000", "Male", null, null, null, null)
);

foreach ($users as $u) {
    $stmt->bind_param("isssssissis", $u[0], $u[1], $u[2], $u[3], $u[4], $u[5], $u[6], $u[7], $u[8], $u[9], $hash);
    $stmt->execute();
}

$conn->query("INSERT IGNORE INTO medicines (id, name, price, stock) VALUES
(1, 'Napa 500 mg', 2, 240),
(2, 'Seclo 20 mg', 7, 15),
(3, 'Azithromycin 500 mg', 35, 60),
(4, 'Cetirizine 10 mg', 3, 0),
(5, 'Metformin 500 mg', 5, 18)");

$conn->query("INSERT IGNORE INTO appointments (id, patient_id, doctor_id, appointment_date, appointment_time, reason, status) VALUES
(1, 5, 2, '2026-12-10', '10:00 AM', 'Fever and cough', 'Completed'),
(2, 5, 2, '2026-12-28', '11:00 AM', 'Follow-up', 'Pending'),
(3, 6, 2, '2026-12-24', '04:00 PM', 'Chest pain', 'Approved'),
(4, 6, 2, '2026-12-15', '05:00 PM', 'Headache', 'Cancelled'),
(5, 5, 3, '2026-12-26', '05:00 PM', 'Heart checkup', 'Approved'),
(6, 6, 4, '2026-12-29', '09:00 AM', 'Knee pain', 'Pending')");

$conn->query("INSERT IGNORE INTO prescriptions (id, appointment_id, doctor_id, patient_id, medicine, quantity, advice, prescription_date, status) VALUES
(1, 1, 2, 5, 'Napa 500 mg', 10, 'Take after meals', '2026-12-10', 'Dispensed'),
(2, 3, 2, 6, 'Seclo 20 mg', 14, 'Before breakfast', '2026-12-20', 'Pending'),
(3, 5, 3, 5, 'Azithromycin 500 mg', 6, 'Finish the full course', '2026-12-20', 'Pending')");

echo "Setup complete. Demo password for every account: 123456<br>";
echo "<a href='View/login.php'>Go to login page</a>";
