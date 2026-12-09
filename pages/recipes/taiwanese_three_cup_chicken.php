<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'taiwanese-three-cup-chicken',

  // Dish Title & Optional Local Name
  'name'        => 'Taiwanese Three Cup Chicken',
  'local_name'  => 'San Bei Ji',

  // Country Flag & Origin Label
  'flag'        => '🇹🇼',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Taiwan',

  // Dish Summary
  'description' => 'A classic Taiwanese stir-fry where tender chicken thighs are seared with aromatic slices of ginger, garlic, and dried red chillies, then simmered in a rich, glossy glaze of soy sauce, rice wine, sugar, toasted sesame oil, and fragrant Thai basil.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.9,
  'base_count'  => 164,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/taiwanese_three_cup_chicken.jpg',
    '../../assets/taiwanese_three_cup_chicken.jpg',
    '../../assets/taiwanese_three_cup_chicken.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1 1/2 tbsp plain oil – canola',
    '600g / 1.2 lb chicken thighs',
    '6 slices ginger',
    '1 1/2 tbsp finely minced garlic',
    '2 dried red chillies',
    '1 1/2 tbsp toasted sesame oil',
    '1 cup (lightly packed) Thai basil leaves',
    'Sauce: 2 tbsp light soy',
    'Sauce: 2 tsp dark soy',
    'Sauce: 2 tsp white sugar',
    'Sauce: 2 tbsp Chinese cooking wine'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Non-stick pan or wok',
    'Small mixing bowl',
    'Chef knife and cutting board',
    'Spatula or wooden spoon',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Mix the sauce ingredients in a small bowl and set aside.',
    'Heat the oil in a non-stick pan over medium low. Add the ginger and chillies, stir for 30 seconds. Turn heat up to high, add chicken and stir until the surface changes from pink to white, but it\'s still raw inside. Add the garlic and stir for another 30 seconds.',
    'Add sauce, making sure to scrape out all the sugar from the bowl. Stir, and once it starts bubbling, reduce the heat to medium high or medium so it\'s simmering fairly rapidly but not wildly - not too low else it will take ages to reduce, not too high else the sauce will reduce too quickly (if it does, add a splash of water). Simmer for 5 minutes, stirring to stain each piece of chicken all over with colour, until the sauce reduces and changes from watery to a thin syrup.',
    'Stir in the sesame oil, then the Thai Basil leaves until it wilts (~15 seconds). Serve over rice, making sure you use all the syrup in the pan!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
