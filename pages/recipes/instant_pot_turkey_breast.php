<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'instant-pot-turkey-breast',

  // Dish Title & Optional Local Name
  'name'        => 'Instant Pot Turkey Breast',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇺🇸',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'USA',

  // Dish Summary
  'description' => 'Succulent, herb-rubbed bone-in turkey breast brined for maximum juiciness, pressure-cooked in the Instant Pot in under an hour, and finished under the broiler for golden, crispy skin.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 109,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/instant_pot_turkey_breast.jpg',
    '../../assets/instant_pot_turkey_breast.jpg',
    '../../assets/instant_pot_turkey_breast.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1 gallon (16 cups) Water',
    '1 1/2 package The Spice Hunter Original Turkey Brine and Bag packet, or favorite brine',
    '4.5 lb Turkey Breast, bone-in, skin on, thawed',
    '1 1/2 cup Chicken Broth',
    'Seasoning: 1 tsp Garlic Powder',
    'Seasoning: 1 1/2 tsp Thyme',
    'Seasoning: 1 tsp Onion Powder',
    'Seasoning: 1 1/2 tsp Ground Lemon Peel',
    'Seasoning: 1/4 tsp Celery Seeds',
    'Seasoning: 1/2 tsp Ground Sage',
    'Seasoning: 1 tsp Rosemary',
    'Seasoning: 1 1/2 tsp Fresh Ground Black Pepper to Taste'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Instant Pot with trivet',
    'Brining bag and large pot',
    'Cookie sheet',
    'Small mixing bowl',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Brining – Mix the brine into 2 quarts (8 cups) of boiling water until dissolved. Remove from heat and refrigerate until fully chilled.',
    'Place the turkey breast in the brining bag. Add the chilled brine and an additional 2 quarts (8 cups) of cool water so the turkey is fully submerged. Refrigerate in the brine for 6-12 hours.',
    'Remove the turkey from the brine, rinse with cold water, and pat dry.',
    'Cooking – Mix the seasoning ingredients together in a small bowl and rub over the entire turkey breast.',
    'Place a trivet in the bottom of your Instant Pot, add the chicken broth, and place the seasoned turkey breast on top of the trivet.',
    'Place the lid on the pot and pressure cook on HIGH for 23 minutes, followed by a 15-minute natural pressure release.',
    'Transfer the turkey to a cookie sheet and place under a high oven broiler until the skin crisps up and turns golden brown. Carve and enjoy!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
