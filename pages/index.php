<?php
require_once __DIR__ . '/../includes/catalog.php';
require_once __DIR__ . '/../includes/recipe_card.php';

$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

$comments_file = __DIR__ . '/../data/comments.json';
$all_comments  = file_exists($comments_file) ? json_decode(file_get_contents($comments_file), true) : [];

if (!is_array($all_comments)) {
  $all_comments = [];
}

$popular_recipe = $recipes[0];
$popular_avg    = 0;
$popular_count  = 0;
$best_score     = -1;

foreach ($recipes as $r) {
  $reviews   = $all_comments[$r['slug']] ?? [];
  $count     = count($reviews);
  $sum       = 0;
  foreach ($reviews as $rev) {
    $sum += (int) $rev['rating'];
  }
  $exact_avg = $count > 0 ? ($sum / $count) : 0;
  $score     = ($exact_avg * 1000) + $count;

  if ($score > $best_score) {
    $best_score     = $score;
    $popular_recipe = $r;
    $popular_avg    = round($exact_avg, 1);
    $popular_count  = $count;
  }
}

$hero_plates = [];

foreach ($recipes as $r) {
  if (recipe_image_exists($r['image'])) {
    $hero_plates[] = ['image' => $r['image'], 'title' => $r['title']];
  }
  if (count($hero_plates) === 3) break;
}

$plate_fallbacks = ['🍜', '🍝', '🍲'];

while (count($hero_plates) < 3) {
  $hero_plates[] = ['image' => '', 'title' => '', 'emoji' => $plate_fallbacks[count($hero_plates)]];
}

$ranked = $recipes;
usort($ranked, function ($a, $b) {
  [$avg_a, $n_a] = recipe_rating($a['slug']);
  [$avg_b, $n_b] = recipe_rating($b['slug']);
  return [$avg_b, $n_b] <=> [$avg_a, $n_a];
});

$featured = array_slice($ranked, 0, 6);
$site_root = '';
$site_active = 'home';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/index.css?v=<?= (int) @filemtime(__DIR__ . '/../style/index.css') ?>">
</head>

<body>
  <?php include __DIR__ . '/../includes/site_header.php'; ?>

  <main id="main">
    <section class="band" aria-label="Welcome">
      <div class="hero grid-paper">
        <div class="hero__copy">
          <p class="hero__brand">My Cooking Quest</p>
          <p class="hero__script">Unlock Your Inner Chef.</p>
          <a class="hero__cta" href="all_recipes_list.php">Get Started</a>
        </div>

        <div class="hero__plates" aria-hidden="true">
          <?php foreach ($hero_plates as $i => $plate): ?>
            <div class="plate plate--<?= $i + 1 ?>">
              <?php if ($plate['image']): ?>
                <img src="<?= $h($plate['image']) ?>" alt="">
              <?php else: ?>
                <span><?= $h($plate['emoji']) ?></span>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="wrap intro-grid">
      <div class="intro">
        <p class="eyebrow">An interactive website for accessible delicacies</p>
        <h1 class="section-title">Cook something new, one step at a time.</h1>
        <p>
          Welcome to <b>Cooking Quest!</b> This website helps you explore and create delicious recipes that are
          accessible to everyone. Whether you're a beginner or an experienced cook, you'll find clear ingredients,
          nutrition facts and a step-by-step cooking guide for every dish.
        </p>
        <a class="btn btn--outline" href="all_recipes_list.php">Browse all <?= count($recipes) ?> recipes</a>
      </div>

      <article class="spotlight">
        <div class="thumb spotlight__img">
          <span class="thumb__fallback" aria-hidden="true"><?= $h($popular_recipe['flag'] ?: '🍽') ?></span>
          <?php if (recipe_image_exists($popular_recipe['image'])): ?>
            <img src="<?= $h($popular_recipe['image']) ?>" alt="<?= $h($popular_recipe['title']) ?>">
          <?php endif; ?>
          <span class="spotlight__badge">🔥 Popular of all time</span>
        </div>
        <div class="spotlight__info">
          <h2><?= $h($popular_recipe['title']) ?></h2>
          <?php if ($popular_recipe['local_name']): ?>
            <p class="spotlight__local"><?= $h($popular_recipe['local_name']) ?> <?= $h($popular_recipe['flag']) ?></p>
          <?php endif; ?>
          <p class="spotlight__desc"><?= $h($popular_recipe['description']) ?></p>
          <div class="spotlight__foot">
            <a href="<?= $h($popular_recipe['link']) ?>" class="btn btn--red">Start Now</a>
            <span class="rating">
              <strong><?= number_format($popular_avg, 1) ?></strong>
              <span class="stars"><?= str_repeat('★', (int) round($popular_avg)) . str_repeat('☆', 5 - (int) round($popular_avg)) ?></span>
              <span class="count">(<?= $popular_count ?> <?= $popular_count === 1 ? 'review' : 'reviews' ?>)</span>
            </span>
          </div>
        </div>
      </article>
    </section>

    <section class="wrap featured">
      <div class="featured__head">
        <h2 class="section-title">Top List – Our mainstay recipes</h2>
        <a class="btn btn--outline" href="all_recipes_list.php">See all recipes →</a>
      </div>
      <div class="recipe-grid">
        <?php foreach ($featured as $recipe) render_recipe_card($recipe); ?>
      </div>

      <div class="feature-strip" aria-label="What you can do here">
        <div class="feature"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h4"/></svg>Step-by-step cooking guide</div>
        <div class="feature"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s-7-4.5-7-10a4 4 0 0 1 7-2.6A4 4 0 0 1 19 11c0 5.5-7 10-7 10z"/></svg>Nutrition facts per serving</div>
        <div class="feature"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h12v18l-6-4-6 4z"/></svg>Save recipes to My List</div>
        <div class="feature"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20h4L19 9l-4-4L4 16z"/><path d="M13.5 6.5l4 4"/></svg>Edit ingredients &amp; instructions</div>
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
