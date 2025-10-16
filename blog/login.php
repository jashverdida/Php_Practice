<?php
/**
 * <summary>
 * User login page for the Blog System.
 * </summary>
 * <remarks>
 * Allows users to log in with their username and password. Uses sessions for authentication.
 * </remarks>
 */
session_start();
include 'db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
        // Support both hashed and plain text passwords for legacy users
        if (password_verify($password, $user['password']) || $password === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: dashboard.php');
            exit;
        } else {
            $message = 'Invalid password.';
        }
    } else {
        $message = 'User not found.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login — Articleo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #faf9f6; }
        .split-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .split-card { background: #fff; border-radius: 18px; box-shadow: 0 2px 16px rgba(60,60,60,0.07); overflow: hidden; display: flex; max-width: 900px; width: 100%; }
        .split-left { flex: 1; display: flex; align-items: center; justify-content: center; background: #fff; }
        .split-left img { max-width: 80%; height: auto; }
        .split-right { flex: 1; padding: 3rem 2.5rem; display: flex; flex-direction: column; justify-content: center; }
        .split-right h2 { font-weight: 700; font-size: 2.2rem; margin-bottom: 2rem; }
        .input-group-text { background: #fff; border-right: 0; }
        .form-control { border-left: 0; }
        .btn-login { background: #3b82f6; border: none; }
        .btn-login:hover { background: #2563eb; }
        .social-btns a { width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center; font-size: 1.2rem; border-radius: 8px; margin: 0 4px; }
        .social-btns .btn-facebook { background: #1877f2; color: #fff; }
        .social-btns .btn-twitter { background: #1da1f2; color: #fff; }
        .social-btns .btn-google { background: #ea4335; color: #fff; }
        .form-check-label { font-size: 0.98rem; }
        .create-link { font-size: 1rem; margin-top: 1rem; display: block; text-align: left; }
        @media (max-width: 768px) {
            .split-card { flex-direction: column; }
            .split-left, .split-right { flex: none; width: 100%; }
            .split-right { padding: 2rem 1rem; }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="landing.php">
      <img src="assets/articleo-logo.png" alt="Articleo Logo" style="height:40px;width:auto;" class="me-2">
      <span class="fw-bold" style="font-size:1.5rem;letter-spacing:1px;">Articleo</span>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="landing.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="register.php">Sign Up</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<div class="split-container">
  <div class="split-card">
    <div class="split-left">
      <img src="https://images.unsplash.com/photo-1519125323398-675f0ddb6308?auto=format&fit=crop&w=500&q=80" alt="Login illustration" style="max-width:80%;height:auto;">
    </div>
    <div class="split-right">
      <h2>Sign in</h2>
      <?php if ($message): ?><div class="alert alert-danger text-center mb-3"><?php echo $message; ?></div><?php endif; ?>
      <form method="post">
        <div class="mb-3 input-group">
          <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
          <input type="text" name="username" class="form-control" placeholder="Your Name" required>
        </div>
        <div class="mb-3 input-group">
          <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="remember" name="remember">
          <label class="form-check-label" for="remember">Remember me</label>
        </div>
        <button type="submit" class="btn btn-login w-100 mb-3">Log in</button>
      </form>
      <div class="text-center mt-2">
        <span class="text-muted">Don't have an account?</span>
        <a href="register.php" class="ms-2 text-decoration-underline fw-semibold" style="color:#3b82f6; cursor:pointer;">Sign up</a>
      </div>
      <div class="text-center mb-2 mt-3">Or login with</div>
      <div class="social-btns d-flex justify-content-center mb-4">
        <a href="#" class="btn btn-facebook" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="#" class="btn btn-twitter" title="Twitter"><i class="fa-brands fa-twitter"></i></a>
        <a href="#" class="btn btn-google" title="Google"><i class="fa-brands fa-google"></i></a>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
