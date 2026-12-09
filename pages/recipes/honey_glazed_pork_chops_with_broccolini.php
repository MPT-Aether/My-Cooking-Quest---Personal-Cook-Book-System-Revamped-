<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'honey-glazed-pork-chops-with-broccolini',

  // Dish Title & Optional Local Name
  'name'        => 'Honey-Glazed Pork Chops With Broccolini',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇺🇸',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'USA',

  // Dish Summary
  'description' => 'Juicy bone-in pork rib chops seared in butter and olive oil, then roasted alongside crisp-tender broccolini in a sweet and savory honey, soy, and ginger glaze with a subtle kick of cayenne and toasted sliced almonds.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.7,
  'base_count'  => 98,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/honey_glazed_pork_chops_with_broccolini.jpg',
    '../../assets/honey_glazed_pork_chops_with_broccolini.jpg',
    '../../assets/honey_glazed_pork_chops_with_broccolini.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1/2 teaspoon ground ginger',
    '1/4 teaspoon salt',
    '1/8 teaspoon cayenne pepper',
    '2 bone-in pork rib chops, 1-inch thick',
    '1/4 cup honey',
    '2 tablespoons less-sodium soy sauce',
    '2 tablespoons water',
    '1 tablespoon butter',
    '1 tablespoon olive oil',
    '6 ounces broccolini, trimmed',
    '2 tablespoons sliced almonds, toasted, for garnish'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large oven-safe skillet',
    'Small bowl and whisk',
    'Tongs',
    'Instant-read meat thermometer',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat the oven to 400 degrees F (200 degrees C). Stir together ginger, salt, and cayenne in a small bowl. Sprinkle chops with half of the seasoning mixture. Whisk honey, soy sauce, and 2 tablespoons water with the remaining seasoning mixture in a bowl.',
    'Heat butter and oil in a very large oven-safe skillet over medium heat until butter melts. Add chops to skillet; cook, turning halfway through, until browned, 4 to 6 minutes. Remove skillet from heat.',
    'Arrange broccolini around chops. Drizzle chops and broccolini with honey mixture.',
    'Transfer skillet to oven and roast 10 to 15 minutes or until broccolini is crisp-tender and an instant-read thermometer inserted into thickest parts of chops registers 145 degrees F (62 degrees C).',
    'To serve, spoon honey mixture from the bottom of the skillet over chops and broccolini. Garnish with almonds.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
