<?php
/**
 * <summary>
 * Blog post edit page for the Blog System.
 * </summary>
 * <remarks>
 * Allows editing of blog post title, content, and author. Updates the database on submit.
 * </remarks>
 */
include 'db.php';
$id = (int)$_GET['id'];
$post = $conn->query("SELECT * FROM posts WHERE id = $id")->fetch_assoc();
if (!$post) { die('Post not found.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $content = $conn->real_escape_string($_POST['content']);
    $author = $conn->real_escape_string($_POST['author']);
    $conn->query("UPDATE posts SET title='$title', content='$content', author='$author' WHERE id=$id");
    header('Location: landing.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
  <title>Edit Story — Articleo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #faf9f6; font-family: 'Segoe UI', 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif; }
        .navbar { background: #fff; border-bottom: 1px solid #eee; position: sticky; top: 0; z-index: 1000; }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; letter-spacing: 1px; }
        .form-card { max-width: 600px; margin: 3rem auto; border-radius: 16px; box-shadow: 0 2px 16px rgba(60,60,60,0.07); background: #fff; padding: 2rem; }
        .form-title { text-align: center; font-weight: 700; font-size: 2rem; margin-bottom: 1.5rem; }
        .btn-primary { background: #1a8917; border: none; }
        .btn-primary:hover { background: #166d13; }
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
    <div class="form-title">Edit Story</div>
    <form method="post">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" value="<?php echo htmlspecialchars($post['title']); ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="8" required><?php echo htmlspecialchars($post['content']); ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" name="author" class="form-control" value="<?php echo htmlspecialchars($post['author']); ?>">
        </div>
        <button type="submit" class="btn btn-primary w-100">Update</button>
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
