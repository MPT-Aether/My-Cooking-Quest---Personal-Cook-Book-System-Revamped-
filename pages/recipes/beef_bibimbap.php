<?php

$recipe_data = [
  'slug'        => 'beef-bibimbap',

  'name'        => 'Beef Bibimbap',
  'local_name'  => '비빔밥',

  'flag'        => '🇰🇷',   
  'origin'      => 'Korea',

  'description' => 'Korea\'s iconic colorful rice bowl topped with sweet-savory marinated beef, six individually seasoned vegetables, a runny sunny-side-up egg, toasted sesame seeds, and spicy-sweet gochujang sauce.',

  'base_rating' => 4.9,
  'base_count'  => 179,

  'images'      => [
    '../../assets/beef_bibimbap.jpg',
    '../../assets/beef_bibimbap.jpg',
    '../../assets/beef_bibimbap.jpg',
  ],

  'ingredients' => [
    'Beef: 1 lb thinly sliced beef (ribeye or sirloin)',
    'Beef: 1 tbsp Soy sauce',
    'Beef: 1 tbsp Sesame oil',
    'Beef: 1 tbsp Brown sugar',
    'Beef: 1 tsp Minced garlic',
    'Beef: 1 tsp Korean BBQ seasoning',
    'Beef: 1 tbsp Vegetable oil, for cooking',
    'Vegetables: 3 cups Soybean sprouts',
    'Vegetables: 1 bunch Spinach (about 4-5 cups, stems cut off)',
    'Vegetables: 2 cups Matchstick carrots',
    'Vegetables: 1 Red bell pepper, thinly sliced',
    'Vegetables: 1 Zucchini, thinly sliced in matchsticks',
    'Vegetables: 1 Cucumber, thinly sliced in half moons',
    'Seasonings for veggies: Salt, minced garlic, sesame oil, chopped green onion, and vegetable oil',
    'Sauce: 4 tbsp Gochujang',
    'Sauce: 1 tbsp Sesame oil',
    'Sauce: 1 tbsp Brown Sugar',
    'Sauce: 3 tbsp Water',
    'Assembly: 4 Eggs',
    'Assembly: 2 cups Medium grain white rice, uncooked',
    'Assembly: Toasted Sesame Seeds, for topping'

  ],

  'equipment'   => [
    'Rice cooker or medium pot',
    'Medium pot for blanching vegetables',
    'Large skillet or frying pan',
    'Multiple prep bowls',
  ],

  'steps'       => [
    'Beef – Mix beef with soy sauce, sesame oil, brown sugar, minced garlic, and Korean BBQ seasoning. Cover and marinate in the fridge for at least 30 min. Sear in 1 tbsp vegetable oil over medium-high heat until cooked through.',
    'Sauce & Rice – Mix gochujang, sesame oil, brown sugar, and water in a bowl. Cook the white rice according to package instructions.',
    'Blanched Greens – Boil soybean sprouts for 3 minutes, rinse under cold water, and toss with 1/4 tsp salt, 1 tsp garlic, and 1/2 tsp sesame oil. Boil spinach for 30 seconds, rinse cold, and toss with 1/2 tsp garlic, 1/2 tsp sesame oil, 1/4 tsp salt, and 1 tsp sesame seeds.',
    'Sautéed Vegetables – Salt the carrots, red pepper, zucchini, and cucumber separately for 30 minutes, squeeze out excess water, then quickly sauté each batch in vegetable oil with garlic, green onion, and sesame oil until crisp-tender.',
    'Assembly – Fry 4 eggs sunny side up. In each bowl, layer warm rice, marinated beef, portions of every vegetable, and a sunny-side-up egg. Sprinkle with toasted sesame seeds and serve with gochujang sauce.',
  ],
];

require_once __DIR__ . '/../../includes/recipe_template.php';