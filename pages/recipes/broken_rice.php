<?php

$recipe_data = [
  'slug'        => 'broken-rice',
  'name'        => 'Broken Rice',
  'local_name'  => 'Cơm Tấm',

  'flag'        => '🇻🇳',    
  'origin'      => 'Vietnam',
  'description' => 'Vietnam\'s beloved street-food platter featuring caramelized, garlicky grilled pork shoulder served over tender broken rice drizzled with scallion oil, topped with a crispy fried egg, pickled vegetables, and tangy nước chấm.',

  'base_rating' => 4.9,
  'base_count'  => 168,

  'images'      => [
    '../../assets/broken_rice.jpg',
    '../../assets/broken_rice.jpg',
    '../../assets/broken_rice.jpg',
  ],

  'ingredients' => [
    'Grilled pork: 16 oz pork shoulder',
    'Grilled pork: 2 tbsp fish sauce',
    'Grilled pork: 2 tbsp soy sauce',
    'Grilled pork: 2 tbsp sugar',
    'Grilled pork: 2 garlic cloves',
    'Grilled pork: 1 tsp vegetable oil',
    'Grilled pork: Black pepper, to taste',
    'Rice: 14 oz broken rice (cơm tấm)',
    'Rice: 2 1/2 cups water',
    'Spring onion oil: 3 tbsp vegetable oil',
    'Spring onion oil: 4 scallions, sliced',
    'Spring onion oil: Pinch of salt',
    'Nước chấm: 3 tbsp fish sauce',
    'Nước chấm: 3 tbsp sugar',
    'Nước chấm: 3 tbsp lime juice or rice vinegar',
    'Nước chấm: 3/4 cup warm water',
    'Nước chấm: 1 garlic clove, minced',
    'Nước chấm: 1 red chile, sliced',
    'To serve: Fresh herbs (mint, cilantro)',
    'To serve: 1/2 cucumber, sliced',
    'To serve: 5 1/4 oz đồ chua (pickled daikon and carrot)',
    'To serve: 2 tbsp crispy fried shallots',
    'To serve: 4 eggs'

  ],

  'equipment'   => [
    'Rice cooker or covered saucepan',
    'Grill or griddle pan',
    'Frying pan',
    'Heatproof bowl and mixing bowls',
  ],

  'steps'       => [
    'Marinate the pork – Mix the fish sauce, soy sauce, sugar, garlic, oil and pepper. Add the pork, coat well, cover and marinate in the fridge for at least 30 minutes.',
    'Cook the rice – Rinse the broken rice until the water runs clear. Cook with the water in a rice cooker, or bring to the boil in a covered pan, then cook on the lowest heat for 15 minutes and leave to stand, covered, for 10 minutes.',
    'Make the nước chấm – Stir the sugar into the warm water until dissolved, then add the fish sauce, lime juice or vinegar, garlic and chilli.',
    'Make the spring onion oil – Put the spring onions and salt in a heatproof bowl. Heat the oil until shimmering and pour it over; it will sizzle. Stir.',
    'Grill the pork – Heat a grill or griddle pan to medium-high and grill the pork for 2-3 minutes per side until charred and cooked through to 71°C.',
    'Fry the eggs (optional) – Fry the eggs in a little oil until the whites are set and the edges crisp.',
    'Serve – Put the rice on plates, spoon over the spring onion oil and top with the pork and a fried egg. Add the herbs, cucumber, đồ chua and fried shallots, and serve the nước chấm alongside to pour over.',
  ],
];

require_once __DIR__ . '/../../includes/recipe_template.php';