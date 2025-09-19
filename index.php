<?php
// Start session to store user data
session_start();

// Example user data for demonstration
$valid_users = [
    "edmarangelo9595@gmail.com" => "#Edmar05", // email => password
];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate login
    if (isset($valid_users[$email]) && $valid_users[$email] === $password) {
        // Store user info in session
        $_SESSION['user'] = $email;

        // Redirect to profile page
        header("Location: profile.php?user=" . urlencode($email));
        exit();
    } else {
        $error_message = "Invalid email or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <!-- Include Bootstrap for styling -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2 class="mt-5">Login</h2>
    <form action="index.php" method="POST" class="mt-4">
        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" name="email" class="form-control" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" class="form-control" id="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <?php
    // Display error message if login fails
    if (isset($error_message)) {
        echo '<div class="alert alert-danger mt-3" role="alert">' . $error_message . '</div>';
    }
    ?>
</div>

<!-- Include Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
