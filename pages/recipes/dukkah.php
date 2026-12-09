<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'dukkah',

  // Dish Title & Optional Local Name
  'name'        => 'Dukkah',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇪🇬',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Egypt',

  // Dish Summary
  'description' => 'An aromatic Egyptian blend of oven-roasted hazelnuts, almonds, pistachios, sesame, and fennel seeds coarsely ground with warm cumin, coriander, and cayenne—perfect for dipping crusty bread in olive oil or sprinkling over roasted veggies and eggs.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.7,
  'base_count'  => 76,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/dukkah.jpg',
    '../../assets/dukkah.jpg',
    '../../assets/dukkah.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1/4 cup skinless hazelnuts',
    '1 1/2 tbsp blanched almonds',
    '2 tbsp pistachios kernels',
    '2 tbsp white sesame seeds',
    '1 1/2 tsp fennel seeds',
    '1/2 tsp cumin powder',
    '1/2 tsp coriander powder',
    '1/4 tsp cayenne pepper',
    '1/4 heaped teaspoon cooking salt / kosher salt'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Baking tray',
    'Mini food processor (or mortar and pestle)',
    'Measuring spoons',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat oven to 180°C/350°F (160°C fan-forced).',
    'Roast nuts – Spread the hazelnuts, almonds and pistachios on a tray. Bake for 5 minutes.',
    'Roast seeds – Add sesame seeds and fennel seeds to the tray. Shake the tray to spread evenly. Bake for 3 minutes.',
    'Coarsely blitz – Cool on the tray for 15 minutes. Pour everything into a mini food processor. Add the Spices. Blitz until coarsely ground - don\'t let it become a powder. (Or do this in a mortar and pestle, or in a ziplock bag and bash using a rolling pin or meat mallet).',
    'Use as a bread dipper with olive oil or sprinkling over everything! Use generously, not a sparse sprinkle.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
