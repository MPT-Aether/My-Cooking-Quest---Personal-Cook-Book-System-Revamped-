<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'garlic-parmesan-chicken-skewers',

  // Dish Title & Optional Local Name
  'name'        => 'Garlic Parmesan Chicken Skewers',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇺🇸',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'USA',

  // Dish Summary
  'description' => 'Juicy, tender chicken breast cubes marinated in Italian herbs, lemon, and parmesan, roasted until golden and broiled to crispy perfection before being brushed with a rich garlic-herb-honey butter.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.9,
  'base_count'  => 161,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/garlic_parmesan_chicken_skewers.jpg',
    '../../assets/garlic_parmesan_chicken_skewers.jpg',
    '../../assets/garlic_parmesan_chicken_skewers.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Chicken: 2 lbs Boneless Skinless Chicken breast, cut into 1" cubes',
    'Chicken: 2 tbsp Olive oil',
    'Chicken: 1 Lemon, juiced',
    'Chicken: 1 Tbsp Italian Seasoning',
    'Chicken: 1 Tbsp Garlic Powder',
    'Chicken: 1/2 Tbsp Onion Powder',
    'Chicken: 1/2 tsp Paprika',
    'Chicken: 1 tsp Salt',
    'Chicken: 1/2 tsp Black Pepper',
    'Chicken: 1/4 cup Grated Parmesan Cheese',
    'Chicken: 1/4 cup Mayonnaise',
    'Garlic Butter: 8 Tbsp Salted Butter',
    'Garlic Butter: 2-3 large Garlic Cloves, minced',
    'Garlic Butter: 2 tbsp chopped Parsley',
    'Garlic Butter: 1/2 tsp Salt',
    'Garlic Butter: 1 tsp Red Pepper Flakes',
    'Garlic Butter: 1 tbsp Honey',
    'Garlic Butter: 2 tbsp Grated Parmesan Cheese'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Wooden skewers (soaked in water)',
    'Baking sheet',
    'Medium mixing bowl and small pot',
    'Basting brush',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Place the chicken in a medium mixing bowl, then add the olive oil and the lemon juice. Mix to coat the chicken.',
    'In a small bowl, add the Italian seasoning, garlic powder, onion powder, paprika, salt and black pepper. Mix to combine.',
    'Pour the seasoning blend and the grated parmesan cheese over the chicken pieces and stir to fully coat. Add the mayonnaise and stir one more time to evenly coat. Cover and refrigerate for at least 1 hour (ideally 3-4 hours).',
    'Preheat the oven to 425 degrees Fahrenheit. Skewer the chicken cubes onto soaked wooden skewers and place on a baking sheet.',
    'Bake at 425 degrees Fahrenheit for 12 minutes, then flip and bake for another 4-5 minutes or until the internal temperature reaches 160 degrees Fahrenheit.',
    'While the chicken is cooking, melt the butter in a small pot over low heat. Add the garlic cloves and cook for 1-2 minutes until fragrant without browning.',
    'Add the parsley, salt, red pepper flakes, and honey, stirring to combine. Remove from heat and stir in the grated parmesan cheese.',
    'Turn the oven to broil for 1-2 minutes until the chicken tops are crispy. Remove from the oven, brush evenly with the garlic butter sauce, and serve.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
