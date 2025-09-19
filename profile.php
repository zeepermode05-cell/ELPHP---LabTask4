<?php
// Start the session to access user data
session_start();

// Check if the user is logged in via session
if (!isset($_SESSION['user'])) {
    header("Location: index.php"); // Redirect to login page if not logged in
    exit();
}

// Get the user info from session
$user_email = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <!-- Include Bootstrap for styling -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <h2 class="mt-5">Welcome to Your Profile</h2>
    
    <div class="card mt-4">
        <div class="card-body">
            <h5 class="card-title">User Details</h5>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user_email); ?></p>
            <!-- You can add more user information here as needed -->
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>
</div>

<!-- Include Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
