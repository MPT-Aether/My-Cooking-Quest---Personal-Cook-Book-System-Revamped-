<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'salmon-vol-au-vents',

  // Dish Title & Optional Local Name
  'name'        => 'Salmon Vol-au-Vents',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇫🇷',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'France',

  // Dish Summary
  'description' => 'Crisp, golden puff pastry shells baked to flaky perfection and generously mounded with a creamy, lemon-and-dill poached salmon salad—a classic French bistro hors d\'oeuvre.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.7,
  'base_count'  => 89,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/salmon_vol_au_vents.jpg',
    '../../assets/salmon_vol_au_vents.jpg',
    '../../assets/salmon_vol_au_vents.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Vol-au-vent cases: 2 sheets puff pastry (about 1 pound total)',
    'Vol-au-vent cases: 1 egg (beaten)',
    'Salmon filling: 10 ounces salmon fillet (skinless)',
    'Salmon filling: 1/2 cup mayonnaise',
    'Salmon filling: 1/4 cup ketchup',
    'Salmon filling: 1/4 teaspoon dried dill (plus a little extra for serving, optional)',
    'Salmon filling: 2 teaspoons lemon juice (freshly squeezed)',
    'Salmon filling: 1/2 teaspoon salt',
    'Salmon filling: Black pepper (to taste)'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Baking sheet and parchment paper',
    '2-inch and 1 1/2-inch round cutters',
    'Pastry brush',
    'Medium pot and mixing bowl',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat the oven to 400°F (200°C) and line a baking sheet with parchment paper.',
    'If using frozen puff pastry, thaw it according to the package directions. Unroll chilled puff pastry or gently roll thawed frozen pastry as needed.',
    'Using a 2-inch (5.5 cm) cutter, cut out an even number of circles. Place half of the circles on the prepared baking sheet to form the bases. Using a 1 1/2-inch (3.5 cm) cutter, cut out the middle of each remaining circle to make rings.',
    'Brush the edges of the base circles lightly with beaten egg. Place a pastry ring on each base and press gently to attach. Brush the tops with more beaten egg.',
    'Bake on the middle rack for 12 to 15 minutes, or until puffed and golden brown. While the cases are still warm, gently press down or remove the puffed pastry in the center of each case to make room for the filling. Set aside to cool completely.',
    'Make the salmon filling – Bring water to a gentle simmer in a pot, add the salmon, and cook until cooked through and flaky, about 12 to 15 minutes. Transfer to a plate, break into pieces, and cool for 15 to 20 minutes.',
    'Combine the mayonnaise, ketchup, dried dill, lemon juice, salt and black pepper in a bowl. Flake the cooled salmon with a fork without mashing it too finely, then gently mix with the sauce.',
    'Assemble – Generously fill each cooled pastry case with the salmon mixture, slightly mounding the filling on top, and sprinkle with a pinch of dried dill.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
