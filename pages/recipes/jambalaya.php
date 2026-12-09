<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'jambalaya',

  // Dish Title & Optional Local Name
  'name'        => 'Jambalaya',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇺🇸',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'USA',

  // Dish Summary
  'description' => 'A vibrant one-pot Louisiana classic packed with smoky bacon, andouille sausage, golden chicken thighs, succulent prawns, and long-grain rice baked in a richly spiced Creole tomato broth.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 145,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/jambalaya.jpg',
    '../../assets/jambalaya.jpg',
    '../../assets/jambalaya.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1 tbsp vegetable oil',
    '180g (6oz) bacon, preferably SMOKED, chopped',
    '200g (7oz) andouille or smoked sausage, sliced 0.5cm / 1/5" thick',
    '300g (10oz) chicken thigh, skinless boneless, cut into 2.5cm / 1" pieces',
    '12 prawns/shrimp, raw, large (peeled, with or without tails)',
    '4 garlic cloves, minced',
    '1 tbsp (15g) butter',
    '1 onion, large, cut into 1.5 cm / 0.5" pieces',
    '2 celery ribs, cut into 1.5 cm / 0.5" pieces',
    '2 green capsicum / bell pepper, medium, cut into 1.5 cm / 0.5" pieces',
    '1.25 cups long grain rice, uncooked',
    '2.5 cups (625ml) low-sodium chicken broth / stock',
    '200g (6.5oz) crushed canned tomato',
    '2 tbsp tomato paste',
    '1 cup green onions, sliced, plus more for serving',
    'Creole Seasoning Mix: 2 tsp chopped fresh thyme (or 1 tsp dried thyme)',
    'Creole Seasoning Mix: 4 tsp sweet paprika',
    'Creole Seasoning Mix: 1 tsp garlic powder',
    'Creole Seasoning Mix: 1 tsp onion powder',
    'Creole Seasoning Mix: 1/2 tsp cayenne powder (adjust spice to taste)',
    'Creole Seasoning Mix: 1/2 tsp black pepper',
    'Creole Seasoning Mix: 1/2 tsp salt'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Very large oven-safe skillet or Dutch oven with lid',
    '2 medium bowls',
    'Wooden spoon or spatula',
    'Chef knife and cutting board',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat oven to 180°C / 350°F (all types).',
    'Heat oil in a very large skillet or Dutch oven over medium high heat. Add bacon, cook for 30 seconds (to start fat melting), then add sausages. Cook until sausages are golden - about 3 minutes - then remove into bowl.',
    'Add chicken into the pan and cook until golden (doesn\'t need to cook inside), then add to bowl with bacon.',
    'Sear prawns in the pan for 1.5 minutes on each side, then transfer to a separate bowl (reserve until later).',
    'Add butter, then garlic, onion, celery and capsicum. Cook for 3 to 4 minutes or until slightly softened.',
    'Add rice, stir to coat grains in oil. Add chicken broth, tomato paste, canned tomato, thyme and Seasoning Mix.',
    'Stir well, then add chicken, sausages and bacon. When you see bubbles across most of the surface, stir well once more. Ensure all rice is submerged, cover with lid, and transfer to oven.',
    'Bake 20 minutes. Remove lid and check rice by eating a few grains. If the rice is just about done, go to next step. If rice grains are still firm in the centre, continue to cook, checking rice every 5 mins - most ovens take about 30 mins total cooking.',
    'Add prawns/shrimp and green onions, QUICKLY (but gently!) stir through, cover with lid, and return to oven for just 3 minutes (just to heat prawns).',
    'Remove from oven, stir gently to fluff, then serve garnished with more green onions if desired.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
