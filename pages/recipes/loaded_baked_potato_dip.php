<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'loaded-baked-potato-dip',

  // Dish Title & Optional Local Name
  'name'        => 'Loaded Baked Potato Dip',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇺🇸',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'USA',

  // Dish Summary
  'description' => 'All the indulgent flavors of a loaded baked potato—tangy sour cream, cream cheese, sharp cheddar, crispy smoky bacon, fresh chives, ranch seasoning, and a hint of jalapeño—whipped into a crowd-pleasing party dip.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 115,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/loaded_baked_potato_dip.jpg',
    '../../assets/loaded_baked_potato_dip.jpg',
    '../../assets/loaded_baked_potato_dip.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1/2 cup cream cheese (softened)',
    '1 cup sour cream',
    '1 cup sharp cheddar (grated and packed)',
    '1/4 cup chives (finely chopped)',
    '1/4 cup cooked crispy bacon (finely chopped, about 4 slices)',
    'Black pepper (a pinch, or to taste)',
    '3 tablespoons ranch seasoning',
    '1/2 teaspoon pickled jalapeños (finely chopped, to taste)'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Medium mixing bowl',
    'Box grater',
    'Fork, spoon, or rubber spatula',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Add softened 1/2 cup cream cheese, 1 cup sour cream, grated 1 cup sharp cheddar, 1/4 cup chives, 1/4 cup cooked crispy bacon, black pepper, 3 tablespoons ranch seasoning and 1/2 teaspoon pickled jalapeños (if using) to a medium mixing bowl.',
    'Use a fork, spoon or spatula to mix everything until the dip is creamy and well combined.',
    'Cover and refrigerate until ready to serve.',
    'If the dip feels too thick, stir it well first or mix in a little more sour cream.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
