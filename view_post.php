<?php
/**
 * <summary>
 * Single blog post view page for the Blog System.
 * </summary>
 * <remarks>
 * Displays the full title and content of a single blog post, with options to edit or delete.
 * </remarks>
 */
include 'db.php';
$id = (int)$_GET['id'];
$post = $conn->query("SELECT * FROM posts WHERE id = $id")->fetch_assoc();
if (!$post) { die('Post not found.'); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
        <meta charset="UTF-8">
        <title><?php echo htmlspecialchars($post['title']); ?> — Articleo</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
                body { background: #faf9f6; font-family: 'Segoe UI', 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif; }
                .navbar { background: #fff; border-bottom: 1px solid #eee; position: sticky; top: 0; z-index: 1000; }
                .navbar-brand { font-weight: 700; font-size: 1.5rem; letter-spacing: 1px; }
                .post-card { max-width: 700px; margin: 3rem auto; border-radius: 16px; box-shadow: 0 2px 16px rgba(60,60,60,0.07); background: #fff; padding: 2.5rem; }
                .post-title { font-size: 2.2rem; font-weight: 700; margin-bottom: 1.2rem; }
                .author { font-size: 1em; color: #757575; display: flex; align-items: center; margin-bottom: 1.5rem; }
                .author-img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 0.7em; background: #eee; }
                .btn-primary { background: #1a8917; border: none; }
                .btn-primary:hover { background: #166d13; }
                .btn-danger { border-radius: 6px; }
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
                <li class="nav-item"><a class="nav-link" href="create_post.php"><i class="fa-solid fa-pen"></i> Write</a></li>
            </ul>
        </div>
    </div>
</nav>
<div class="container">
        <div class="post-card">
                <div class="post-title"><?php echo htmlspecialchars($post['title']); ?></div>
                <div class="author">
                        <img src="https://api.dicebear.com/7.x/initials/svg?seed=<?php echo urlencode($post['author'] ?: 'A'); ?>" class="author-img me-2" alt="author">
                        By <?php echo htmlspecialchars($post['author']); ?> &middot; <?php echo date('M d, Y', strtotime($post['created_at'])); ?>
                </div>
                <div class="mb-4" style="font-size:1.15rem; color:#222; line-height:1.7;">
                        <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </div>
                <div class="d-flex gap-2">
                        <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-primary btn-sm"><i class="fa-solid fa-pen"></i> Edit</a>
                        <a href="delete_post.php?id=<?php echo $post['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?');"><i class="fa-solid fa-trash"></i> Delete</a>
                        <a href="index.php" class="btn btn-secondary btn-sm"><i class="fa-solid fa-arrow-left"></i> Back to Posts</a>
                </div>
        </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
