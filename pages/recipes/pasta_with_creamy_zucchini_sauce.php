<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'pasta-with-creamy-zucchini-sauce',

  // Dish Title & Optional Local Name
  'name'        => 'Pasta with Creamy Zucchini Sauce',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇮🇹',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Italy',

  // Dish Summary
  'description' => 'Long strands of al dente pasta tossed in a silky parmesan-and-cream sauce enriched with sweet grated zucchini, sautéed garlic, onions, and pops of sweet corn.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.6,
  'base_count'  => 88,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/pasta_with_creamy_zucchini_sauce.jpg',
    '../../assets/pasta_with_creamy_zucchini_sauce.jpg',
    '../../assets/pasta_with_creamy_zucchini_sauce.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '50g / 3 tbsp unsalted butter',
    '2 garlic cloves, minced',
    '1/2 onion, finely sliced (brown, white, yellow)',
    '600g / 1.2 lb zucchini (courgette), grated using standard box grater',
    '1/2 tsp EACH salt and pepper',
    '1 cup thickened/heavy cream',
    '3/4 cup chicken or vegetable stock/broth, low sodium',
    '3/4 cup parmesan, finely grated using microplane',
    '1 cup corn (canned, drained, about 2/3 of a can, OR fresh)',
    '300g / 10oz spaghetti, fettuccine or other long strand pasta'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large pasta pot',
    'Large deep skillet',
    'Box grater and microplane',
    'Tongs and colander',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Bring a large pot of water to the boil with 1 tablespoon of salt. Cook pasta per packet directions MINUS 2 minutes so it stays slightly firm in the middle. Scoop out a big mug of pasta cook water, set aside, then drain.',
    'Meanwhile, melt the butter in a large skillet over medium-high heat. Add the onion and garlic and cook for 2 minutes until softened.',
    'Add the grated zucchini, salt, and pepper, and cook for 4 to 5 minutes until softened and most of the moisture evaporates.',
    'Pour in the cream and stock, bring to a simmer, then stir in the corn and parmesan until melted and smooth.',
    'Toss the drained pasta into the sauce for 1 to 2 minutes until coated and glossy, adding splashes of reserved pasta water if needed. Serve immediately.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
