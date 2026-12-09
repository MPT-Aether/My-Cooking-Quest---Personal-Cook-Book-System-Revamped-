<?php $site_root = ''; $assets = '../assets/'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Create an Account - My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/auth.css?v=<?= (int) @filemtime(__DIR__ . '/../style/auth.css') ?>">
</head>

<body class="auth-page auth-page--signup">
  <header class="auth-bar">
    <a class="brand" href="index.php" aria-label="My Cooking Quest - home">
      <img class="brand__logo" src="<?= $assets ?>logo.png" alt="">
      <span class="brand__name">My Cooking Quest</span>
    </a>
    <a class="pill-link" href="login.php">Login</a>
  </header>

  <main class="auth-main" id="main">
    <h1>Create an Account</h1>
    <form class="auth-card" id="signupForm" novalidate>
      <label class="sr-only" for="name">Enter Full Name</label>
      <input type="text" id="name" name="name" placeholder="Enter Full Name" autocomplete="name" required>
      
      <label class="sr-only" for="email">Enter Email</label>
      <input type="email" id="email" name="email" placeholder="Enter Email" autocomplete="email" required>
      
      <label class="sr-only" for="password">Create Password</label>
      <input type="password" id="password" name="password" placeholder="Create Password" autocomplete="new-password" required>
      
      <label class="sr-only" for="confirm">Re-Enter Password</label>
      <input type="password" id="confirm" name="confirm" placeholder="Re-Enter Password" autocomplete="new-password" required>
      
      <button type="submit" class="auth-submit">Sign Up</button>
      
      <p class="auth-switch">Already have an account? <a href="login.php">Click here to Login</a></p>
      <p class="form-error" role="alert" hidden></p>
    </form>
  </main>

  <script src="../js/accounts.js"></script>
  <script src="../js/auth.js"></script>
</body>
</html>
