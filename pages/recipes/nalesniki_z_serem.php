<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'nalesniki-z-serem-polish-sweet-cheese-pancakes',

  // Dish Title & Optional Local Name
  'name'        => 'Naleśniki z Serem (Polish Sweet Cheese Pancakes)',
  'local_name'  => 'Naleśniki z Serem',

  // Country Flag & Origin Label
  'flag'        => '🇵🇱',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Poland',

  // Dish Summary
  'description' => 'Delicate, paper-thin Polish crepes stuffed with a creamy vanilla-scented farmer\'s cheese and raisin filling, pan-fried in butter until golden and crisp, and served warm with soured cream or fresh berries.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 103,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/nalesniki_z_serem.jpg',
    '../../assets/nalesniki_z_serem.jpg',
    '../../assets/nalesniki_z_serem.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Pancakes: 8 3/4 oz all-purpose flour',
    'Pancakes: 2 large eggs',
    'Pancakes: 1 1/2 cups 2% milk',
    'Pancakes: 1 cup sparkling water',
    'Pancakes: 1 pinch salt',
    'Pancakes: 2 tbsp sunflower oil',
    'Filling: 1 lb farmer\'s cheese (twaróg)',
    'Filling: 3 tbsp sour cream',
    'Filling: 2 oz superfine sugar',
    'Filling: 1 tsp vanilla extract',
    'Filling: 1 3/4 oz raisins',
    'To serve: 1 oz butter',
    'To serve: Soured cream or fresh fruit'

  ],

  // Equipment Checklist
  'equipment'   => [
    '22-24 cm frying pan',
    'Mixing bowls and whisk',
    'Ladle and spatula',
    'Fork or fine sieve',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Make the batter – Whisk the flour, eggs, milk and salt until smooth, then whisk in the sparkling water and oil to a thin batter like single cream. Rest for 30 minutes if you have time.',
    'Cook the pancakes – Heat a 22-24 cm frying pan over a medium-high heat and wipe with a little oil. Pour in a small ladleful of batter, swirl to coat the base thinly and cook for 1 minute until set and golden underneath, then flip and cook for 30 seconds. Stack on a plate and repeat to make about 12.',
    'Make the filling – Mash the twaróg with a fork, or press it through a sieve for a smoother filling, then mix in the soured cream, sugar, vanilla and raisins (if using).',
    'Fill the pancakes – Spread 2 heaped tablespoons of filling over the lower third of each pancake, fold in the sides and roll up, or fold into quarters.',
    'Fry until golden – Melt the butter in the frying pan and fry the filled pancakes for 2 minutes on each side over a medium heat until crisp, golden and hot through.',
    'Serve – Serve warm with a spoonful of soured cream and a sprinkling of sugar, or with fresh berries.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
