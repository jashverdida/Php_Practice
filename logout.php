<?php
/**
 * <summary>
 * User logout script for the Blog System.
 * </summary>
 * <remarks>
 * Destroys the session and redirects to the login page.
 * </remarks>
 */
session_start();
session_destroy();
header('Location: login.php');
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - Articleo</title>
    <!-- Add your CSS and other head elements here -->
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/articleo-logo.png" alt="Articleo Logo" style="height:40px;width:auto;" class="me-2">
                <span class="fw-bold" style="font-size:1.5rem;letter-spacing:1px;">Articleo</span>
            </a>
            <!-- Add other navbar items here -->
        </div>
    </nav>

    <!-- Main content -->
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="alert alert-success text-center" role="alert">
                    You have been logged out successfully.
                </div>
                <div class="text-center">
                    <a href="login.php" class="btn btn-primary">Login Again</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Add your JavaScript files here -->
</body>
</html>
