<?php
/*
 * Saves ONE section of ONE recipe into the file that belongs to it:
 *   nutrition   -> data/nutrition.json
 *   ingredients -> data/ingredients.json
 *   steps       -> data/instructions.json
 * Each editor has its own file, so they can never overwrite each other's work.
 *
 * Request (POST, JSON):  { "recipe": "chicken_cassoulet",
 *                          "section": "nutrition" | "ingredients" | "steps",
 *                          "data": ... }
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../includes/api_helpers.php';

/*
 * Accepts a blank, a number ("79"), or a number with a daily-value percentage
 * ("79 (10%)" or "79 10%"). Returns null, a number, or the text "79 (10%)".
 */
function clean_number($value, string $label)
{
    if ($value === null || $value === '') {
        return null;
    }
    $text = trim((string) $value);
    $pattern = '/^(\d+(?:\.\d+)?)(?:\s*\(\s*(\d+(?:\.\d+)?)\s*%\s*\)|\s+(\d+(?:\.\d+)?)\s*%)?$/';
    if (!preg_match($pattern, $text, $m)) {
        fail($label . ' must be a number, or a number with a percentage like 79 (10%).');
    }
    $amount = $m[1] + 0;
    $percent = ($m[2] ?? '') !== '' ? $m[2] : ($m[3] ?? '');
    return $percent !== '' ? $amount . ' (' . ($percent + 0) . '%)' : $amount;
}

require_once __DIR__ . '/../includes/nutrition_schema.php';
require_once __DIR__ . '/../includes/recipe_store.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    fail('Use POST.', 405);
}
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) {
    fail('Content-Type must be application/json.', 415);
}

$raw = file_get_contents('php://input');
if ($raw === false || $raw === '' || strlen($raw) > 16 * 1024 * 1024) {
    fail('Request body is empty or too large.', 413);
}
$request = json_decode($raw, true);
if (!is_array($request)) {
    fail('Invalid JSON.', 400);
}

$recipeKey = (string) ($request['recipe'] ?? '');
if (!preg_match('/^[a-zA-Z0-9_-]+$/', $recipeKey)
    || !is_file(__DIR__ . '/../pages/recipes/' . $recipeKey . '.php')) {
    fail('Unknown recipe.', 404);
}

$section = (string) ($request['section'] ?? '');
$data = $request['data'] ?? null;
$clean = null;

switch ($section) {
    case 'nutrition':
        if (!is_array($data)) fail('Nutrition data is missing.');
        $standard = [];
        foreach (nutrition_schema() as $group) {
            foreach ($group['items'] as $item) {
                $standard[$item['key']] = clean_number($data['nutrition'][$item['key']] ?? null, $item['label']);
            }
        }
        $custom = [];
        foreach (($data['custom_nutrition'] ?? []) as $item) {
            if (!is_array($item)) continue;
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') continue;               // unnamed rows are dropped
            $name = limit($name, 60);
            $custom[] = [
                'name'  => $name,
                'unit'  => limit(trim((string) ($item['unit'] ?? '')), 20),
                'value' => clean_number($item['value'] ?? null, $name),
            ];
            if (count($custom) >= 60) break;
        }
        $clean = ['nutrition' => $standard, 'custom_nutrition' => $custom];
        break;

    case 'ingredients':
        if (!is_array($data)) fail('Ingredients data is missing.');
        $list = [];
        foreach ($data as $item) {
            $text = limit(trim((string) $item), 180);
            if ($text !== '') $list[] = $text;
            if (count($list) >= 200) break;
        }
        $clean = ['ingredients' => $list];
        break;

    case 'steps':
        $clean = ['steps' => clean_steps($data)];
        break;

    default:
        fail('Unknown section.');
}

/* ---- Write to the file that belongs to this kind of data ---- */
$kind = ['nutrition' => 'nutrition', 'ingredients' => 'ingredients', 'steps' => 'instructions'][$section];

if (!recipe_store_write($kind, $recipeKey, $clean)) {
    fail('The server could not write data/' . recipe_store_kinds()[$kind]['file'] . '. Check that the data folder is writable.', 500);
}

respond(200, ['ok' => true] + $clean);
