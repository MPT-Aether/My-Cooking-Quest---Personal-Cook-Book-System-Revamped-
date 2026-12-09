<?php

$recipe_data = [
  'slug'        => 'blackened-chicken',
  'name'        => 'Blackened Chicken',
  'local_name'  => 'Black Chicken',

  'flag'        => '🇳🇬',
  'origin'      => 'Nigeria',
  'description' => 'Lean, juicy boneless chicken breasts coated in a smoky, aromatic blend of paprika, cayenne, cumin, thyme, and white pepper, seared in a piping-hot cast iron skillet and finished in the oven.',

  'base_rating' => 4.6,
  'base_count'  => 84,

  'images'      => [
    '../../assets/blackened_chicken.jpg',
    '../../assets/blackened_chicken.jpg',
    '../../assets/blackened_chicken.jpg',
  ],

  'ingredients' => [
    'Cooking spray',
    '1/2 teaspoon paprika',
    '1/4 teaspoon cayenne pepper',
    '1/4 teaspoon ground cumin',
    '1/4 teaspoon dried thyme',
    '1/8 teaspoon onion powder',
    '1/8 teaspoon ground white pepper',
    '1/8 teaspoon salt',
    '2 skinless, boneless chicken breast halves'

  ],

  'equipment'   => [
    'Cast iron skillet',
    'Baking sheet',
    'Small mixing bowl',
    'Tongs and instant-read thermometer',
  ],

  'steps'       => [
    'Gather all ingredients. Preheat the oven to 350 degrees F (175 degrees C). Spray a baking sheet with cooking spray.',
    'Heat a cast iron skillet over high heat until it is smoking hot, about 3 to 5 minutes.',
    'While the skillet is heating, mix paprika, cayenne, cumin, thyme, onion powder, white pepper, and salt together in a small bowl.',
    'Spray chicken breasts on both sides with cooking spray, then coat evenly with spice mixture.',
    'Place chicken in the hot pan and cook for 1 minute. Turn, and cook 1 minute on other side. Transfer chicken to the prepared baking sheet.',
    'Bake in the preheated oven until chicken is no longer pink in the center and the juices run clear, about 5 to 10 minutes. An instant-read thermometer inserted into the center should read at least 165 degrees F (74 degrees C).',
  ],
];

require_once __DIR__ . '/../../includes/recipe_template.php';