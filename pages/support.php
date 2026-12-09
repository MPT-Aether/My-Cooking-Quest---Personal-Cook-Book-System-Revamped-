<?php
$site_root = '';
$site_active = 'support';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Support - My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/about_us.css?v=<?= (int) @filemtime(__DIR__ . '/../style/about_us.css') ?>">
</head>
<body>
  <?php include __DIR__ . '/../includes/site_header.php'; ?>

  <main id="main">
    <section class="band" aria-label="Support">
      <div class="page-banner grid-paper">
        <h1>Support</h1>
        <p class="page-banner__script">We are here to help.</p>
      </div>
    </section>

    <section class="wrap content-page">
      <div class="card-trio">
        <article class="mini-card"><h3>Getting started</h3><p>New here? Open <a href="all_recipes_list.php">All Recipes</a>, pick a dish, and press <b>Start Cooking</b>.</p></article>
        <article class="mini-card"><h3>Account help</h3><p>Forgot something? You can <a href="signup.php">create a new account</a> or <a href="login.php">log in</a> again. Accounts live in your browser on this computer.</p></article>
        <article class="mini-card"><h3>Something not working?</h3><p>Check the <a href="faq.php">FAQ</a> first. If a page looks wrong, try refreshing with Ctrl + F5, then tell your site administrator what you were doing.</p></article>
      </div>

      <article class="prose-card">
        <h2 class="section-title">Tips for saving your edits</h2>
        <ul class="tips">
          <li>The site must be running with PHP (for example <code>php -S localhost:8000</code>) for the Save buttons to work.</li>
          <li>Nutrition values can include a daily-value percentage, like <code>79 (10%)</code>.</li>
          <li>Drag the <b>⋮⋮</b> handle to reorder additional nutrients.</li>
          <li>Recipe edits are stored in the <code>data</code> folder: <code>nutrition.json</code>, <code>ingredients.json</code> and <code>instructions.json</code>.</li>
        </ul>
      </article>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/site_footer.php'; ?>

  <script src="../js/accounts.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/site_nav.js"></script>
  <script src="../js/saved_list.js"></script>
</body>
</html>
