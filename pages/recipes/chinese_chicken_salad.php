<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'chinese-chicken-salad',

  // Dish Title & Optional Local Name
  'name'        => 'Chinese Chicken Salad',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇨🇳',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'China',

  // Dish Summary
  'description' => 'A crisp, refreshing salad combining shredded Chinese and red cabbage, julienned carrots, tender chicken, scallions, and crunchy fried noodles tossed in a zesty soy-sesame-ginger vinaigrette.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.7,
  'base_count'  => 95,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/chinese_chicken_salad.jpg',
    '../../assets/chinese_chicken_salad.jpg',
    '../../assets/chinese_chicken_salad.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Asian Dressing: 2 tbsp light soy sauce',
    'Asian Dressing: 3 tbsp rice vinegar',
    'Asian Dressing: 1 tbsp sesame oil (toasted)',
    'Asian Dressing: 2 tbsp grapeseed oil',
    'Asian Dressing: 1 tsp sugar',
    'Asian Dressing: 1 1/2 tsp fresh ginger',
    'Asian Dressing: 1 garlic clove',
    'Asian Dressing: 1/2 tsp black pepper',
    'Salad: 4 cups Chinese cabbage',
    'Salad: 1 1/2 cups red cabbage',
    'Salad: 1 cup carrot',
    'Salad: 2 cups chicken',
    'Salad: 1/2 cup shallots / scallions',
    'Garnishes: 1/2 to 1 cup crunchy noodles',
    'Garnishes: 1-2 tsp sesame seeds'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Glass jar with lid (for shaking dressing)',
    'Large salad bowl',
    'Chef knife and cutting board',
    'Salad tongs',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Combine the Dressing ingredients in a jar and shake. Set aside for 10 minutes or so for the flavours to meld.',
    'Place the Salad ingredients together in a large bowl along with half the crunchy noodles. Drizzle over dressing then toss.',
    'Divide between serving bowls. Top with more crunchy noodles and a good sprinkle of sesame seeds. Serve immediately!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
