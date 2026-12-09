<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'mushroom-risotto',

  // Dish Title & Optional Local Name
  'name'        => 'Mushroom Risotto',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇮🇹',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Italy',

  // Dish Summary
  'description' => 'Velvety, comforting Italian risotto loaded with golden garlic-butter mushrooms and slowly simmered in white wine and savory stock until creamy, rich, and tender.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 134,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/mushroom_risotto.jpg',
    '../../assets/mushroom_risotto.jpg',
    '../../assets/mushroom_risotto.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1 tbsp olive oil',
    'Butter (divided for mushrooms and risotto)',
    'Mushrooms, sliced',
    'Garlic cloves, minced (divided)',
    'Salt and black pepper',
    '1 onion, finely chopped',
    'Dry white wine',
    'Arborio or risotto rice',
    '6 cups chicken or vegetable stock'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large heavy-based pot',
    'Wooden spoon or spatula',
    'Ladle',
    'Mixing bowl',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Garlic Butter Mushrooms – Add 1 tbsp oil and half the butter in a large heavy based pot over high heat. Once melted, add half the mushrooms and cook until pretty golden brown.',
    'Add 1/2 the garlic, 1/4 tsp each salt and pepper, then continue to cook until golden brown. Then remove into bowl. Repeat with remaining mushrooms, then remove.',
    'Risotto – Turn heat down to medium. In the same pot, melt butter then add garlic and onion. Cook 2 minutes until onion is translucent but not golden.',
    'Add wine and allow to simmer rapidly for 2 minutes, scraping the base of the pot, until mostly evaporated.',
    'Add rice and stir for 1 minute until semi translucent.',
    'Add about 1.5 cups of stock. Stir, then leave for 3 minutes, stirring just a few times, until mostly absorbed.',
    'Add about 1.5 cups stock, stir every now and then until mostly absorbed (~3 min) - no need to stir constantly. Repeat twice more until all stock used up, rice is just cooked but risotto still creamy and sloppy. Fold the mushrooms back in and serve.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
