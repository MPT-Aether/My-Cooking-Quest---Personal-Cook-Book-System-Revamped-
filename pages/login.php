<?php $site_root = ''; $assets = '../assets/'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Log In - My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/auth.css?v=<?= (int) @filemtime(__DIR__ . '/../style/auth.css') ?>">
</head>

<body class="auth-page auth-page--login">
  <header class="auth-bar">
    <a class="brand" href="index.php" aria-label="My Cooking Quest - home">
      <img class="brand__logo" src="<?= $assets ?>logo.png" alt="">
      <span class="brand__name">My Cooking Quest</span>
    </a>
    <a class="pill-link" href="signup.php">Sign Up</a>
  </header>

  <main class="auth-main" id="main">
    <h1>Welcome Back!</h1>
    <form class="auth-card" id="loginForm" novalidate>
      <label class="sr-only" for="email">Enter Email</label>
      <input type="email" id="email" name="email" placeholder="Enter Email" autocomplete="email" required>
      <label class="sr-only" for="password">Enter Password</label>
      <input type="password" id="password" name="password" placeholder="Enter Password" autocomplete="current-password" required>
      <button type="submit" class="auth-submit">Log In</button>
      <p class="auth-switch">New here? <a href="signup.php">Click here to Sign Up</a></p>
      <p class="form-error" role="alert" hidden></p>
    </form>
  </main>

  <script src="../js/accounts.js"></script>
  <script src="../js/auth.js"></script>
</body>
</html>
