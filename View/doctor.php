<?php require "../Controller/doctorController.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Panel</title>
    <link rel="stylesheet" href="css/doctor.css">
</head>

<body onload="loadAppointments()">

    <div class="top-links">
        <a href="profile.php">Profile</a>
        <a href="../Controller/logout.php" class="logout">Logout</a>
    </div>

    <h2>
        Doctor Panel
    </h2>

    <p class="welcome">Welcome, <b><?php echo htmlspecialchars($doctor["full_name"]); ?></b> (<?php echo htmlspecialchars($doctor["specialization"]); ?>)</p>

    <div class="cards">
        <div class="card">
            <p>Total</p>
            <span><?php echo $total; ?></span>
        </div>
        <div class="card">
            <p>Pending</p>
            <span><?php echo $pending; ?></span>
        </div>
        <div class="card">
            <p>Approved</p>
            <span><?php echo $approved; ?></span>
        </div>
        <div class="card">
            <p>Completed</p>
            <span><?php echo $completed; ?></span>
        </div>
    </div>

    <div class="container">
        <h3>My Appointment Schedule</h3>

        <?php if ($message !== "") { echo "<p class='form-message " . $messageClass . "'>" . $message . "</p>"; } ?>

        <div class="filter">
            <label for="statusFilter">Show:</label>
            <select id="statusFilter" onchange="loadAppointments()">
                <option value="All">All</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                        <th>Change Status</th>
                        <th>Patient Info</th>
                        <th>Prescription</th>
                    </tr>
                </thead>
                <tbody id="appointmentTable">
                </tbody>
            </table>
        </div>
    </div>

    <div class="container hidden" id="patientBox">
        <h3>Patient Information</h3>

        <table class="info-table">
            <tr>
                <th>Appointment ID</th>
                <td id="pAppointment"></td>
            </tr>
            <tr>
                <th>Name</th>
                <td id="pName"></td>
            </tr>
            <tr>
                <th>Email</th>
                <td id="pEmail"></td>
            </tr>
            <tr>
                <th>Phone</th>
                <td id="pPhone"></td>
            </tr>
            <tr>
                <th>Age</th>
                <td id="pAge"></td>
            </tr>
            <tr>
                <th>Gender</th>
                <td id="pGender"></td>
            </tr>
            <tr>
                <th>Reason for Visit</th>
                <td id="pReason"></td>
            </tr>
        </table>

        <button type="button" onclick="hidePatient()">Close</button>
    </div>

    <div class="container <?php if (!$showPrescription) echo "hidden"; ?>" id="prescriptionBox">
        <h3>Write Prescription</h3>
        <p class="sub-text">Patient: <b id="prescriptionFor"><?php echo htmlspecialchars($prescriptionFor); ?></b></p>

        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

            <input type="hidden" id="appointmentId" name="appointment_id" value="<?php echo htmlspecialchars($appointmentId); ?>">

            <label for="medicine" class="block-label">Medicine:</label>
            <select id="medicine" name="medicine">
                <option value="">Select medicine</option>
                <?php
                foreach ($medicineNames as $name) {
                    $selected = "";
                    if ($name == $medicine) {
                        $selected = "selected";
                    }
                    echo "<option value='" . htmlspecialchars($name) . "' " . $selected . ">" . htmlspecialchars($name) . "</option>";
                }
                ?>
            </select>
            <span class="error"><?php echo $medicineErr; ?></span>

            <label for="quantity" class="block-label">Quantity:</label>
            <input type="number" id="quantity" name="quantity" value="<?php echo htmlspecialchars($quantity); ?>">
            <span class="error"><?php echo $quantityErr; ?></span>

            <label for="date" class="block-label">Date:</label>
            <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
            <span class="error"><?php echo $dateErr; ?></span>

            <label for="advice" class="block-label">Advice / Notes:</label>
            <textarea id="advice" name="advice" rows="3"><?php echo htmlspecialchars($advice); ?></textarea>

            <input type="submit" name="save_prescription" value="Save Prescription">

            <input type="button" value="Cancel" onclick="hidePrescription()">
        </form>
    </div>

    <div class="container">
        <h3>My Prescriptions</h3>

        <div class="table-box">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Advice</th>
                        <th>Pharmacy Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    while ($p = $prescriptions->fetch_assoc()) {
                        $count++;
                        $patient = getUserById($conn, $p["patient_id"]);
                        echo "<tr>";
                        echo "<td>" . $p["id"] . "</td>";
                        echo "<td>" . htmlspecialchars($patient["full_name"]) . "</td>";
                        echo "<td>" . $p["prescription_date"] . "</td>";
                        echo "<td>" . htmlspecialchars($p["medicine"]) . "</td>";
                        echo "<td>" . $p["quantity"] . "</td>";
                        echo "<td>" . htmlspecialchars($p["advice"]) . "</td>";
                        echo "<td><span class='status " . $p["status"] . "'>" . $p["status"] . "</span></td>";
                        echo "</tr>";
                    }
                    if ($count == 0) {
                        echo "<tr><td colspan='7'>No prescriptions written yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="js/doctor.js"></script>
</body>

</html>
