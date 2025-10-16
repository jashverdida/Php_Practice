<?php
/**
 * <summary>
 * Blog post deletion script for the Blog System.
 * </summary>
 * <remarks>
 * Deletes a blog post from the database by ID and redirects to the main page.
 * </remarks>
 */
include 'db.php';
$id = (int)$_GET['id'];
$conn->query("DELETE FROM posts WHERE id = $id");
header('Location: landing.php');
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Post - Articleo</title>
    <!-- Add your CSS files here -->
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/articleo-logo.png" alt="Articleo Logo" style="height:40px;width:auto;" class="me-2">
                <span class="fw-bold" style="font-size:1.5rem;letter-spacing:1px;">Articleo</span>
            </a>
            <!-- Add your navbar items here -->
        </div>
    </nav>

    <!-- Main content -->
    <div class="container mt-5">
        <h1 class="text-center">Post Deleted</h1>
        <p class="text-center">The blog post has been successfully deleted.</p>
        <div class="text-center">
            <a href="index.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light text-center text-lg-start mt-auto">
        <div class="container p-4">
            <!-- Add your footer content here -->
            <p class="text-center">© 2023 Articleo. All rights reserved.</p>
        </div>
    </footer>

    <!-- Add your JavaScript files here -->
    <script src="assets/js/scripts.js"></script>
</body>
</html>
