<?php

$recipe_data = [
  'slug'        => 'banh-mi-no-cook-meal',
  'name'        => 'Banh Mi (No-Cook Meal)',
  'local_name'  => 'Bánh Mì',

  'flag'        => '🇻🇳',    
  'origin'      => 'Vietnam',

  'description' => 'Crispy, airy French-Vietnamese baguettes layered with rich pâté, creamy mayo, savory Vietnamese cold cuts, tangy pickled carrots, crisp cucumber, fresh cilantro, spicy red chillies, and a drizzle of Maggi seasoning.',

  'base_rating' => 4.9,
  'base_count'  => 173,

  'images'      => [
    '../../assets/banh_mi.jpg',
    '../../assets/banh_mi.jpg',
    '../../assets/banh_mi.jpg',
  ],

  'ingredients' => [
    '4 crusty long bread rolls',
    '6 tbsp pork or chicken pate',
    '6 tbsp mayonnaise - preferably whole-egg',
    '4-8 slices Thi Nguoi ("pink ham") OR brawn',
    '4-8 slices Cha Lua Vietnamese pork loaf OR chicken loaf',
    '4-8 slices roast or grilled pork cold cuts',
    '1.5 cups fresh coriander/cilantro sprigs',
    '2 cucumbers, finely sliced lengthwise into long strips',
    '4 green onion stems, cut into the length of the rolls',
    '2 red chillies, finely sliced',
    '2 tsp Maggi Seasoning, for drizzling',
    'Pickled Carrots: 4 medium carrots, peeled cut into 2-3mm / 1/10" batons',
    'Pickled Carrots: 1 1/2 cups (375ml) hot water, boiled',
    'Pickled Carrots: 1/2 cup (100g) white sugar',
    'Pickled Carrots: 4 tsp cooking salt / kosher salt',
    'Pickled Carrots: 3/4 cup (185ml) rice wine vinegar (sub apple cider vinegar)'
  ],

  'equipment'   => [
    'Serrated bread knife',
    'Chef knife and cutting board',
    'Glass jar or bowl for pickling carrots',
    'Butter knife or spreader',
  ],

  'steps'       => [
    'Prepare the pickled carrots by dissolving the sugar and salt in the hot water, stirring in the rice wine vinegar, and soaking the carrot batons until tangy and crisp.',
    'Split rolls down the centre of the top.',
    'Spread 1.5 tbsp pate on one side, then 1.5 tbsp mayonnaise on top.',
    'Layer in the hams, cucumber slices and green onion.',
    'Stuff in plenty of pickled carrots and coriander sprigs.',
    'Sprinkle with fresh chilli - as much as you dare!',
    'Drizzle with Maggi Seasoning (about 1/2 tsp per roll). Close the sandwich together and devour!',
  ],
];

require_once __DIR__ . '/../../includes/recipe_template.php';
