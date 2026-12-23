<?php
$conn = new mysqli("localhost", "root", "", "hospital_db_complete");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
