<?php
/*
 * Storage for User-Generated Cooking Procedures (UGCP).
 * Everything lives in ONE local file, data/ugcp.json, organised by recipe:
 *
 *   { "chicken_cassoulet": [
 *       { "id": "p_1a2b3c4d", "name": "Weeknight Cassoulet",
 *         "author": { "id": "g_...", "name": "Ana" },
 *         "steps": [ ... ], "likes": ["g_...", ...], "interactions": 12, "created": "2026-12-09T10:00:00+08:00" }
 *   ] }
 *
 * Because it is a file on the site (not in the visitor's browser), every guest and every
 * logged-in user sees the same procedures.
 */
if (!function_exists('ugcp_load')) {

    function ugcp_path(): string
    {
        return __DIR__ . '/../data/ugcp.json';
    }

    function ugcp_load(): array
    {
        $path = ugcp_path();
        if (!is_file($path)) return [];
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? $decoded : [];
    }

    /* All procedures of one recipe (empty list if none). */
    function ugcp_for_recipe(string $recipeKey): array
    {
        $all = ugcp_load();
        return isset($all[$recipeKey]) && is_array($all[$recipeKey]) ? array_values($all[$recipeKey]) : [];
    }

    function ugcp_find(string $recipeKey, string $id): ?array
    {
        foreach (ugcp_for_recipe($recipeKey) as $procedure) {
            if (($procedure['id'] ?? '') === $id) return $procedure;
        }
        return null;
    }

    /*
     * Read-modify-write under a lock. $change receives the whole data array BY REFERENCE
     * and may return a value, which is passed back to the caller.
     */
    function ugcp_update(callable $change)
    {
        $dir = dirname(ugcp_path());
        if (!is_dir($dir) && !mkdir($dir, 0755, true)) return false;

        $lock = fopen($dir . '/ugcp.lock', 'c');
        if (!$lock || !flock($lock, LOCK_EX)) return false;

        $all = ugcp_load();
        $result = $change($all);

        $json = json_encode(
            (object) $all,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PARTIAL_OUTPUT_ON_ERROR
        );
        $temp = ugcp_path() . '.tmp';
        $ok = $json !== false
            && file_put_contents($temp, $json) !== false
            && rename($temp, ugcp_path());

        flock($lock, LOCK_UN);
        fclose($lock);
        if (!$ok) { @unlink($temp); return false; }
        return $result === null ? true : $result;
    }

    /* The version of a procedure that is safe to send to a browser (no like list, no ids of voters). */
    function ugcp_public(array $p, string $clientId, bool $withSteps = false): array
    {
        $likes = is_array($p['likes'] ?? null) ? $p['likes'] : [];
        $out = [
            'id'           => (string) $p['id'],
            'name'         => (string) ($p['name'] ?? ''),
            'author'       => ['name' => (string) ($p['author']['name'] ?? 'Guest')],
            'stepCount'    => count($p['steps'] ?? []),
            'likes'        => count($likes),
            'liked'        => $clientId !== '' && in_array($clientId, $likes, true),
            'interactions' => (int) ($p['interactions'] ?? 0),
            'created'      => (string) ($p['created'] ?? ''),
            'mine'         => $clientId !== '' && ($p['author']['id'] ?? '') === $clientId,
        ];
        if ($withSteps) $out['steps'] = $p['steps'] ?? [];
        return $out;
    }
}
