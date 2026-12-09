<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'grinder-salad',

  // Dish Title & Optional Local Name
  'name'        => 'Grinder Salad',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇮🇹',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Italy',

  // Dish Summary
  'description' => 'The viral Italian sub-inspired chopped salad loaded with crisp shredded iceberg lettuce, deli ham, salami, diced provolone, tangy pepperoncini, cherry tomatoes, and parmesan tossed in a creamy, zesty red wine vinaigrette.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 137,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/grinder_salad.jpg',
    '../../assets/grinder_salad.jpg',
    '../../assets/grinder_salad.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Dressing: 1/2 cup Olive oil',
    'Dressing: 2 Tbsp Red Wine Vinegar',
    'Dressing: 1 Tbsp Mayonnaise',
    'Dressing: 1 tsp Dijon mustard',
    'Dressing: 1 tsp Italian seasoning',
    'Dressing: 1/2 tsp Salt',
    'Dressing: 1/2 tsp Garlic Powder',
    'Dressing: 1/4 tsp Pepper',
    'Salad: 1 lb Iceberg Lettuce, Shredded (about 8 cups)',
    'Salad: 1/2 cup Red Onion, finely diced',
    'Salad: 1/2 cup Pepperoncini, sliced',
    'Salad: 1 cup Provolone cheese, cubed',
    'Salad: 1 cup Deli Ham, cut up',
    'Salad: 1 cup Salami, cut up',
    'Salad: 1 cup Cherry Tomatoes, halved',
    'Salad: 2 Tbsp Parmesan Cheese, grated'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Small blender or immersion blender',
    'Large serving bowl',
    'Chef knife and cutting board',
    'Salad tongs',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Add all of the dressing ingredients into a small blender and blend until the dressing is creamy.',
    'In a large serving bowl, combine the salad ingredients. Pour over the dressing and toss until everything is evenly coated.',
    'Serve as a main course or as a side. Enjoy!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
