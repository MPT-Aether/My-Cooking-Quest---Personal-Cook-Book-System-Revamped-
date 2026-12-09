<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'japanese-gyoza-dumplings',

  // Dish Title & Optional Local Name
  'name'        => 'Japanese GYOZA (Dumplings)',
  'local_name'  => 'Gyoza',

  // Country Flag & Origin Label
  'flag'        => '🇯🇵',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Japan',

  // Dish Summary
  'description' => 'Crispy-bottomed, juicy Japanese pan-fried dumplings packed with seasoned ground pork, finely chopped cabbage, garlic chives, ginger, and sesame oil, steamed to tender perfection in a single skillet.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.9,
  'base_count'  => 183,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/japanese_gyoza.jpg',
    '../../assets/japanese_gyoza.jpg',
    '../../assets/japanese_gyoza.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Filling: 1 1/2 cups green cabbage, very finely chopped',
    'Filling: 1 tsp salt, separated',
    'Filling: 1 lb / 500g ground pork (mince) (fattier the better)',
    'Filling: 1 cup garlic chives, finely chopped',
    'Filling: 1 garlic clove, crushed',
    'Filling: 1 tsp ginger, grated',
    'Filling: 1 tsp sesame oil',
    'Filling: 1 tbsp cornstarch / corn flour',
    'Filling: 2 tsp soy sauce',
    'Gyoza: 1 tsp cornflour (cornstarch) - for tray',
    'Gyoza: 40-45 round wonton (gyoza) wrappers (Gow Gee wrappers) 1 1/2 packets',
    'Gyoza: 3 tbsp vegetable oil (or other cooking oil)'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large skillet with a tight-fitting lid',
    'Large mixing bowl and small bowl',
    'Baking tray',
    'Spatula or egg flip',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Combine cabbage and 1/2 tsp salt in a small bowl, then set aside for 20 minutes to allow the cabbage to wilt slightly. Place remaining Filling ingredients (including remaining 1/2 tsp salt) in a large bowl. Squeeze out any excess water from the cabbage and add to the bowl. Use your hands to mix the Filling.',
    'Sprinkle a baking tray with 1 tsp of cornstarch / cornflour.',
    'Place 1 gyoza wrapper on your palm (left hand for right-handed people). Dip your finger in water and run it around the edge of half the gyoza wrapper (to seal).',
    'Place 1 slightly heaped tbsp of Filling on the wrapper. Fold wrapper over and use your right hand assisted by your left hand thumb to create 4 pleats. Press to seal and place on the tray. Repeat with remaining wrappers.',
    'To Cook – Heat 1 tbsp oil in a large skillet (that has a lid) over medium high heat. Place about 12 gyoza in rows, slightly overlapping each other. Cook until the underside is light golden, then pour 1/3 cup of water around the gyoza and place the lid on.',
    'Cook until the water has completely evaporated (so the golden underside is not wet and soggy) and the wrapper is slightly translucent on top - about 3 to 4 minutes.',
    'Use an egg flip to transfer onto a plate upside down i.e. golden side up. Serve with Dipping Sauce.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
