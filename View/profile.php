<?php require "../Controller/profileController.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Hospital Management System</title>
    <link rel="stylesheet" href="css/common.css">
</head>

<body>

    <div class="menu">
        <b><?php echo htmlspecialchars($user["role"]); ?> Portal</b>
        <a href="dashboard.php">Back to Dashboard</a>
        <a class="logout-link" href="../Controller/logout.php">Logout</a>
    </div>

    <h2>
        My Profile
    </h2>

    <form class="box" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

        <?php if ($message !== "") { echo "<p class='form-message success'>" . $message . "</p>"; } ?>

        <div class="hint">
            <p>User Type: <b><?php echo htmlspecialchars($user["role"]); ?></b></p>
            <p>Email (login ID): <b><?php echo htmlspecialchars($user["email"]); ?></b></p>
        </div>

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span><br><br>

        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
        <span class="error"><?php echo $phoneErr; ?></span><br><br>

        <label>Gender:</label><br>

        <input type="radio" id="male" name="gender" value="Male" <?php if ($gender == "Male") echo "checked"; ?>>
        <label for="male">Male</label>

        <input type="radio" id="female" name="gender" value="Female" <?php if ($gender == "Female") echo "checked"; ?>>
        <label for="female">Female</label>

        <input type="radio" id="other" name="gender" value="Other" <?php if ($gender == "Other") echo "checked"; ?>>
        <label for="other">Other</label>
        <span class="error"><?php echo $genderErr; ?></span><br><br>

        <?php if ($user["role"] == "Patient") { ?>
        <label for="age">Age:</label><br>
        <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>">
        <span class="error"><?php echo $ageErr; ?></span><br><br>
        <?php } ?>

        <?php if ($user["role"] == "Doctor") { ?>
        <label for="specialization">Specialization:</label><br>
        <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($specialization); ?>">
        <span class="error"><?php echo $specializationErr; ?></span><br><br>
        <?php } ?>

        <input type="submit" name="save_profile" value="Save Profile">
    </form>

    <h2>
        Change Password
    </h2>

    <form class="box" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

        <label for="current">Current Password:</label><br>
        <input type="password" id="current" name="current">
        <span class="error"><?php echo $currentErr; ?></span><br><br>

        <label for="new">New Password:</label><br>
        <input type="password" id="new" name="new">
        <span class="error"><?php echo $newErr; ?></span><br><br>

        <label for="confirm">Confirm New Password:</label><br>
        <input type="password" id="confirm" name="confirm">
        <span class="error"><?php echo $confirmErr; ?></span><br><br>

        <input type="submit" name="change_password" value="Change Password">

        <input type="reset" value="Reset">
    </form>

</body>

</html>
