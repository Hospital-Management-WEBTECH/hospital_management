<?php require "../Controller/pharmacistController.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacist - Hospital Management System</title>
    <link rel="stylesheet" href="css/pharmacist.css">
</head>

<body>

    <div class="menu">
        <b>Hospital Pharmacy</b>
        <a href="#dashboard">Dashboard</a>
        <a href="#prescriptions">Prescriptions</a>
        <a href="#medicines">Medicines</a>
        <a href="#stock">Stock</a>
        <a href="profile.php">Profile</a>
        <a class="logout" href="../Controller/logout.php">Logout</a>
    </div>

    <div class="content">

        <div id="dashboard">
            <h1>Dashboard</h1>
            <p>Welcome, <b><?php echo htmlspecialchars($pharmacist["full_name"]); ?></b></p>

            <?php if ($message !== "") { echo "<p class='message " . $messageClass . "'>" . $message . "</p>"; } ?>

            <div class="cards">
                <div class="card">Total Medicines<br><span><?php echo count($medicines); ?></span></div>
                <div class="card">Low Stock<br><span><?php echo $low; ?></span></div>
                <div class="card">Out of Stock<br><span><?php echo $out; ?></span></div>
                <div class="card">Pending Prescriptions<br><span><?php echo $pendingCount; ?></span></div>
            </div>
        </div>

        <div id="prescriptions" class="section">
            <h1>Prescriptions</h1>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Medicine</th>
                        <th>Quantity</th>
                        <th>Advice</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($prescriptions as $p) {
                        $patient = getUserById($conn, $p["patient_id"]);
                        $doctor = getUserById($conn, $p["doctor_id"]);
                        $action = "Done";
                        if ($p["status"] == "Pending") {
                            $action = "<form method='post' action='pharmacist.php'>" .
                                "<input type='hidden' name='prescription_id' value='" . $p["id"] . "'>" .
                                "<input type='submit' name='dispense' value='Dispense'>" .
                                "</form>";
                        }
                        echo "<tr>";
                        echo "<td>" . $p["id"] . "</td>";
                        echo "<td>" . htmlspecialchars($patient["full_name"]) . "</td>";
                        echo "<td>" . htmlspecialchars($doctor["full_name"]) . "</td>";
                        echo "<td>" . $p["prescription_date"] . "</td>";
                        echo "<td>" . htmlspecialchars($p["medicine"]) . "</td>";
                        echo "<td>" . $p["quantity"] . "</td>";
                        echo "<td>" . htmlspecialchars($p["advice"]) . "</td>";
                        echo "<td>" . $p["status"] . "</td>";
                        echo "<td>" . $action . "</td>";
                        echo "</tr>";
                    }
                    if (count($prescriptions) == 0) {
                        echo "<tr><td colspan='9'>No prescriptions yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div id="medicines" class="section">
            <h1>Medicines</h1>

            <form class="form" method="post" action="pharmacist.php#medicines" novalidate>
                <h3><?php if ($editId == 0) { echo "Add Medicine"; } else { echo "Edit Medicine"; } ?></h3>

                <input type="hidden" name="edit_id" value="<?php echo $editId; ?>">

                <label for="medName">Medicine name:</label>
                <input type="text" id="medName" name="name" value="<?php echo htmlspecialchars($name); ?>">
                <span class="error"><?php echo $nameErr; ?></span>

                <label for="medPrice">Price (Tk):</label>
                <input type="number" id="medPrice" name="price" value="<?php echo htmlspecialchars($price); ?>">
                <span class="error"><?php echo $priceErr; ?></span>

                <label for="medStock">Stock quantity:</label>
                <input type="number" id="medStock" name="stock" value="<?php echo htmlspecialchars($stock); ?>">
                <span class="error"><?php echo $stockErr; ?></span>

                <input type="submit" name="save_medicine" value="Save">
                <a class="clear-link" href="pharmacist.php#medicines">Clear</a>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price (Tk)</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($medicines as $m) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($m["name"]) . "</td>";
                        echo "<td>" . $m["price"] . "</td>";
                        echo "<td>" . $m["stock"] . "</td>";
                        echo "<td>";
                        echo "<a class='edit-link' href='pharmacist.php?edit=" . $m["id"] . "#medicines'>Edit</a> ";
                        echo "<form method='post' action='pharmacist.php'>";
                        echo "<input type='hidden' name='medicine_id' value='" . $m["id"] . "'>";
                        echo "<input type='submit' class='delete' name='delete_medicine' value='Delete'>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    if (count($medicines) == 0) {
                        echo "<tr><td colspan='4'>No medicines yet</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div id="stock" class="section">
            <h1>Stock</h1>
            <table>
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Current Stock</th>
                        <th>Status</th>
                        <th>New Quantity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($medicines as $m) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($m["name"]) . "</td>";
                        echo "<td>" . $m["stock"] . "</td>";
                        echo "<td>" . stockStatus($m["stock"]) . "</td>";
                        echo "<td>";
                        echo "<form method='post' action='pharmacist.php'>";
                        echo "<input type='hidden' name='medicine_id' value='" . $m["id"] . "'>";
                        echo "<input type='number' name='new_stock' value='" . $m["stock"] . "'> ";
                        echo "<input type='submit' name='update_stock' value='Update'>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>
