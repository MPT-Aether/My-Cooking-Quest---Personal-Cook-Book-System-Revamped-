<?php $site_root = ''; $site_active = 'faq'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>FAQ - My Cooking Quest</title>
  
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  
  <link rel="stylesheet" href="../style/about_us.css?v=<?= (int) @filemtime(__DIR__ . '/../style/about_us.css') ?>">
</head>

<body>
  <?php include __DIR__ . '/../includes/site_header.php'; ?>

  <main id="main">
    <section class="band" aria-label="FAQ">
      <div class="page-banner grid-paper">
        <h1>FAQ</h1>
        <p class="page-banner__script">Answers to common questions.</p>
      </div>
    </section>

    <section class="wrap content-page">
      <div class="faq-list">
        <details class="faq-item"><summary>Do I need an account to use My Cooking Quest?</summary><p>No. You can browse every recipe, use the cooking guide and save dishes without an account. An account only personalizes the profile panel with your name.</p></details>
        <details class="faq-item"><summary>How do I find a recipe?</summary><p>Use the search bar at the top, or open <b>All Categories</b> for Featured, Popular &amp; Trendy, Holiday Specials and All Recipes. On <b>All Recipes</b> you can also tick filters for main ingredient, cooking style and cuisine.</p></details>
        <details class="faq-item"><summary>What does “Wanna try?” do?</summary><p>It saves the dish to your Favorites page, so you can come back to it later.</p></details>
        <details class="faq-item"><summary>What is My List?</summary><p>My List is a quick shortlist of recipes you plan to cook. Add dishes with the ＋ button on a recipe card or the “Add to list” button on a recipe page, then open your profile panel to see them.</p></details>
        <details class="faq-item"><summary>How does the cooking guide work?</summary><p>Press <b>Start Cooking</b> on any recipe. Each card shows one step with its picture; use Next and Previous, or jump to any step.</p></details>
        <details class="faq-item"><summary>What are DCP and UGCP?</summary><p>When you press <b>Start Cooking</b>, you choose between the <b>Default Cooking Procedure (DCP)</b>, the tested method for the recipe, and <b>User-Generated Cooking Procedures (UGCP)</b>, modified versions shared by other cooks. Everyone, guest or logged in, can read them, share their own and like the ones they enjoyed.</p></details>
        <details class="faq-item"><summary>Can I change a recipe's ingredients, nutrition or instructions?</summary><p>Yes. Use the Edit buttons on the recipe page (or in the cooking guide), then press Save. Your changes are stored on the site for that recipe.</p></details>
        <details class="faq-item"><summary>What does the percentage next to a nutrition value mean?</summary><p>It is the share of the recommended daily value that one serving provides, for example <b>54g (18%)</b>.</p></details>
        <details class="faq-item"><summary>Where is my data stored?</summary><p>Recipe edits are saved in the site's data folder. Your favorites, list and account details are kept in your own browser, so they stay on the computer you used.</p></details>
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
