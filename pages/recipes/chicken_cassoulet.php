<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'chicken cassoulet - french chicken & bean casserole',

  // Dish Title & Optional Local Name
  'name'        => 'Chicken Cassoulet - French Chicken & Bean Casserole',
  'local_name'  => 'caçolet',

  // Country Flag & Origin Label
  'flag'        => '🇫🇷',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'France',

  // Dish Summary
  'description' => 'Inspired by the French classic cassoulet, JB has traded the duck confit and Toulouse sausages for chicken and bacon, and skipped the overnight bean soaking in favour of canned beans. But he’s kept all the things that make cassoulet so wonderful – tender meat, creamy beans, the crunchy topping (LOVE THIS!) and a beautiful tomato-based sauce that rich with wine and herbs.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 142,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/chicken_cassoulet.jpg',
    '../../assets/chicken_cassoulet.jpg',
    '../../assets/chicken_cassoulet.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '2 tbsp cornflour / cornstarch',
    '800g / 1.75lb boneless skinless chicken thigh fillets , ~6 pieces (Note 1)',
    '1 tsp cooking salt / kosher salt , divided (half for table salt, 50% extra for flakes)',
    '1 tsp black pepper , divided',
    '2 tbsp extra virgin olive oil',
    '200g / 7oz streaky bacon , cut into 1cm / 0.4" pieces',
    '2 brown onion , finely chopped',
    '2 carrots , peeled, quartered lengthways, cut into 1 cm / 0.4" thick pieces',
    '3 garlic cloves , finely minced',
    '1 tbsp tomato paste',
    '2 thyme sprigs',
    '2 rosemary sprigs , ~10cm / 4" long',
    '2 fresh bay leaves , or dried',
    '1/4 cup chardonnay or other dry white wine',
    '1 1/2 cup chicken stock / broth , low-sodium',
    '3 x 400g / 14oz cans cannellini beans , drained',
    '12 cherry tomatoes'

  ],

  // Equipment Checklist
  'equipment'   => [
    '12-inch skillet or frying pan',
    'Tongs or wooden spatula',
    'Chef knife and cutting board',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat oven to 200°C / 390°F (180°C fan-forced).',
    'Slurry – Whisk the cornflour in a small bowl with 1/4 cup of the chicken stock until lump free. Set aside.',
    'Season chicken – Sprinkle both sides of the chicken using 3/4 teaspoon salt and 1/2 teaspoon pepper.',
    'Cook bacon – Heat the oil in a shallow 30cm / 12" ovenproof casserole dish over medium-high heat. (Note 2 for baking dish) Cook the bacon until golden (about 4 minutes), then transfer into a small bowl using a slotted spoon, leaving all the fat in the pan.',
    'Brown chicken – Turn the heat up to high. Add more oil if the pan is looking dry (eg if you used lean bacon). Place the chicken into the pan, smooth side down and cook for 3 minutes until golden brown, flip then cook the other side for 1 minute. Remove onto a plate and set aside.',
    'Sauté aromatics – Add the onion, garlic and carrot and cook, stirring, for 3 minutes until the onion has softened. Add the tomato paste, thyme, rosemary and bay leaves. Stir for 1 minute.',
    'Deglaze – Add the wine and simmer for 30 seconds, scraping the base of the dish.',
    'Add the rest of the stock, cornflour slurry (give it a quick stir to redistribute the cornflour), beans, cooked bacon and remaining salt and pepper. Stir until combined, place the chicken on top (pour over any juices pooled on the plate), smooth side up. Press the chicken down slightly. Scatter over the cherry tomatoes.',
    'Bake – Bring it to a simmer, then place into the oven for 20 minutes, uncovered.',
    'Topping – While the chicken is cooking, mix the topping ingredients in a bowl and set aside.',
    'Brown topping – Turn the oven grill/broiler on to 240°C / 460°F (220°C fan-forced). Pull the dish out and sprinkle the panko topping on top, avoiding the chicken and tomatoes. Place the dish back into the oven (15cm / 6" away from the grill) and leave for 2 to 3 minutes to allow the surface to brown.',
    'Serve – Remove from the oven and serve hot!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';