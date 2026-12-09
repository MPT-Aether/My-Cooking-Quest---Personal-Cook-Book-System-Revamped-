<?php
require_once __DIR__ . '/../includes/catalog.php';
require_once __DIR__ . '/../includes/recipe_card.php';

$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$site_root = '';
$site_active = '';

$view = $_GET['view'] ?? '';
if (!isset($collections[$view])) {
  $view = '';
}

$list = $recipes;

if ($view === 'popular') {
  // best average rating first, then most reviews; unrated recipes keep the catalog order
  usort($list, function ($a, $b) {
    [$avg_a, $n_a] = recipe_rating($a['slug']);
    [$avg_b, $n_b] = recipe_rating($b['slug']);
    return [$avg_b, $n_b] <=> [$avg_a, $n_a];
  });
  $list = array_slice($list, 0, 8);
}
elseif ($view !== '') {
  $wanted = $collections[$view]['slugs'];
  $list = array_values(array_filter($recipes, fn($r) => in_array($r['slug'], $wanted, true)));
}

$page_title = $view !== '' ? $collections[$view]['title'] : 'All Recipes';
$page_intro = $view !== '' ? $collections[$view]['intro'] : 'Find your next favorite dish.';

$render_filter_group = function (string $title, array $tags, bool $open) use ($h) {
  echo '<details class="filter-group"' . ($open ? ' open' : '') . '>';
  echo '<summary>' . $h($title) . '</summary><div class="filter-group__items">';
  foreach ($tags as $value => $label) {
    echo '<label class="tag-option"><input type="checkbox" class="tag-checkbox" value="' . $h($value) . '">';
    echo '<span>' . $h($label) . '</span></label>';
  }
  echo '</div></details>';
};
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title><?= $h($page_title) ?> - My Cooking Quest</title>
  <?php include __DIR__ . '/../includes/site_head.php'; ?>
  <link rel="stylesheet" href="../style/index.css?v=<?= (int) @filemtime(__DIR__ . '/../style/index.css') ?>">
</head>

<body>
  <?php include __DIR__ . '/../includes/site_header.php'; ?>

  <main id="main">
    <section class="band" aria-label="<?= $h($page_title) ?>">
      <div class="page-banner grid-paper">
        <h1><?= $h($page_title) ?></h1>
        <p class="page-banner__script"><?= $h($page_intro) ?></p>
      </div>
    </section>

    <div class="wrap content-layout">
      <aside class="filter" id="filterPanel" aria-label="Filter recipes">
        <h2 class="filter-title">Filter Recipes</h2>

        <div class="filter-search-box">
          <label for="recipeSearch" class="sr-only">Search recipes</label>
          <input type="search" id="recipeSearch" class="filter-search" placeholder="Search recipes..." autocomplete="off">
        </div>

        <?php $render_filter_group('Main', $filter_sections['Main'], true); ?>
        <?php $render_filter_group('Cooking Style & Dietary', $filter_sections['Cooking Style & Dietary'], true); ?>

        <p class="filter-heading">Cuisines</p>
        
        <?php foreach ($filter_sections['Cuisines'] as $group_title => $tags): ?>
          <?php $render_filter_group($group_title, $tags, false); ?>
        <?php endforeach; ?>

        <button type="button" id="clearFilters" class="btn btn--outline clear-btn">Clear Filters</button>
      </aside>

      <section class="results" aria-live="polite">
        <p class="result-count"><span id="resultCount"><?= count($list) ?></span> of <?= count($list) ?> recipes</p>
        <div class="recipe-grid" id="recipeGrid">
          <?php foreach ($list as $recipe) render_recipe_card($recipe); ?>
        </div>
        <p id="noResultsMessage" class="no-results" hidden>No recipes match your search or selected filters.</p>
      </section>
    </div>
  </main>

  <?php include __DIR__ . '/../includes/site_footer.php'; ?>

  <script src="../js/accounts.js"></script>
  <script src="../js/auth.js"></script>
  <script src="../js/site_nav.js"></script>
  <script src="../js/recipe_filter.js"></script>
  <script src="../js/saved_list.js"></script>
</body>
</html>