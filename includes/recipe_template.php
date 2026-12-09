<?php
$defaultIngredients = $recipe_data['ingredients'] ?? [];
// =========================================================================
// 1. SAFETY FALLBACK (Prevents VS Code warnings & protects direct access)
// =========================================================================
if (!isset($recipe_data) || !is_array($recipe_data)) {
  $recipe_data = [
    'slug'        => 'unknown',
    'name'        => 'Recipe Not Found',
    'description' => '',
    'images'      => ['../../assets/sample_dish.jpg'],
    'ingredients' => [],
    'equipment'   => [],
    'steps'       => [],
  ];
}

// =========================================================================
// 2. COMMENTS STORAGE SETUP (Creates /data/comments.json automatically)
// =========================================================================
$data_dir = __DIR__ . '/../data';
if (!is_dir($data_dir)) {
  mkdir($data_dir, 0755, true);
}

$comments_file = $data_dir . '/comments.json';
$all_comments  = file_exists($comments_file)
  ? json_decode(file_get_contents($comments_file), true)
  : [];

if (!is_array($all_comments)) {
  $all_comments = [];
}

$slug = $recipe_data['slug'];
if (!isset($all_comments[$slug])) {
  $all_comments[$slug] = [];
}

// =========================================================================
// 3. HANDLE NEW COMMENT SUBMISSION (Post-Redirect-Get prevents duplicates)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
  $author = trim($_POST['author'] ?? 'Guest Cook');
  $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
  $text   = trim($_POST['comment_text'] ?? '');

  if ($text !== '') {
    array_unshift($all_comments[$slug], [
      'author' => $author !== '' ? $author : 'Guest Cook',
      'rating' => $rating,
      'text'   => $text,
      'date'   => date('M j, Y'),
    ]);
    file_put_contents($comments_file, json_encode($all_comments, JSON_PRETTY_PRINT));
  }

  header('Location: ' . $_SERVER['REQUEST_URI']);
  exit;
}

// =========================================================================
// 4. CALCULATE RATING STRICTLY FROM USER COMMENTS
// =========================================================================
$user_reviews = $all_comments[$slug];
$total_count  = count($user_reviews);

$sum = 0;
foreach ($user_reviews as $rev) {
  $sum += (int)$rev['rating'];
}

$avg_rating = $total_count > 0 ? round($sum / $total_count, 1) : 0;
$images     = $recipe_data['images'] ?? ['../../assets/sample_dish.jpg'];

// Stable recipe key based on the PHP filename (avoids spaces or punctuation in display slugs).
$recipe_key = pathinfo($_SERVER['SCRIPT_FILENAME'], PATHINFO_FILENAME);
require_once __DIR__ . '/recipe_store.php';
require_once __DIR__ . '/nutrition_schema.php';
$stored_nutrition   = recipe_store_read('nutrition', $recipe_key);     // data/nutrition.json
$stored_ingredients = recipe_store_read('ingredients', $recipe_key);   // data/ingredients.json
$nutrition_schema = nutrition_schema();
[$nutrition, $custom_nutrition] = nutrition_migrate(
  $stored_nutrition['nutrition'] ?? [],
  $stored_nutrition['custom_nutrition'] ?? []
);
$display_ingredients = isset($stored_ingredients['ingredients']) && is_array($stored_ingredients['ingredients'])
  ? $stored_ingredients['ingredients']
  : ($recipe_data['ingredients'] ?? []);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($recipe_data['name']) ?> - My Cooking Quest</title>
  <?php $site_root = '../'; $site_active = ''; include __DIR__ . '/site_head.php'; ?>
  <link rel="stylesheet" href="../../style/general_recipes.css?v=<?= (int) @filemtime(__DIR__ . '/../style/general_recipes.css') ?>">
  <link rel="stylesheet" href="../../style/cooking_guide.css?v=<?= (int) @filemtime(__DIR__ . '/../style/cooking_guide.css') ?>">
</head>

