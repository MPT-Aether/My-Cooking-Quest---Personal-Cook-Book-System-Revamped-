<?php $site_root = ''; $site_active = 'about'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>About Us - My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/about_us.css?v=<?= (int) @filemtime(__DIR__ . '/../style/about_us.css') ?>">
</head>

<body>
  <?php include __DIR__ . '/../includes/site_header.php'; ?>

  <main id="main">
    <section class="band" aria-label="About Us">
      <div class="page-banner grid-paper">
        <h1>About Us</h1>
        <p class="page-banner__script">Cooking for everyone.</p>
      </div>
    </section>

    <section class="wrap content-page">
      <article class="prose-card">
        <p class="eyebrow">An interactive website for accessible delicacies</p>
        <h2 class="section-title">Why Cooking Quest?</h2>
        <p>
          Welcome to <b>Cooking Quest!</b> This website is designed to help you explore and create delicious recipes that are accessible to everyone. Whether you're a beginner or an experienced cook, you'll find a variety of recipes, cooking tips, and resources to enhance your culinary journey.
        </p>
      </article>

      <div class="card-trio">
        <article class="mini-card"><h3>Cook along</h3><p>Every recipe has a step-by-step guide, so you always know what comes next.</p></article>
        <article class="mini-card"><h3>Know what you eat</h3><p>Nutrition facts per serving, with daily-value percentages, sit beside each recipe.</p></article>
        <article class="mini-card"><h3>Make it yours</h3><p>Edit ingredients, nutrition and instructions, and save dishes to your list or favorites.</p></article>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/site_footer.php'; ?>

  <script src="../js/accounts.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/site_nav.js"></script>
  <script src="../js/saved_list.js"></script>
</body>
</html>