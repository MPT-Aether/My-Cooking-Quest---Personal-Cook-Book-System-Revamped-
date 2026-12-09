<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'mongolian-lamb',

  // Dish Title & Optional Local Name
  'name'        => 'Mongolian Lamb',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇨🇳',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'China',

  // Dish Summary
  'description' => 'Velvety, tenderized strips of lamb stir-fried over high heat with sweet onions, garlic, and scallions, glazed in a glossy, savory-sweet hoisin, soy, and five-spice sauce.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 131,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/mongolian_lamb.jpg',
    '../../assets/mongolian_lamb.jpg',
    '../../assets/mongolian_lamb.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Lamb and marinade: 350g / 12 oz lamb meat (backstrap/fillet, mid loin chops, or shoulder)',
    'Lamb and marinade: 1/2 tsp baking soda',
    'Lamb and marinade: 1 tsp cornflour / cornstarch',
    'Lamb and marinade: 1 tbsp light soy sauce',
    'Lamb and marinade: 1 tbsp Chinese cooking wine',
    'Sauce: 3 tsp cornflour / cornstarch',
    'Sauce: 2 tsp dark soy sauce',
    'Sauce: 1 tsp light soy sauce',
    'Sauce: 1 1/2 tsp Sambal Oelek or other chilli paste',
    'Sauce: 3 tbsp hoisin sauce',
    'Sauce: 2 tbsp Chinese cooking wine',
    'Sauce: 1/4 tsp Chinese five spice powder',
    'Sauce: 3/4 cup water',
    'Sauce: 1 tsp sesame oil',
    'Stir fry: 2 tbsp vegetable oil',
    'Stir fry: 1 large onion',
    'Stir fry: 2 cloves garlic',
    'Stir fry: 4 green onions'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Wok or heavy-based skillet',
    '2 mixing bowls',
    'Chef knife and cutting board',
    'Spatula or wok turner',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Tenderise Lamb – Combine lamb and marinade ingredients, mix very well. Cover and refrigerate to marinate and tenderise the lamb (2 hours for tender cuts, or 6 to 24 hours for shoulder cuts).',
    'Sauce – Mix cornflour with the soy sauces, then mix in the remaining sauce ingredients.',
    'Cook onion – Heat oil over high heat in a wok or heavy based skillet. Add onions, and stir fry for 30 seconds until starting to colour. Add garlic and toss through quickly.',
    'Cook Lamb – Add lamb and cook for 3 minutes until most of it changes from red to brown, and some pieces start getting nice golden brown surfaces.',
    'Add Sauce – Add green onions, stir for 30 seconds (meat should all now be brown), then add Sauce. Stir and let simmer for 1-2 minutes until thickened. Serve with rice!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
