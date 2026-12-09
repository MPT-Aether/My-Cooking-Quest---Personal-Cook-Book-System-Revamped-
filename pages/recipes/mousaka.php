<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'mousaka-greek-beef-and-eggplant-lasagna',

  // Dish Title & Optional Local Name
  'name'        => 'Mousaka (Greek Beef and Eggplant Lasagna)',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇬🇷',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Greece',

  // Dish Summary
  'description' => 'A hearty Greek baked casserole layering tender roasted eggplant slices with a spiced tomato-and-wine beef or lamb ragù, crowned with a thick, velvety parmesan béchamel sauce and golden panko crust.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.9,
  'base_count'  => 151,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/mousaka.jpg',
    '../../assets/mousaka.jpg',
    '../../assets/mousaka.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Eggplant: 1 kg / 2 lb eggplant (aubergines), 0.75cm / 0.3" thick slices',
    'Eggplant: 1 tsp salt',
    'Eggplant: 2-3 tbsp olive oil',
    'Filling: 1 tbsp olive oil',
    'Filling: 1 onion, diced (brown, white, yellow)',
    'Filling: 3 garlic cloves, minced',
    'Filling: 1.4 lb / 700 g ground beef or lamb (mince)',
    'Filling: 1/2 cup red wine, dry (optional)',
    'Filling: 14 oz / 400g crushed tomatoes',
    'Filling: 3 tbsp tomato paste',
    'Filling: 1 cup beef broth/stock',
    'Filling: 1 beef bouillon cube, crumbled (or 1 tsp powder)',
    'Filling: 2 bay leaves',
    'Filling: 1.5 tsp sugar (any)',
    'Filling: 2 tsp dried oregano',
    'Filling: 1/2 tsp cinnamon (or 1 stick, use whole)',
    'Filling: 3/4 tsp salt',
    'Bechamel Sauce: 4 tbsp (60g) butter',
    'Bechamel Sauce: 5 tbsp plain flour',
    'Bechamel Sauce: 2 1/2 cups milk (any fat %)',
    'Bechamel Sauce: 1/4 tsp nutmeg, freshly grated (optional)',
    'Bechamel Sauce: 1/2 cup parmesan cheese, grated (or Kefalotiri Cheese)',
    'Bechamel Sauce: 1 egg',
    'Bechamel Sauce: 1 egg yolk',
    'Bechamel Sauce: 1 1/4 tsp Vegeta, vegetable or chicken stock powder (or salt)',
    'Bechamel Sauce: 1/4 tsp pepper',
    'Topping: 1/3 cup panko breadcrumbs'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large colander',
    'Baking trays with parchment paper',
    'Large skillet or pot',
    'Medium saucepan and whisk',
    '26cm / 9" baking dish or oven-safe skillet',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Eggplant – Place eggplant slightly overlapping in a large colander. Sprinkle with some salt. Repeat with remaining eggplant. Leave to sweat for 30 minutes. Meanwhile, make Meat Sauce and Béchamel Sauce.',
    'Preheat oven to 240°C / 450°F. Pat eggplant dry - make sure to do this well, otherwise it\'s too salty. Lay on parchment paper lined trays, brush with oil. Bake 15-20 minutes or until lightly browned and softened. Remove and set aside to cool slightly.',
    'Meat Sauce – Heat olive oil in a large skillet or pot over high heat, then cook the garlic and onion for 2 minutes. Add the beef or lamb and cook until it changes from pink to brown, breaking it up as you go.',
    'Add wine, cook for 1.5 minutes or until alcohol smell is gone. Add remaining filling ingredients and stir to combine. Bring to a simmer, then lower heat to medium low and cook for 15 minutes, or until reduced to a thick sauce.',
    'Bechamel Sauce – Melt butter in a pan over medium heat. Add flour and cook for 1 minute, stirring constantly. Stirring constantly, slowly add the milk. Then stir regularly for 3 to 5 minutes or until it thickens so that it thickly coats the back of a wooden spoon.',
    'Remove from the stove and whisk in cheese, nutmeg, Vegeta/stock powder (or salt) and pepper. Allow to cool for 5 minutes, then whisk the eggs in. Cover with lid until required.',
    'Assemble – Lower oven to 180°C / 350°F (all oven types). Place half the eggplant in the bottom of a baking dish, then top with all the Filling. Top with remaining eggplant, then pour over the Béchamel Sauce, sprinkle with breadcrumbs.',
    'Bake for 30-40 minutes or until golden brown. Allow to stand for 10 minutes before serving.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
