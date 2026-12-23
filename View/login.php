<?php require "../Controller/loginController.php"; ?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hospital Management System</title>
    <link rel="stylesheet" href="css/common.css">
</head>

<body>

    <h2>
        Hospital Login
    </h2>

    <form class="box" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

        <?php if ($message !== "") { echo "<p class='form-message success'>" . $message . "</p>"; } ?>

        <?php if ($error !== "") { echo "<p class='form-message error'>" . $error . "</p>"; } ?>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <span class="error"><?php echo $emailErr; ?></span><br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password">
        <span class="error"><?php echo $passwordErr; ?></span><br><br>

        <input type="checkbox" id="remember" name="remember" <?php if (isset($_COOKIE["remember_email"])) echo "checked"; ?>>
        <label for="remember">Remember my email</label><br><br>

        <input type="submit" value="Login">

        <input type="reset" value="Reset">

        <p class="bottom-text">New user? <a href="register.php">Register here</a></p>
    </form>

</body>

</html>
