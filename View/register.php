<?php require "../Controller/registerController.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration - Hospital Management System</title>
    <link rel="stylesheet" href="css/common.css">
</head>

<body>

    <h2>
        Registration
    </h2>

    <form class="box" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

        <label for="role">Register as:</label><br>
        <select id="role" name="role">
            <option value="">Select user type</option>
            <option value="Patient" <?php if ($role == "Patient") echo "selected"; ?>>Patient</option>
            <option value="Doctor" <?php if ($role == "Doctor") echo "selected"; ?>>Doctor</option>
            <option value="Pharmacist" <?php if ($role == "Pharmacist") echo "selected"; ?>>Pharmacist</option>
            <option value="Administrator" <?php if ($role == "Administrator") echo "selected"; ?>>Administrator</option>
        </select>
        <span class="error"><?php echo $roleErr; ?></span><br><br>

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">
        <span class="error"><?php echo $nameErr; ?></span><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailErr; ?></span><br><br>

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

        <label for="age">Age (only for patients):</label><br>
        <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($age); ?>">
        <span class="error"><?php echo $ageErr; ?></span><br><br>

        <label for="specialization">Specialization (only for doctors):</label><br>
        <input type="text" id="specialization" name="specialization" value="<?php echo htmlspecialchars($specialization); ?>">
        <span class="error"><?php echo $specializationErr; ?></span><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password">
        <span class="error"><?php echo $passwordErr; ?></span><br><br>

        <label for="confirm">Confirm Password:</label><br>
        <input type="password" id="confirm" name="confirm">
        <span class="error"><?php echo $confirmErr; ?></span><br><br>

        <input type="submit" value="Register">

        <input type="reset" value="Reset">

        <p class="bottom-text">Already have an account? <a href="login.php">Login here</a></p>
    </form>

</body>

</html>
