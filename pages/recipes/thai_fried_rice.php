<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'thai-fried-rice',

  // Dish Title & Optional Local Name
  'name'        => 'Thai Fried Rice',
  'local_name'  => 'Khao Pad',

  // Country Flag & Origin Label
  'flag'        => '🇹🇭',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Thailand',

  // Dish Summary
  'description' => 'Fragrant jasmine rice wok-tossed over high heat with scrambled egg, crisp Chinese kale, juicy tomato wedges, and savory fish, soy, and oyster sauces, finished with fresh cilantro, cucumber, and lime.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 156,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/thai_fried_rice.jpg',
    '../../assets/thai_fried_rice.jpg',
    '../../assets/thai_fried_rice.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '12 oz cooked jasmine rice, preferably cooked the day before and chilled',
    '2 tbsp vegetable oil',
    '2 garlic cloves, finely chopped',
    '1 small onion, diced',
    '3 1/2 oz cooked shrimp, cooked chicken or firm tofu, optional, bite-sized pieces',
    '1 egg, beaten',
    '1 tomato, cut into wedges',
    '1 3/4 oz Chinese kale or collard greens, sliced',
    '1 tbsp light soy sauce',
    '2 tsp fish sauce',
    '1 tbsp oyster sauce',
    '1 tsp sugar',
    '2-3 scallions, chopped',
    'Fresh cilantro leaves, to garnish',
    'Cucumber slices, to serve',
    'Lime wedges, to serve'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Wok or large frying pan',
    'Spatula or wok turner',
    'Small bowl',
    'Chef knife and cutting board',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Prepare the rice – Break up any clumps in the cold cooked rice with your fingers. Have all the other ingredients prepared and next to the stove.',
    'Fry the aromatics – Heat the oil in a wok or large frying pan over a medium-high heat. Add the garlic and onion and stir-fry for 1-2 minutes until fragrant and starting to soften.',
    'Scramble the egg – Push the onion to one side, pour the egg into the space and scramble for about 1 minute until just set.',
    'Add vegetables and protein – Add the Chinese kale or spring greens and the tomato wedges and stir-fry for 1-2 minutes until the greens wilt. Add the prawns, chicken or tofu (if using).',
    'Add rice and seasonings – Add the rice, then the soy sauce, fish sauce, oyster sauce and sugar. Toss over a high heat for 3-4 minutes until every grain is coated and the rice is steaming hot throughout.',
    'Finish – Stir in the spring onions for 30 seconds. Taste and add a little more fish sauce if needed.',
    'Serve – Serve hot, garnished with coriander, with cucumber slices and lime wedges on the side.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
