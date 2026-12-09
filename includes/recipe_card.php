<?php
/*
 * Shared recipe card (home page + Recipe List page).
 * A picture is only used if the image file really exists in /assets; otherwise the
 * card shows the dish's flag on a soft background, so nothing looks broken.
 */
if (!function_exists('render_recipe_card')) {

    function recipe_image_exists(string $path): bool
    {
        // $path looks like ../assets/dukkah.jpg (relative to /pages)
        return is_file(__DIR__ . '/../pages/' . $path);
    }

    /* Average rating and review count for a recipe slug, from data/comments.json. */
    function recipe_rating(string $slug): array
    {
        static $all = null;
        if ($all === null) {
            $file = __DIR__ . '/../data/comments.json';
            $decoded = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
            $all = is_array($decoded) ? $decoded : [];
        }
        $reviews = $all[$slug] ?? [];
        $count = is_array($reviews) ? count($reviews) : 0;
        if ($count === 0) return [0.0, 0];
        $sum = 0;
        foreach ($reviews as $review) $sum += (int) ($review['rating'] ?? 0);
        return [round($sum / $count, 1), $count];
    }

    function render_recipe_card(array $recipe): void
    {
        $h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
        [$avg, $reviews] = recipe_rating($recipe['slug']);
        $tags = $recipe['tags'];
        $visible = array_slice($tags, 0, 4);
        $link = $recipe['link'] ?? '#';
        ?>
        <a href="<?= $h($link) ?>" class="recipe-card recipe" data-tags="<?= $h(implode(' ', $tags)) ?>">
          <div class="thumb">
            <span class="thumb__fallback" aria-hidden="true"><?= $h($recipe['flag'] ?: '🍽') ?></span>
            <?php if (recipe_image_exists($recipe['image'])): ?>
              <img src="<?= $h($recipe['image']) ?>" alt="<?= $h($recipe['title']) ?>" loading="lazy">
            <?php endif; ?>
          </div>
          <div class="recipe-card__body">
            <div class="recipe-card__head">
              <h3 class="recipe-card__title"><?= $h($recipe['title']) ?></h3>
              <?php if ($reviews > 0): ?><span class="recipe-card__score"><?= $h(number_format($avg, 1)) ?></span><?php endif; ?>
              <button type="button" class="card-save-btn"
                      data-slug="<?= $h($recipe['slug']) ?>" data-title="<?= $h($recipe['title']) ?>"
                      data-link="<?= $h($link) ?>" title="Add to my list" aria-label="Add to my list">＋</button>
            </div>
            <div class="recipe-card__meta">
              <?php if ($reviews > 0): ?>
                <span class="recipe-card__stars" title="<?= $h(number_format($avg, 1)) ?> out of 5"><?= str_repeat('★', (int) round($avg)) . str_repeat('☆', 5 - (int) round($avg)) ?></span>
                <span><?= $h(number_format($avg, 1)) ?> · <?= $reviews ?> <?= $reviews === 1 ? 'review' : 'reviews' ?></span>
              <?php else: ?>
                <span>No ratings yet</span>
              <?php endif; ?>
              <span class="recipe-card__cta">View →</span>
            </div>
            <div class="tag-row">
              <?php foreach ($visible as $tag): ?>
                <span class="tag-chip"><?= $h(ucwords(str_replace('-', ' ', $tag))) ?></span>
              <?php endforeach; ?>
              <?php if (count($tags) > count($visible)): ?>
                <span class="tag-chip tag-chip--more" title="More tags">…</span>
              <?php endif; ?>
            </div>
          </div>
        </a>
        <?php
    }
}
