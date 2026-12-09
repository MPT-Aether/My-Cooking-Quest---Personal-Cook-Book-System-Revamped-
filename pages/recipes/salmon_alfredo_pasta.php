<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'salmon-alfredo-pasta',

  // Dish Title & Optional Local Name
  'name'        => 'Salmon Alfredo Pasta',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇮🇹',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Italy',

  // Dish Summary
  'description' => 'Silky fettuccine ribbons coated in a velvety butter, heavy cream, and Parmigiano Reggiano sauce, tossed with tender flakes of smoky hot-smoked salmon and finished with fresh parsley.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 124,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/salmon_alfredo_pasta.jpg',
    '../../assets/salmon_alfredo_pasta.jpg',
    '../../assets/salmon_alfredo_pasta.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '8 oz / 250g dried fettuccine',
    '3 tbsp / 50g unsalted butter',
    '1 small shallot',
    '1/2 cup / 125 ml heavy cream',
    '3/4 cup / 185 ml freshly grated Parmigiano Reggiano or parmesan',
    '1/4 teaspoon salt',
    'Good grind of black pepper',
    '6-7 oz / 180-200g hot smoked salmon fillet, flaked',
    'Garnish: Fresh parsley (optional)',
    'Garnish: Extra Parmigiano Reggiano'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large pasta pot',
    'Deep fry pan',
    'Colander',
    'Tongs and grater',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Bring a large pot of salted water to boil. Add the fettuccine and cook until al dente (still firm but just cooked through).',
    'Meanwhile, melt the butter in a deep fry pan over medium high heat. Add the shallots and sauté for 2 minutes or until tender.',
    'Add the cream and bring to boil. Turn heat down to medium low and simmer for 3 minutes.',
    'Remove the fry pan from the heat and stir through the Parmigiano Reggiano, salt and pepper until the sauce is smooth.',
    'Take out 1/2 cup of pasta water plus scoop out an extra mug (just in case). Then drain the pasta in a colander.',
    'Transfer the pasta and 1/2 cup of reserved pasta water into the fry pan with the sauce. Add salmon. Return the fry pan to the stove over medium heat. Toss very gently to coat the pasta in the sauce and allow the sauce to emulsify for 1 1/2 - 2 minutes, until the sauce coats the pasta.',
    'Remove from the stove and serve immediately, garnished with extra Parmigiano Reggiano and fresh parsley, if using.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