<body>
  <?php include __DIR__ . '/site_header.php'; ?>

  <!-- ===================================================================== -->
  <!-- MAIN RECIPE CONTENT                                                   -->
  <!-- ===================================================================== -->
  <main class="recipe-detail-container" id="main">

    <!-- TOP ROW: Image Gallery (Left) + Dish Info & Rating (Right) -->
    <div class="band">
    <section class="recipe-top-grid grid-paper">

      <!-- Left: Vertical Thumbnails + Main Selected Image -->
      <div class="gallery-wrapper">
        <div class="thumb-strip" id="thumbStrip">
          <?php foreach ($images as $index => $img_path): ?>
            <button
              type="button"
              class="thumb-btn <?= $index === 0 ? 'active' : '' ?>"
              data-full="<?= htmlspecialchars($img_path) ?>"
            >
              <img src="<?= htmlspecialchars($img_path) ?>" alt="Thumbnail <?= $index + 1 ?>" onerror="this.closest('.thumb-btn').remove()">
            </button>
          <?php endforeach; ?>
        </div>

        <div class="main-image-box">
          <span class="image-fallback" aria-hidden="true"><?= htmlspecialchars($recipe_data['flag'] ?? '🍽') ?></span>
          <img id="mainRecipeImage" src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($recipe_data['name']) ?>" onerror="this.remove()">
        </div>
      </div>

      <!-- Right: Dish Name, Origin Flag, Description, Action Buttons & Live Rating -->
      <div class="info-column">
        <div class="info-card">
          <div class="info-header">
            <div>
              <h1 class="dish-name"><?= htmlspecialchars($recipe_data['name']) ?></h1>
              <?php if (!empty($recipe_data['local_name'])): ?>
                <p class="dish-local-name"><?= htmlspecialchars($recipe_data['local_name']) ?></p>
              <?php endif; ?>
            </div>

            <?php if (!empty($recipe_data['flag'])): ?>
              <div class="origin-badge" title="<?= htmlspecialchars($recipe_data['origin'] ?? '') ?>">
                <span class="flag-icon"><?= htmlspecialchars($recipe_data['flag']) ?></span>
                <span class="origin-text"><?= htmlspecialchars($recipe_data['origin'] ?? '') ?></span>
              </div>
            <?php endif; ?>
          </div>

          <p class="dish-description"><?= htmlspecialchars($recipe_data['description']) ?></p>

          <!-- User Action Toggles -->
            <div class="action-buttons">
              <button
                type="button"
                class="action-btn"
                id="wannaTryBtn"
                 data-slug="<?= htmlspecialchars($recipe_data['slug']) ?>"
                 data-title="<?= htmlspecialchars($recipe_data['name']) ?>"
                 data-local="<?= htmlspecialchars($recipe_data['local_name'] ?? '') ?>"
                 data-flag="<?= htmlspecialchars($recipe_data['flag'] ?? '') ?>"
                 data-image="<?= htmlspecialchars($images[0]) ?>"
                 data-link="recipes/<?= basename($_SERVER['PHP_SELF']) ?>"
               >❤︎ Wanna try?</button>
    <button
      type="button"
      class="action-btn"
      id="detailAddToListBtn"
      data-slug="<?= htmlspecialchars($recipe_data['slug']) ?>"
      data-title="<?= htmlspecialchars($recipe_data['name']) ?>"
      data-link="recipes/<?= basename($_SERVER['PHP_SELF']) ?>"
    >＋ Add to list</button>
    <a
      class="action-btn cooking-guide-btn"
      href="../cooking_guide.php?recipe=<?= rawurlencode($recipe_key) ?>"
    >▶ Start Cooking</a>
  </div>
        <!-- Live Rating Bar (Updates automatically from user comments) -->
        <div class="rating-summary-bar">
          <span class="rating-number"><?= number_format($avg_rating, 1) ?></span>
          <span class="rating-stars"><?= str_repeat('★', (int)round($avg_rating)) . str_repeat('☆', 5 - (int)round($avg_rating)) ?></span>
          <span class="rating-count">
            <?php if ($total_count === 0): ?>
              (No ratings yet)
            <?php elseif ($total_count === 1): ?>
              (1 rating)
            <?php else: ?>
              (<?= number_format($total_count) ?> ratings)
            <?php endif; ?>
          </span>
        </div>
      </div>

    </section>
    </div>

    <!-- RECIPE INFORMATION: Three independent panels for Nutrition, Ingredients, and Equipments -->
    <div class="recipe-sections wrap">
        <section class="prep-section nutrition-section">
          <div class="prep-section-heading-row">
            <h2 class="prep-heading">Nutrition</h2>
            <button type="button"
                    class="prep-edit-link"
                    data-open-recipe-editor="nutrition">
                Edit Nutrition
            </button>
          </div>
          <p class="nutrition-serving">Per serving</p>
          <div id="nutritionDisplay">
            <?php foreach ($nutrition_schema as $group): ?>
              <h3 class="nutrition-group-title"><?= htmlspecialchars($group['title']) ?></h3>
              <dl class="nutrition-list">
                <?php foreach ($group['items'] as $item): ?>
                  <div class="nutrition-row<?= !empty($item['child']) ? ' is-child' : '' ?>">
                    <dt><?= htmlspecialchars($item['label']) ?></dt>
                    <dd><?= htmlspecialchars(format_nutrient($nutrition[$item['key']] ?? null, $item['unit'])) ?></dd>
                  </div>
                <?php endforeach; ?>
              </dl>
            <?php endforeach; ?>

            <?php
              $shown_custom = array_filter($custom_nutrition, fn($i) => is_array($i) && trim((string)($i['name'] ?? '')) !== '');
              if ($shown_custom):
            ?>
              <h3 class="nutrition-group-title">Additional Nutrients</h3>
              <dl class="nutrition-list">
                <?php foreach ($shown_custom as $item): ?>
                  <div class="nutrition-row">
                    <dt><?= htmlspecialchars((string)$item['name']) ?></dt>
                    <dd><?= htmlspecialchars(format_nutrient($item['value'] ?? null, trim((string)($item['unit'] ?? '')))) ?></dd>
                  </div>
                <?php endforeach; ?>
              </dl>
            <?php endif; ?>
          </div>
        </section>

        <section class="prep-section ingredients-section">
          <div class="prep-section-heading-row ingredients-heading-row">
            <button type="button" class="prep-toggle" aria-expanded="true" data-target="ingredientsList">
              <span>Ingredients</span><span class="prep-chevron">▾</span>
            </button>
            <button type="button"
                    class="prep-edit-link"
                    data-open-recipe-editor="ingredients">
                Edit Ingredients
            </button>
          </div>

          <ul id="ingredientsList" class="prep-list open">
            <?php foreach ($display_ingredients as $item): ?>
              <li><label class="prep-check-item"><input type="checkbox"><span><?= htmlspecialchars($item) ?></span></label></li>
            <?php endforeach; ?>
          </ul>
        </section>

        <section class="prep-section equipment-section">
          <button type="button" class="prep-toggle" aria-expanded="true" data-target="equipmentList">
            <span>Equipments</span><span class="prep-chevron">▾</span>
          </button>
          <ul id="equipmentList" class="prep-list open">
            <?php foreach ($recipe_data['equipment'] as $tool): ?>
              <li><label class="prep-check-item"><input type="checkbox"><span><?= htmlspecialchars($tool) ?></span></label></li>
            <?php endforeach; ?>
          </ul>
        </section>

      <div class="comments-panel">
        <div class="comments-header"><h2>Reviews &amp; Comments</h2></div>
        <form method="POST" class="comment-form">
          <div class="comment-form-row">
            <input type="text" name="author" placeholder="Your name (optional)" class="comment-input">
            <select name="rating" class="comment-select" aria-label="Star Rating">
              <option value="5">★★★★★ (5)</option><option value="4">★★★★☆ (4)</option>
              <option value="3">★★★☆☆ (3)</option><option value="2">★★☆☆☆ (2)</option><option value="1">★☆☆☆☆ (1)</option>
            </select>
          </div>
          <textarea name="comment_text" rows="2" placeholder="Share how your dish turned out..." required class="comment-textarea"></textarea>
          <button type="submit" name="submit_comment" class="comment-submit-btn">Post Comment</button>
        </form>
        <div class="comment-cards-grid">
          <?php if (empty($user_reviews)): ?>
            <p class="empty-comments">No comments yet. Be the first to rate and review this dish!</p>
          <?php else: foreach ($user_reviews as $review): ?>
            <article class="comment-card">
              <div class="comment-card-top">
                <div class="comment-avatar"><?= htmlspecialchars(strtoupper(substr($review['author'], 0, 1))) ?></div>
                <div class="comment-meta">
                  <span class="comment-author"><?= htmlspecialchars($review['author']) ?></span>
                  <span class="comment-stars"><?= str_repeat('★', (int)$review['rating']) . str_repeat('☆', 5 - (int)$review['rating']) ?></span>
                </div>
              </div>
              <p class="comment-body"><?= nl2br(htmlspecialchars($review['text'])) ?></p>
              <span class="comment-date"><?= htmlspecialchars($review['date']) ?></span>
            </article>
          <?php endforeach; endif; ?>
        </div>
      </div>
    </div>
    
    <section class="guide-editor" id="nutritionEditor" hidden aria-hidden="true">
      <div class="guide-editor-dialog" role="dialog" aria-modal="true" aria-labelledby="nutritionEditorTitle">
        <div class="editor-heading">
          <div>
            <h2 id="nutritionEditorTitle">Nutrition Facts Editor</h2>
            <p>Enter values per serving, e.g. <strong>79</strong> or <strong>79 (10%)</strong> to include a daily-value percentage. Leave unknown values blank.</p>
          </div>
          <button type="button" class="guide-secondary-btn" data-close-editor="nutritionEditor">Close</button>
        </div>
        <div id="nutritionDefaultList" class="nutrition-default-list"></div>

        <div class="custom-nutrition-heading">
          <h3>Additional Nutrients</h3>
        </div>
        <p class="editor-hint">Use <strong>＋ Add Nutrient</strong> for anything not listed above. Drag the <strong>⋮⋮</strong> handle to change the order.</p>
        <div id="customNutritionList" class="custom-nutrition-list"></div>
        <div class="editor-footer">
          <div style="display:flex; align-items:center; gap:12px;">
            <button type="button" id="saveNutrition" class="guide-primary-btn">Save Nutrition</button>
            <span id="nutritionSaveStatus" role="status" aria-live="polite"></span>
          </div>
          <button type="button" id="addCustomNutrient" class="guide-secondary-btn">＋ Add Nutrient</button>
        </div>
      </div>
    </section>

    <section class="guide-editor" id="ingredientsEditor" hidden aria-hidden="true">
      <div class="guide-editor-dialog" role="dialog" aria-modal="true" aria-labelledby="ingredientsEditorTitle">
        <div class="editor-heading">
          <div>
            <h2 id="ingredientsEditorTitle">Ingredients Editor</h2>
            <p>Add, rename, reorder, or remove ingredients for this recipe.</p>
          </div>
          <div class="editor-header-actions">
            <button type="button" class="guide-secondary-btn" data-close-editor="ingredientsEditor">Close</button>
            <button type="button" id="addIngredient" class="guide-primary-btn">＋ Add Ingredient</button>
          </div>
        </div>
        <div id="ingredientEditorList" class="ingredient-editor-list"></div>
        <div class="editor-footer">
          <button type="button" id="saveIngredients" class="guide-primary-btn">Save Ingredients</button>
          <span id="ingredientSaveStatus" role="status" aria-live="polite"></span>
        </div>
      </div>
    </section>
  </main>

  <?php include __DIR__ . '/site_footer.php'; ?>

  <!-- SCRIPTS                                                               -->
      <script src="../../js/accounts.js"></script>
      <script src="../../js/auth.js"></script>
      <script src="../../js/site_nav.js"></script>
      <script src="../../js/recipe_detail.js"></script>
      <script src="../../js/saved_list.js"></script>
      <script src="../../js/favorites.js"></script>
      <script src="../../js/recipe_editor.js?v=<?= (int) @filemtime(__DIR__ . '/../js/recipe_editor.js') ?>"></script>
      <script>
          window.RECIPE_KEY = <?= json_encode($recipe_key) ?>;
          window.RECIPE_SAVE_URL = '../../api/save_recipe_content.php';

          window.COOKING_GUIDE_INITIAL_INGREDIENTS = <?= json_encode(
              array_values($display_ingredients),
              JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
          ) ?: '[]' ?>;

          window.RECIPE_INITIAL_NUTRITION = <?= json_encode(
              $nutrition,
              JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
          ) ?: '{}' ?>;

          window.RECIPE_NUTRITION_SCHEMA = <?= json_encode(
              $nutrition_schema,
              JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
          ) ?: '[]' ?>;

          window.RECIPE_INITIAL_CUSTOM_NUTRITION = <?= json_encode(
              $custom_nutrition,
              JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
          ) ?: '[]' ?>;
      </script>
</body>
</html>
