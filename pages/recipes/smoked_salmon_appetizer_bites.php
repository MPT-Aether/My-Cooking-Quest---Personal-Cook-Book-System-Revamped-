<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'smoked-salmon-appetizer-bites',

  // Dish Title & Optional Local Name
  'name'        => 'Smoked Salmon Appetizer Bites',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇸🇪',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Sweden',

  // Dish Summary
  'description' => 'Elegant, bite-sized layered tortilla pinwheel squares filled with silky smoked salmon and a zesty lemon-dill cream cheese spread—an effortless make-ahead party appetizer.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 92,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/smoked_salmon_appetizer_bites.jpg',
    '../../assets/smoked_salmon_appetizer_bites.jpg',
    '../../assets/smoked_salmon_appetizer_bites.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Spread: 250g / 8 oz cream cheese, softened',
    'Spread: 1/2 cup sour cream',
    'Spread: 1/2 tsp garlic powder',
    'Spread: Zest of 1 lemon',
    'Spread: 1/2 tsp salt',
    'Spread: 1/4 cup dill, chopped',
    'Assembly: 3 soft large wraps / tortillas (approx 23 cm / 9" diameter)',
    'Assembly: 350-480 g / 12-16 oz smoked salmon slices',
    'Assembly: Table butter',
    'Garnish: Toothpicks, lemon wedges, and extra fresh dill'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Mixing bowl and spoon',
    'Large flat cutting board',
    'Cling wrap',
    'Serrated knife',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Mix Spread ingredients together.',
    'Spread half on a flatbread in a square shape. Top with half the smoked salmon.',
    'Spread a flatbread with butter - just thinly, like buttering a piece of bread. Place the butter side down onto the salmon.',
    'Spread remaining Spread on flatbread, again in a square shape. Top with remaining salmon. Butter 3rd wrap and place butter side down onto the salmon.',
    'Use a large flat object, like a cutting board, and press down lightly to smooth the surface and compress everything. Cover with cling wrap and refrigerate for 4 hours (up to 48 hours) so the filling sets.',
    'Using a serrated knife, trim edges to make a square. Don\'t cut down - filling may squirt out, cut back and forth in a sawing motion.',
    'Cut square into 6 or 7 even strips, then each strip into squares. Serve with toothpicks, wedges of lemon and extra dill for garnish.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
