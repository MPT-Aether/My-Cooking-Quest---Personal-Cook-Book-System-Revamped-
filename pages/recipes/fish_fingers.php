<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'fish-fingers',

  // Dish Title & Optional Local Name
  'name'        => 'Fish Fingers',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇬🇧',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'United Kingdom',

  // Dish Summary
  'description' => 'Crispy, golden oven-baked white fish strips coated in toasted parmesan-and-paprika panko breadcrumbs—crunchy on the outside, flaky inside, and ready to dip in tangy tartare sauce.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.7,
  'base_count'  => 108,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/fish_fingers.jpg',
    '../../assets/fish_fingers.jpg',
    '../../assets/fish_fingers.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '600g / 1.2lb white fish fillets',
    'Oil spray',
    'Crumb: 1 1/2 cups (75g) panko breadcrumbs',
    'Crumb: 1/4 cup (25g) parmesan',
    'Crumb: 2 tsp paprika',
    'Batter: 1 egg',
    'Batter: 1 tbsp mayonnaise',
    'Batter: 2 tbsp flour',
    'Batter: 1/4 tsp salt and pepper, each',
    'Serving: Tartare sauce or other seafood dipping sauce',
    'Serving: Lemon wedges',
    'Serving: Finely chopped chives or parsley'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Baking tray',
    '2 medium mixing bowls',
    'Rubber spatula and tongs',
    'Chef knife and cutting board',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat oven to 180°C / 350°F.',
    'Toast breadcrumbs: Spread breadcrumbs on tray. Spray with oil, bake 4 minutes until golden. Transfer toasted breadcrumbs into bowl, add remaining Crumb ingredients and mix.',
    'Increase oven to 220°C / 425°F (fan 200°C). Spray used tray with oil.',
    'Batter: Mix Batter ingredients in a separate bowl.',
    'Cut the fish into strips 1.5 x 11 cm / 3/5 x 4.5" (they shrink 30% in length).',
    'Place fish in Batter, gently mix with rubber spatula to coat. Do not leave sitting around (will become watery), coat immediately.',
    'Breading: Pick up fish with tongs, place in breadcrumbs. Spoon over crumb, use fingers to press to adhere.',
    'Baking: Transfer to baking tray. Spray with oil, bake 13 minutes or until crispy on the outside.',
    'Serve immediately with lemon wedges, Tartare Sauce, and chopped herbs.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
