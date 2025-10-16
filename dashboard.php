<?php
// dashboard.php - Articleo Dashboard (was index.php)
/**
 * <summary>
 * Dashboard page for Articleo.
 * </summary>
 * <remarks>
 * Displays all blog post titles and previews. Each title links to the full post view.
 * </remarks>
 */
session_start();
include 'db.php';
$result = $conn->query('SELECT * FROM posts ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard — Articleo</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background: #faf9f6; font-family: 'Segoe UI', 'Helvetica Neue', Arial, 'Liberation Sans', sans-serif; }
    .navbar { background: #fff; border-bottom: 1px solid #eee; position: sticky; top: 0; z-index: 1000; }
    .navbar-brand { font-weight: 700; font-size: 1.5rem; letter-spacing: 1px; }
    .main-header { text-align: center; margin: 3rem 0 2rem 0; }
    .main-header h1 { font-size: 2.8rem; font-weight: 700; margin-bottom: 0.5rem; }
    .main-header p { color: #757575; font-size: 1.2rem; }
    .card-post { border: none; border-radius: 16px; box-shadow: 0 2px 16px rgba(60,60,60,0.07); margin-bottom: 2.5rem; transition: box-shadow 0.2s; }
    .card-post:hover { box-shadow: 0 4px 32px rgba(60,60,60,0.13); }
    .card-title a { text-decoration: none; color: #222; font-weight: 600; }
    .card-title a:hover { color: #1a8917; }
    .author { font-size: 1em; color: #757575; display: flex; align-items: center; }
    .author-img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; margin-right: 0.5em; background: #eee; }
    .btn-success { background: #1a8917; border: none; }
    .btn-success:hover { background: #166d13; }
    .card-footer { background: #fff; border-top: none; }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light shadow-sm mb-4">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="dashboard.php">
      <img src="assets/articleo-logo.png" alt="Articleo Logo" style="height:40px;width:auto;" class="me-2">
      <span class="fw-bold" style="font-size:1.5rem;letter-spacing:1px;">Articleo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <?php if (isset($_SESSION['username'])): ?>
          <li class="nav-item"><span class="nav-link">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span></li>
          <li class="nav-item"><a class="nav-link" href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Login</a></li>
          <li class="nav-item"><a class="nav-link" href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<div class="main-header">
    <h1>Articleo Dashboard</h1>
    <p>Stories, ideas, and inspiration from our community.</p>
</div>
<div class="container">
  <div class="d-flex justify-content-end mb-4">
    <a href="create_post.php" class="btn btn-success"><i class="fa-solid fa-plus"></i> Write a Story</a>
  </div>
  <div class="row justify-content-center">
    <?php if ($result->num_rows === 0): ?>
      <div class="col-12">
        <div class="alert alert-info">No posts yet. Be the first to <a href="create_post.php">write one</a>!</div>
      </div>
    <?php endif; ?>
    <?php while($row = $result->fetch_assoc()): ?>
      <div class="col-md-8 col-lg-6">
        <div class="card card-post">
          <div class="card-body">
            <h5 class="card-title"><a href="view_post.php?id=<?php echo $row['id']; ?>"><?php echo htmlspecialchars($row['title']); ?></a></h5>
            <p class="card-text"><?php echo htmlspecialchars(substr($row['content'], 0, 150)); ?>... <a href="view_post.php?id=<?php echo $row['id']; ?>">Read More</a></p>
          </div>
          <div class="card-footer d-flex align-items-center">
            <img src="https://api.dicebear.com/7.x/initials/svg?seed=<?php echo urlencode($row['author'] ?: 'A'); ?>" class="author-img me-2" alt="author">
            <span class="author">By <?php echo htmlspecialchars($row['author']); ?> &middot; <?php echo date('M d, Y', strtotime($row['created_at'])); ?></span>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
