<?php
/**
 * <summary>
 * Blog post creation page for the Blog System.
 * </summary>
 * <remarks>
 * Provides a form to add a new blog post. On submit, inserts the post into the database.
 * </remarks>
 */
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $author = $conn->real_escape_string($_POST['author']);
    $conn->query("INSERT INTO posts (title, content, author) VALUES ('$title', '$content', '$author')");
    header('Location: landing.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <title>Write a Story — Articleo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #faf9f6; font-family: 'Segoe UI', 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif; }
        .navbar { background: #fff; border-bottom: 1px solid #eee; position: sticky; top: 0; z-index: 1000; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; letter-spacing: 1px; }
        .form-card { max-width: 600px; margin: 3rem auto; border-radius: 16px; box-shadow: 0 2px 16px rgba(60,60,60,0.07); background: #fff; padding: 2rem; }
        .form-title { text-align: center; font-weight: 700; font-size: 2rem; margin-bottom: 1.5rem; }
        .btn-success { background: #1a8917; border: none; }
        .btn-success:hover { background: #166d13; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm mb-4">
  <div class="container">
  <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img src="assets/articleo-logo.png" alt="Articleo Logo" style="height:40px;width:auto;" class="me-2">
      <span class="fw-bold" style="font-size:1.5rem;letter-spacing:1px;">Articleo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
        <li class="nav-item"><a class="nav-link active" href="create_post.php"><i class="fa-solid fa-pen"></i> Write</a></li>
      </ul>
    </div>
  </div>
</nav>
<div class="container">
<div class="form-card">
    <div class="form-title">Write a Story</div>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="8" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control">
        </div>
        <button type="submit" class="btn btn-success w-100">Publish</button>
        <a href="index.php" class="btn btn-link w-100 mt-2">Cancel</a>
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</div>
<footer class="bg-white border-top mt-5 py-4">
  <div class="container text-center">
    <div class="mb-2">
      <a href="index.php" class="fw-bold text-success text-decoration-none">Articleo</a> &copy; <?php echo date('Y'); ?>
    </div>
    <div>
      <a href="#" class="text-muted mx-2"><i class="fa-brands fa-twitter"></i></a>
      <a href="#" class="text-muted mx-2"><i class="fa-brands fa-facebook"></i></a>
      <a href="#" class="text-muted mx-2"><i class="fa-brands fa-github"></i></a>
    </div>
  </div>
</footer>
</body>
</html>
