<?php $site_root = ''; $site_active = ''; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Favorites - My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/favorites.css?v=<?= (int) @filemtime(__DIR__ . '/../style/favorites.css') ?>">
</head>

<body>
  <?php include __DIR__ . '/../includes/site_header.php'; ?>

  <main id="main">
    <section class="band" aria-label="Favorites">
      <div class="page-banner grid-paper">
        <h1>❤︎ Recipes I Wanna Try</h1>
        <p class="page-banner__script">Saved for later.</p>
      </div>
    </section>

    <section class="wrap favorites-wrap">
      <p class="favorites-hint">Dishes you saved using <b>Wanna try?</b> on any recipe page.</p>
      <div class="grid-container" id="favoritesGrid"></div>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/site_footer.php'; ?>

  <script src="../js/accounts.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/site_nav.js"></script>
  <script src="../js/saved_list.js"></script>
  <script src="../js/favorites.js"></script>
</body>
</html>
