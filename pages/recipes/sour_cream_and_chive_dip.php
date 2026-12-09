<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'sour-cream-and-chive-dip',

  // Dish Title & Optional Local Name
  'name'        => 'Sour Cream and Chive Dip',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇺🇸',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'USA',

  // Dish Summary
  'description' => 'Cool, creamy, and punchy with fresh garden chives, pressed garlic, and cracked black pepper—an effortless 5-minute party dip made for kettle chips, crisp veggies, and baked potatoes.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.6,
  'base_count'  => 74,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/sour_cream_and_chive_dip.jpg',
    '../../assets/sour_cream_and_chive_dip.jpg',
    '../../assets/sour_cream_and_chive_dip.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1/2 cup sour cream',
    '1/2 cup mayonnaise',
    'Black pepper (a pinch)',
    '1 clove garlic (pressed)',
    '1/4 cup fresh chives (finely chopped)'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Small mixing bowl',
    'Garlic press',
    'Chef knife and cutting board',
    'Spoon or spatula',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'In a bowl, mix all the ingredients until well combined.',
    'Serve with chips, crackers, or fresh vegetables.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
