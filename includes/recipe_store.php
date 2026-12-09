<?php
/*
 * Reads and writes the recipe data files in /data. Each kind of data has its own file,
 * and every file is organised by recipe name:
 *
 *   data/nutrition.json     { "chicken_cassoulet": { "nutrition": {...}, "custom_nutrition": [...] } }
 *   data/ingredients.json   { "chicken_cassoulet": { "ingredients": [...] } }
 *   data/instructions.json  { "chicken_cassoulet": { "steps": [...] } }
 */
if (!function_exists('recipe_store_read')) {

    function recipe_store_dir(): string
    {
        return __DIR__ . '/../data';
    }

    /* Which file and which keys belong to each kind of data. */
    function recipe_store_kinds(): array
    {
        return [
            'nutrition'    => ['file' => 'nutrition.json',    'keys' => ['nutrition', 'custom_nutrition']],
            'ingredients'  => ['file' => 'ingredients.json',  'keys' => ['ingredients']],
            'instructions' => ['file' => 'instructions.json', 'keys' => ['steps']],
        ];
    }

    function recipe_store_load(string $path): array
    {
        if (!is_file($path)) return [];
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }

    /*
     * Returns the saved record for one recipe (or [] if nothing was saved yet).
     * Safety net: if the new file has no entry for this recipe but an older
     * data/recipe_content.json does, that older entry is used until the next save.
     */
    function recipe_store_read(string $kind, string $recipeKey): array
    {
        $info = recipe_store_kinds()[$kind] ?? null;
        if ($info === null) return [];

        $all = recipe_store_load(recipe_store_dir() . '/' . $info['file']);
        if (isset($all[$recipeKey]) && is_array($all[$recipeKey])) {
            return $all[$recipeKey];
        }

        $legacy = recipe_store_load(recipe_store_dir() . '/recipe_content.json');
        if (isset($legacy[$recipeKey]) && is_array($legacy[$recipeKey])) {
            return array_intersect_key($legacy[$recipeKey], array_flip($info['keys']));
        }
        return [];
    }

    /* Replaces one recipe's record in the right file. Returns true on success. */
    function recipe_store_write(string $kind, string $recipeKey, array $record): bool
    {
        $info = recipe_store_kinds()[$kind] ?? null;
        if ($info === null) return false;

        $dir = recipe_store_dir();
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) return false;

        $path = $dir . '/' . $info['file'];
        $lock = fopen($dir . '/' . $kind . '.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) return false;

        $all = recipe_store_load($path);
        $all[$recipeKey] = $record;

        $json = json_encode(
            $all,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR
        );
        $temp = $path . '.tmp';
        $ok = $json !== false
            && file_put_contents($temp, $json) !== false
            && rename($temp, $path);

        flock($lock, LOCK_UN);
        fclose($lock);
        if (!$ok) @unlink($temp);
        return $ok;
    }
}
