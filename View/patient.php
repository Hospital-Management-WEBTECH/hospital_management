<?php require "../Controller/patientController.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient - Hospital Management System</title>
    <link rel="stylesheet" href="css/patient.css">
</head>

<body onload="loadDoctors()">

    <div class="menu">
        <b>Hospital Patient Portal</b>
        <a href="#dashboard">Dashboard</a>
        <a href="#doctors">Doctors</a>
        <a href="#book">Book Appointment</a>
        <a href="#appointments">My Appointments</a>
        <a href="#prescriptions">My Prescriptions</a>
        <a href="profile.php">Profile</a>
        <a class="logout" href="../Controller/logout.php">Logout</a>
    </div>

    <div class="content">

        <div id="dashboard">
            <h1>Dashboard</h1>
            <p>Welcome, <b><?php echo htmlspecialchars($patient["full_name"]); ?></b></p>

            <?php if ($message !== "") { echo "<p class='message " . $messageClass . "'>" . $message . "</p>"; } ?>

            <div class="cards">
                <div class="card">Total Appointments<br><span><?php echo $total; ?></span></div>
                <div class="card">Pending<br><span><?php echo $pending; ?></span></div>
                <div class="card">Approved<br><span><?php echo $approved; ?></span></div>
                <div class="card">Completed<br><span><?php echo $completed; ?></span></div>
            </div>
        </div>

        <div id="doctors" class="section">
            <h1>Available Doctors</h1>
            <input type="text" id="doctorSearch" class="search" placeholder="Search by name or specialization" onkeyup="showDoctors()">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Specialization</th>
                        <th>Available Days</th>
                        <th>Fee (Tk)</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="doctorsTable">
                </tbody>
            </table>
        </div>

        <div id="book" class="section">
            <h1>Book Appointment</h1>
            <form class="form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>#book" novalidate>
                <h3>New Appointment</h3>

                <label for="doctor">Doctor:</label>
                <select id="doctor" name="doctor_id">
                    <option value="">Select doctor</option>
                    <?php
                    while ($d = $doctors->fetch_assoc()) {
                        $selected = "";
                        if ($d["id"] == $doctorId) {
                            $selected = "selected";
                        }
                        echo "<option value='" . $d["id"] . "' " . $selected . ">" . htmlspecialchars($d["full_name"]) . " - " . htmlspecialchars($d["specialization"]) . "</option>";
                    }
                    ?>
                </select>
                <span class="error"><?php echo $doctorErr; ?></span>

                <label for="date">Date:</label>
                <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
                <span class="error"><?php echo $dateErr; ?></span>

                <label for="time">Time:</label>
                <select id="time" name="time">
                    <option value="">Select time</option>
                    <?php
                    foreach ($times as $t) {
                        $selected = "";
                        if ($t == $time) {
                            $selected = "selected";
                        }
                        echo "<option value='" . $t . "' " . $selected . ">" . $t . "</option>";
                    }
                    ?>
                </select>
                <span class="error"><?php echo $timeErr; ?></span>

                <label for="reason">Reason for visit:</label>
                <input type="text" id="reason" name="reason" value="<?php echo htmlspecialchars($reason); ?>">
                <span class="error"><?php echo $reasonErr; ?></span>

                <input type="submit" name="book_appointment" value="Book">
                <input type="reset" value="Clear">
            </form>
        </div>

        <div id="appointments" class="section">
            <h1>My Appointments</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Doctor</th>
                        <th>Specialization</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($appointments as $a) {
                        $doc = getUserById($conn, $a["doctor_id"]);
                        $action = "-";
                        if ($a["status"] == "Pending" || $a["status"] == "Approved") {
                            $action = "<form method='post' action='patient.php'>" .
                                "<input type='hidden' name='appointment_id' value='" . $a["id"] . "'>" .
                                "<input type='submit' name='cancel_appointment' value='Cancel'>" .
                                "</form>";
                        }
                        echo "<tr>";
                        echo "<td>" . $a["id"] . "</td>";
                        echo "<td>" . htmlspecialchars($doc["full_name"]) . "</td>";
                        echo "<td>" . htmlspecialchars($doc["specialization"]) . "</td>";
                        echo "<td>" . $a["appointment_date"] . "</td>";
                        echo "<td>" . htmlspecialchars($a["appointment_time"]) . "</td>";
                        echo "<td>" . htmlspecialchars($a["reason"]) . "</td>";
                        echo "<td><span class='" . $badge[$a["status"]] . "'>" . $a["status"] . "</span></td>";
                        echo "<td>" . $action . "</td>";
                        echo "</tr>";
                    }
                    if ($total == 0) {
                        echo "<tr><td colspan='8'>You have no appointments yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div id="prescriptions" class="section">
            <h1>My Prescriptions</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Advice</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $count = 0;
                    while ($p = $prescriptions->fetch_assoc()) {
                        $count++;
                        $doc = getUserById($conn, $p["doctor_id"]);
                        echo "<tr>";
                        echo "<td>" . $p["id"] . "</td>";
                        echo "<td>" . htmlspecialchars($doc["full_name"]) . "</td>";
                        echo "<td>" . $p["prescription_date"] . "</td>";
                        echo "<td>" . htmlspecialchars($p["medicine"]) . "</td>";
                        echo "<td>" . $p["quantity"] . "</td>";
                        echo "<td>" . htmlspecialchars($p["advice"]) . "</td>";
                        echo "<td><span class='" . $badge[$p["status"]] . "'>" . $p["status"] . "</span></td>";
                        echo "</tr>";
                    }
                    if ($count == 0) {
                        echo "<tr><td colspan='7'>No prescriptions yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

    <script src="js/patient.js"></script>
</body>

</html>
