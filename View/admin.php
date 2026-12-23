<?php require "../Controller/adminController.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Administrator Dashboard</title>
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>

  <aside class="sidebar-parent-container">
    <nav class="side-navbar" aria-label="Logout">
      <ul>
        <li class="top-logout">
          <img class="navicon" src="icon/logout.png" alt="">
          <a href="../Controller/logout.php">Logout</a>
        </li>
      </ul>
    </nav>

    <p>Workspace: Administrator</p>

    <nav class="side-navbar" aria-label="Administrator navigation">
      <ul>
        <li>
          <img class="navicon" src="icon/dash.png" alt="">
          <a href="#dashboard">Dashboard</a>
        </li>
        <li>
          <img class="navicon" src="icon/doc.png" alt="">
          <a href="#doctors">Manage Doctors</a>
        </li>
        <li>
          <img class="navicon" src="icon/pat.png" alt="">
          <a href="#patients">Manage Patients</a>
        </li>
        <li>
          <img class="navicon" src="icon/apt.png" alt="">
          <a href="#appointments">Manage Appointments</a>
        </li>
      </ul>
    </nav>
  </aside>

  <main class="content-container">
    <header class="topbar">
      <div class="topbar-title">
        <p>Workspace / Administrator</p>
        <h1>Administrator workspace</h1>
      </div>

      <div class="topbar-actions">
        <a class="profile" href="profile.php">
          <div class="profile-avatar">A</div>
          <div>
            <strong><?php echo htmlspecialchars($admin["full_name"]); ?></strong>
            <span>Administrator</span>
          </div>
        </a>
      </div>
    </header>

    <div id="dashboard">
      <section class="welcome">
        <h2>Welcome back, <?php echo htmlspecialchars($admin["full_name"]); ?></h2>
        <p>Here is what is happening across your hospital.</p>
      </section>

      <?php if ($message !== "") { echo "<p class='message " . $messageClass . "'>" . $message . "</p>"; } ?>

      <section class="summary-cards">
        <article class="card">
          <p>Total doctors</p>
          <h3><?php echo count($doctors); ?></h3>
          <span>Available for booking</span>
        </article>

        <article class="card">
          <p>Registered patients</p>
          <h3><?php echo count($patients); ?></h3>
          <span>Patient records</span>
        </article>

        <article class="card">
          <p>Total appointments</p>
          <h3><?php echo count($allAppointments); ?></h3>
          <span>All statuses</span>
        </article>

        <article class="card">
          <p>Pending requests</p>
          <h3><?php echo $pendingCount; ?></h3>
          <span>Needs attention</span>
        </article>
      </section>
    </div>

    <div id="doctors" class="admin-section">
      <section class="welcome">
        <h2>Manage Doctors</h2>
        <p>Add, edit and delete doctor information.</p>
      </section>

      <section class="manage-layout">
        <form class="panel form-panel" method="post" action="admin.php#doctors" novalidate>
          <h2><?php if ($editDoctorId == 0) { echo "Add new doctor"; } else { echo "Edit doctor"; } ?></h2>

          <input type="hidden" name="edit_id" value="<?php echo $editDoctorId; ?>">

          <label for="dName">Doctor name</label>
          <input type="text" id="dName" name="name" value="<?php echo htmlspecialchars($dName); ?>">
          <span class="error"><?php echo $dNameErr; ?></span>

          <?php if ($editDoctorId == 0) { ?>
          <label for="dEmail">Email (login ID)</label>
          <input type="email" id="dEmail" name="email" value="<?php echo htmlspecialchars($dEmail); ?>">
          <span class="error"><?php echo $dEmailErr; ?></span>
          <?php } else { ?>
          <p>Email (login ID): <b><?php echo htmlspecialchars($dEmail); ?></b></p>
          <?php } ?>

          <label for="dPhone">Phone</label>
          <input type="tel" id="dPhone" name="phone" value="<?php echo htmlspecialchars($dPhone); ?>">
          <span class="error"><?php echo $dPhoneErr; ?></span>

          <label for="dGender">Gender</label>
          <select id="dGender" name="gender">
            <option value="">Select gender</option>
            <?php
            echo makeOption("Male", $dGender);
            echo makeOption("Female", $dGender);
            echo makeOption("Other", $dGender);
            ?>
          </select>
          <span class="error"><?php echo $dGenderErr; ?></span>

          <label for="dSpecialization">Specialization</label>
          <input type="text" id="dSpecialization" name="specialization" value="<?php echo htmlspecialchars($dSpecialization); ?>">
          <span class="error"><?php echo $dSpecializationErr; ?></span>

          <label for="dDays">Available days</label>
          <input type="text" id="dDays" name="days" placeholder="e.g. Sat, Mon, Wed" value="<?php echo htmlspecialchars($dDays); ?>">
          <span class="error"><?php echo $dDaysErr; ?></span>

          <label for="dFee">Fee (Tk)</label>
          <input type="number" id="dFee" name="fee" value="<?php echo htmlspecialchars($dFee); ?>">
          <span class="error"><?php echo $dFeeErr; ?></span>

          <?php if ($editDoctorId == 0) { ?>
          <label for="dPassword">Password</label>
          <input type="password" id="dPassword" name="password">
          <span class="error"><?php echo $dPasswordErr; ?></span>
          <?php } ?>

          <input type="submit" class="primary-button" name="save_doctor" value="Save doctor">
          <a class="secondary-button" href="admin.php#doctors">Clear</a>
        </form>

        <div class="panel appointments-panel">
          <div class="panel-heading">
            <div>
              <h2>Doctors</h2>
              <p><?php echo count($doctors); ?> doctor(s)</p>
            </div>
          </div>

          <div class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Specialization</th>
                  <th>Days</th>
                  <th>Fee (Tk)</th>
                  <th>Email</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($doctors as $d) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($d["full_name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($d["specialization"]) . "</td>";
                    echo "<td>" . htmlspecialchars($d["available_days"]) . "</td>";
                    echo "<td>" . $d["fee"] . "</td>";
                    echo "<td>" . htmlspecialchars($d["email"]) . "</td>";
                    echo "<td>";
                    echo "<a class='small-button edit-button' href='admin.php?edit_doctor=" . $d["id"] . "#doctors'>Edit</a> ";
                    echo "<form method='post' action='admin.php'>";
                    echo "<input type='hidden' name='user_id' value='" . $d["id"] . "'>";
                    echo "<input type='submit' class='small-button delete-button' name='delete_doctor' value='Delete'>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
                if (count($doctors) == 0) {
                    echo "<tr><td colspan='6'>No doctors added yet</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>

    <div id="patients" class="admin-section">
      <section class="welcome">
        <h2>Manage Patients</h2>
        <p>View and manage registered patient information.</p>
      </section>

      <section class="manage-layout">
        <?php if ($editPatientId != 0) { ?>
        <form class="panel form-panel" method="post" action="admin.php#patients" novalidate>
          <h2>Edit patient</h2>

          <input type="hidden" name="edit_id" value="<?php echo $editPatientId; ?>">

          <label for="pName">Full name</label>
          <input type="text" id="pName" name="name" value="<?php echo htmlspecialchars($pName); ?>">
          <span class="error"><?php echo $pNameErr; ?></span>

          <label for="pPhone">Phone</label>
          <input type="tel" id="pPhone" name="phone" value="<?php echo htmlspecialchars($pPhone); ?>">
          <span class="error"><?php echo $pPhoneErr; ?></span>

          <label for="pGender">Gender</label>
          <select id="pGender" name="gender">
            <?php
            echo makeOption("Male", $pGender);
            echo makeOption("Female", $pGender);
            echo makeOption("Other", $pGender);
            ?>
          </select>
          <span class="error"><?php echo $pGenderErr; ?></span>

          <label for="pAge">Age</label>
          <input type="number" id="pAge" name="age" value="<?php echo htmlspecialchars($pAge); ?>">
          <span class="error"><?php echo $pAgeErr; ?></span>

          <input type="submit" class="primary-button" name="save_patient" value="Save patient">
          <a class="secondary-button" href="admin.php#patients">Cancel</a>
        </form>
        <?php } ?>

        <div class="panel appointments-panel <?php if ($editPatientId == 0) echo "full-width"; ?>">
          <div class="panel-heading">
            <div>
              <h2>Registered patients</h2>
              <p><?php echo count($patients); ?> patient(s)</p>
            </div>
          </div>

          <div class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Phone</th>
                  <th>Age</th>
                  <th>Gender</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php
                foreach ($patients as $p) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($p["full_name"]) . "</td>";
                    echo "<td>" . htmlspecialchars($p["email"]) . "</td>";
                    echo "<td>" . htmlspecialchars($p["phone"]) . "</td>";
                    echo "<td>" . $p["age"] . "</td>";
                    echo "<td>" . $p["gender"] . "</td>";
                    echo "<td>";
                    echo "<a class='small-button edit-button' href='admin.php?edit_patient=" . $p["id"] . "#patients'>Edit</a> ";
                    echo "<form method='post' action='admin.php'>";
                    echo "<input type='hidden' name='user_id' value='" . $p["id"] . "'>";
                    echo "<input type='submit' class='small-button delete-button' name='delete_patient' value='Delete'>";
                    echo "</form>";
                    echo "</td>";
                    echo "</tr>";
                }
                if (count($patients) == 0) {
                    echo "<tr><td colspan='6'>No patients registered yet</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </div>

    <div id="appointments" class="admin-section">
      <section class="welcome">
        <h2>Manage Appointments</h2>
        <p>View, update and delete all appointments.</p>
      </section>

      <div class="panel appointments-panel">
        <div class="panel-heading">
          <div>
            <h2>All appointments</h2>
            <p><?php echo count($appointments); ?> appointment(s)</p>
          </div>
          <form method="get" action="admin.php#appointments">
            <select name="status" class="status-filter">
              <?php
              echo makeOption("All", $filter);
              foreach ($statuses as $s) {
                  echo makeOption($s, $filter);
              }
              ?>
            </select>
            <input type="submit" class="small-button edit-button" value="Filter">
          </form>
        </div>

        <div class="table-scroll">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Doctor</th>
                <th>Date &amp; time</th>
                <th>Reason</th>
                <th>Status</th>
                <th>Change status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($appointments as $a) {
                  $patient = getUserById($conn, $a["patient_id"]);
                  $doctor = getUserById($conn, $a["doctor_id"]);
                  echo "<tr>";
                  echo "<td>" . $a["id"] . "</td>";
                  echo "<td>" . htmlspecialchars($patient["full_name"]) . "</td>";
                  echo "<td>" . htmlspecialchars($doctor["full_name"]) . "</td>";
                  echo "<td>" . $a["appointment_date"] . ", " . htmlspecialchars($a["appointment_time"]) . "</td>";
                  echo "<td>" . htmlspecialchars($a["reason"]) . "</td>";
                  echo "<td><span class='status " . $a["status"] . "'>" . $a["status"] . "</span></td>";
                  echo "<td>";
                  echo "<form method='post' action='admin.php'>";
                  echo "<input type='hidden' name='appointment_id' value='" . $a["id"] . "'>";
                  echo "<select name='status' class='status-select'>";
                  foreach ($statuses as $s) {
                      echo makeOption($s, $a["status"]);
                  }
                  echo "</select> ";
                  echo "<input type='submit' class='small-button edit-button' name='update_status' value='Update'>";
                  echo "</form>";
                  echo "</td>";
                  echo "<td>";
                  echo "<form method='post' action='admin.php'>";
                  echo "<input type='hidden' name='appointment_id' value='" . $a["id"] . "'>";
                  echo "<input type='submit' class='small-button delete-button' name='delete_appointment' value='Delete'>";
                  echo "</form>";
                  echo "</td>";
                  echo "</tr>";
              }
              if (count($appointments) == 0) {
                  echo "<tr><td colspan='8'>No appointments found</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
