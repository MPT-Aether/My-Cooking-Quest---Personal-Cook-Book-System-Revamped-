<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'lamb-tagine',

  // Dish Title & Optional Local Name
  'name'        => 'Lamb Tagine',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇲🇦',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Morocco',

  // Dish Summary
  'description' => 'Melt-in-your-mouth Moroccan lamb shoulder slow-braised in a fragrant blend of homemade ras el hanout, cinnamon, ginger, sweet dried apricots, and bright lemon zest, served over fluffy couscous with toasted almonds and fresh cilantro.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.9,
  'base_count'  => 127,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/lamb_tagine.jpg',
    '../../assets/lamb_tagine.jpg',
    '../../assets/lamb_tagine.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1.6 kg / 3.2lb boneless lamb shoulder, fat trimmed, cut in 3.5cm / 1.5" cubes (1kg / 2lb after trimming)',
    '1 tsp cooking/kosher salt',
    '1/2 tsp black pepper',
    '3 tbsp canola oil',
    '3 garlic cloves, finely minced',
    '2 brown onions, diced (1cm / 0.3" cubes)',
    '1 1/2 tbsp tomato paste',
    '2 tsp grated ginger',
    '2 cinnamon sticks',
    '2 1/2 cups chicken stock/broth, low sodium',
    '1 cup dried apricots, whole',
    '2-3 tsp lemon zest (1 whole lemon)',
    'Ras el hanout: 1 tbsp ground coriander',
    'Ras el hanout: 1 tbsp ground cumin',
    'Ras el hanout: 2 tsp ground cardamom',
    'Ras el hanout: 2 tsp turmeric powder',
    'Ras el hanout: 1 1/2 tsp fennel powder',
    'Ras el hanout: 1 tsp cayenne pepper',
    'Ras el hanout: 1/4 tsp ground cloves',
    'Ras el hanout: 1/4 tsp ground ginger',
    'Ras el hanout: 1/2 tsp cooking/kosher salt',
    'For serving: 1/2 cup slivered almonds, toasted',
    'For serving: 1/2 cup coriander/cilantro leaves roughly chopped',
    'For serving: 1 1/2 batches couscous'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large oven-proof Dutch oven with lid',
    'Small bowl for spice mix',
    'Tongs or slotted spoon',
    'Chef knife and cutting board',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Preheat oven to 180°C / 350°F (160°C fan).',
    'Spice mix – Mix the ras el hanout ingredients in a bowl then set aside.',
    'Brown lamb – Toss lamb with the salt and pepper. Heat the oil in a large oven-proof Dutch oven (with a lid) over high heat. Brown the lamb in 3 batches, turning to colour the pieces all over, about 3 minutes. Remove into a bowl, then repeat with remaining lamb. Set aside.',
    'Aromatics – Turn heat down to medium high. Add onion and garlic, cook for 3 minutes until soft. Add tomato paste, ginger, cinnamon and spice mix. Cook for 1 1/2 minutes, stirring constantly.',
    'Sauce – Add chicken stock, stir, then return the lamb into the pot. Bring to a simmer, cover with a lid then cook in the oven for 45 minutes. Add apricots, put the lid back on and cook for another 1 hour, checking halfway to ensure the sauce hasn\'t reduced all the way (if concerned, add 1/2 cup water).',
    'Lemon finish – Lamb should be tender - check! Gently stir in lemon zest. Serve over plain couscous, sprinkled with almonds and coriander.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
