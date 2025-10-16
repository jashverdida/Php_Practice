<?php
// landing.php - Articleo Landing Page
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Articleo — Elevate, Learn, Share</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body { background: #faf9f6; }
    .hero {
      min-height: 90vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
    }
    .hero-logo {
      height: 90px;
      margin-bottom: 1.5rem;
    }
    .hero-title {
      font-size: 2.8rem;
      font-weight: 700;
      margin-bottom: 1rem;
    }
    .hero-desc {
      font-size: 1.3rem;
      color: #555;
      margin-bottom: 2.5rem;
    }
    .hero-btns .btn {
      min-width: 140px;
      font-size: 1.1rem;
      margin: 0 0.5rem;
      border-radius: 8px;
    }
    .hero-btns .btn-primary { background: #3b82f6; border: none; }
    .hero-btns .btn-primary:hover { background: #2563eb; }
    .hero-btns .btn-outline-secondary { border: 2px solid #3b82f6; color: #3b82f6; }
    .hero-btns .btn-outline-secondary:hover { background: #3b82f6; color: #fff; }
    .hero-illus { max-width: 340px; margin: 2rem auto 0; }
    @media (max-width: 768px) {
      .hero-title { font-size: 2rem; }
      .hero-logo { height: 60px; }
      .hero-illus { max-width: 220px; }
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="landing.php">
        <img src="assets/articleo-logo.png" alt="Articleo Logo" class="hero-logo me-2">
        <span class="fw-bold" style="font-size:1.5rem;letter-spacing:1px;">Articleo</span>
      </a>
      <div>
        <a href="login.php" class="btn btn-outline-secondary me-2">Sign in</a>
        <a href="register.php" class="btn btn-primary">Sign up</a>
      </div>
    </div>
  </nav>
  <section class="hero">
    <img src="assets/articleo-logo.png" alt="Articleo Logo" class="hero-logo">
    <div class="hero-title">Elevate, Learn, Share</div>
    <div class="hero-desc">Welcome to Articleo — your space to discover, write, and share insightful articles.<br>Join a community of learners and storytellers.</div>
    <div class="hero-btns mb-4">
      <a href="register.php" class="btn btn-primary">Get Started</a>
      <a href="login.php" class="btn btn-outline-secondary">Sign in</a>
    </div>
    <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=500&q=80" alt="Landing Illustration" class="hero-illus rounded shadow">
  </section>
  <footer class="bg-white border-top py-4 mt-5">
    <div class="container text-center">
      <div class="mb-2">
        <a href="landing.php" class="fw-bold text-success text-decoration-none">Articleo</a> &copy; <?php echo date('Y'); ?>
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
