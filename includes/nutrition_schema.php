<?php
/*
 * The default nutrition fields, in the order and grouping they are shown.
 * This is the ONE place to add, remove or rename a default nutrient:
 * the recipe page, the Nutrition editor and the save endpoint all read it.
 *
 *   key   - the name used in the data files
 *   label - the name shown on the page
 *   unit  - shown after the number (79 + "g" = 79g)
 *   child - true = indented under the item above it
 */
if (!function_exists('nutrition_schema')) {

    function nutrition_schema(): array
    {
        return [
            ['title' => 'Calories', 'items' => [
                ['key' => 'calories', 'label' => 'Calories', 'unit' => 'cal'],
            ]],
            ['title' => 'Nutrients to Limit', 'items' => [
                ['key' => 'fat',                 'label' => 'Fat',                 'unit' => 'g'],
                ['key' => 'saturated_fat',       'label' => 'Saturated Fat',       'unit' => 'g', 'child' => true],
                ['key' => 'trans_fat',           'label' => 'Trans Fat',           'unit' => 'g', 'child' => true],
                ['key' => 'polyunsaturated_fat', 'label' => 'Polyunsaturated Fat', 'unit' => 'g', 'child' => true],
                ['key' => 'monounsaturated_fat', 'label' => 'Monounsaturated Fat', 'unit' => 'g', 'child' => true],
                ['key' => 'cholesterol',         'label' => 'Cholesterol',         'unit' => 'mg'],
                ['key' => 'sodium',              'label' => 'Sodium',              'unit' => 'mg'],
            ]],
            ['title' => 'Carbohydrates & Protein', 'items' => [
                ['key' => 'carbohydrates', 'label' => 'Carbohydrates', 'unit' => 'g'],
                ['key' => 'fiber',         'label' => 'Fiber',         'unit' => 'g', 'child' => true],
                ['key' => 'sugar',         'label' => 'Sugar',         'unit' => 'g', 'child' => true],
                ['key' => 'protein',       'label' => 'Protein',       'unit' => 'g'],
            ]],
            ['title' => 'Vitamins & Minerals', 'items' => [
                ['key' => 'potassium', 'label' => 'Potassium', 'unit' => 'mg'],
                ['key' => 'calcium',   'label' => 'Calcium',   'unit' => 'mg'],
                ['key' => 'iron',      'label' => 'Iron',      'unit' => 'mg'],
                ['key' => 'vitamin_a', 'label' => 'Vitamin A', 'unit' => 'IU'],
                ['key' => 'vitamin_c', 'label' => 'Vitamin C', 'unit' => 'mg'],
            ]],
        ];
    }

    function nutrition_keys(): array
    {
        $keys = [];
        foreach (nutrition_schema() as $group) {
            foreach ($group['items'] as $item) {
                $keys[] = $item['key'];
            }
        }
        return $keys;
    }

    function nutrition_name_id(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', strtolower($name));
    }

    /*
     * Older saves kept only six values and put everything else (Sodium, Iron...)
     * in "custom_nutrition". This moves any custom item whose name matches a
     * default field into that field, so nothing already saved is lost.
     * Returns [ all default values (null when empty), remaining custom items ].
     */
    function nutrition_migrate($storedNutrition, $storedCustom): array
    {
        $values = [];
        foreach (nutrition_keys() as $key) {
            $values[$key] = is_array($storedNutrition) ? ($storedNutrition[$key] ?? null) : null;
            if ($values[$key] === '') $values[$key] = null;
        }

        $byName = [];
        foreach (nutrition_schema() as $group) {
            foreach ($group['items'] as $item) {
                $byName[nutrition_name_id($item['label'])] = $item['key'];
            }
        }

        $custom = [];
        foreach (is_array($storedCustom) ? $storedCustom : [] as $item) {
            if (!is_array($item)) continue;
            $id  = nutrition_name_id((string) ($item['name'] ?? ''));
            $key = $byName[$id] ?? null;
            if ($key !== null && $values[$key] === null) {
                $values[$key] = $item['value'] ?? null;
            } else {
                $custom[] = $item;
            }
        }
        return [$values, $custom];
    }

    // "79" + "g" -> "79g"      "79 (10%)" + "g" -> "79g (10%)"
    function format_nutrient($value, $unit)
    {
        if ($value === null || $value === '') return '—';
        if (preg_match('/^([\d.]+)\s*(\(.*\))$/', trim((string) $value), $m)) {
            return $m[1] . $unit . ' ' . $m[2];
        }
        return trim((string) $value) . $unit;
    }
}
