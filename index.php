<?php
session_start(); // Ensure session is started at the top
include('database/database.php'); // Include the database connection
include('auth/auth_functions.php'); // Include the authentication functions

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $email = $_POST['email']; // Use email instead of username
    $password = $_POST['password'];

    // Attempt user login
    $user = authenticateUser($pdo, $email, $password);

    if ($user) {
        $login_type = 'donor';
    } else {
        // Attempt admin login
        $user = authenticateAdmin($pdo, $email, $password);
        if ($user) {
            $login_type = 'admin';
        } else {
            // Attempt hospital login
            $user = authenticateHospital($pdo, $email, $password);
            if ($user) {
                $login_type = 'hospital';
            } else {
                $user = false;
            }
        }
    }

    if ($user) {
        // Set session variables
        switch ($login_type) {
            case 'donor':
                $_SESSION['user_id'] = $user['donor_id'];
                $_SESSION['login_type'] = 'donor';
                header('Location: donors/donors_dashboard.php');
                break;
            case 'admin':
                $_SESSION['user_id'] = $user['admin_id'];
                $_SESSION['login_type'] = 'admin';
                header('Location: admin/admin_dashboard.php');
                break;
            case 'hospital':
                $_SESSION['user_id'] = $user['hospital_id'];
                $_SESSION['login_type'] = 'hospital';
                header('Location: hospitals/hospital_dashboard.php');
                break;
        }
        exit();
    } else {
        $error_message = "Invalid email or password. Please try again.";
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/login.css">
    <title>Login Form</title>
</head>

<body>

    <div class="login-container">
        <h2>Login</h2>

        <?php if (isset($error_message)): ?>
            <p style="color: red;">
                <?php echo $error_message; ?>
            </p>
        <?php endif; ?>

        <form action="index.php" method="POST">
            <div class="input-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="input-field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="submit-btn">Login</button>
        </form>

        <!-- Link to the registration form -->
        <p>No Account? <a href="register_form.php">Register</a></p>
    </div>
    

</body>

</html>