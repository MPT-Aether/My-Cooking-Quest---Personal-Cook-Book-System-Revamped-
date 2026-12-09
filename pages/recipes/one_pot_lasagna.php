<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'one-pot-lasagna',

  // Dish Title & Optional Local Name
  'name'        => 'One Pot Lasagna',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇮🇹',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Italy',

  // Dish Summary
  'description' => 'All the comforting layers of classic beef lasagna—rich tomato meat sauce, tender pasta sheets, creamy whipped ricotta, and melted cheese—made effortlessly in a single oven-safe skillet.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 139,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/one_pot_lasagna.jpg',
    '../../assets/one_pot_lasagna.jpg',
    '../../assets/one_pot_lasagna.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1 tbsp olive oil',
    '2 garlic cloves, minced',
    '1 onion, diced',
    '1 carrot, finely diced',
    '1 celery stalk, finely diced',
    '500g / 1 lb ground beef',
    '700g bottle tomato passata',
    '1 cup beef stock and Italian herbs (Meat Sauce flavourings)',
    'Dried lasagna sheets',
    '1 cup ricotta cheese (optional, for whipped dollops)',
    '1 1/2 cups shredded mozzarella and parmesan cheese',
    'Fresh parsley, chopped (for garnish)'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Deep oven-safe skillet (26cm / 10.5" wide)',
    'Medium mixing bowl',
    'Wooden spoon or spatula',
    'Whisk',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Sauté – Heat olive oil in a deep skillet/pan over medium high heat. Add garlic, onion, carrot and celery. Sauté until onion is translucent - about 3 minutes.',
    'Cook beef – Turn up heat to high. Add beef and cook, breaking it up with the spatula, until you no longer see red.',
    'Sauce – Add about 2/3 of the passata (keep rest for Sauce), and remaining Meat Sauce ingredients. Bring to rapid simmer, then turn down to medium/medium low. Simmer gently for 10 minutes.',
    'Preheat oven to 180°C/350°F (160°C fan-forced). Add Sauce Flavourings into the tomato passata bottle and shake to combine.',
    'Creamy ricotta (optional) – Put the ricotta in a bowl, soften with a spoon, then whisk vigorously for 20-30 seconds until smooth and airy.',
    'Assemble lasagna – Remove the pan from the stove. Remove half the Meat Sauce into a bowl. Slide one lasagna sheet under the Meat Sauce in the pan, breaking pieces to fill the base layer.',
    'Top with a second layer of dried lasagna sheets, spread over the reserved Meat Sauce, then cover with a 3rd layer of lasagna sheets.',
    'Toppings – Pour over the remaining passata sauce and spread over the top. Add 12-15 dollops of ricotta across the surface (if using) and sprinkle with cheese.',
    'Bake and rest – Bake for 30 minutes uncovered, then set aside for 10 minutes to stabilise a bit. Sprinkle with parsley, cut and serve!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
