<?php
/*
 * User-Generated Cooking Procedures (UGCP) - list, create, edit, like and delete.
 * Data is kept in data/ugcp.json (see includes/ugcp_store.php).
 *
 *  GET  ?recipe=KEY[&client=ID]            -> every procedure of that recipe (without steps)
 *  GET  ?recipe=KEY&id=ID[&client=ID]      -> one procedure, with its steps
 *  POST { action: create|update|delete|like|unlike|interact, recipe, client:{id,name}, ... }
 *
 * "client" is the visitor: a logged-in member's account id, or a guest id kept in the browser.
 * There is no login check on the server, so this is suitable for a class project, not a public site.
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

require_once __DIR__ . '/../includes/api_helpers.php';
require_once __DIR__ . '/../includes/ugcp_store.php';

function valid_recipe(string $key): bool
{
    return preg_match('/^[a-zA-Z0-9_-]+$/', $key) && is_file(__DIR__ . '/../pages/recipes/' . $key . '.php');
}

function clean_client_id($id): string
{
    $id = (string) $id;
    return preg_match('/^[a-zA-Z0-9_-]{8,64}$/', $id) ? $id : '';
}

function sort_procedures(array &$list): void
{
    usort($list, fn($a, $b) => [$b['likes'], $b['interactions'], $b['created']] <=> [$a['likes'], $a['interactions'], $a['created']]);
}

/* ------------------------------ GET ------------------------------ */
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'GET') {
    $recipe = (string) ($_GET['recipe'] ?? '');
    if (!valid_recipe($recipe)) fail('Unknown recipe.', 404);
    $client = clean_client_id($_GET['client'] ?? '');

    if (isset($_GET['id'])) {
        $one = ugcp_find($recipe, (string) $_GET['id']);
        if (!$one) fail('That procedure no longer exists.', 404);
        respond(200, ['ok' => true, 'procedure' => ugcp_public($one, $client, true)]);
    }

    $list = array_map(fn($p) => ugcp_public($p, $client), ugcp_for_recipe($recipe));
    sort_procedures($list);
    respond(200, ['ok' => true, 'procedures' => $list]);
}

/* ------------------------------ POST ----------------------------- */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') fail('Use GET or POST.', 405);
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) fail('Content-Type must be application/json.', 415);

$raw = file_get_contents('php://input');
if ($raw === false || $raw === '' || strlen($raw) > 16 * 1024 * 1024) fail('Request body is empty or too large.', 413);
$req = json_decode($raw, true);
if (!is_array($req)) fail('Invalid JSON.', 400);

$recipe = (string) ($req['recipe'] ?? '');
if (!valid_recipe($recipe)) fail('Unknown recipe.', 404);

$client = clean_client_id($req['client']['id'] ?? '');
if ($client === '') fail('Missing visitor id. Please reload the page.', 400);
$clientName = limit(trim((string) ($req['client']['name'] ?? '')), 40);
if ($clientName === '') $clientName = 'Guest';

$action = (string) ($req['action'] ?? '');
$id = (string) ($req['id'] ?? '');

/* Finds the procedure inside the data array being edited. Returns its index or -1. */
$find_index = function (array $all) use ($recipe, $id): int {
    foreach (($all[$recipe] ?? []) as $i => $p) {
        if (($p['id'] ?? '') === $id) return $i;
    }
    return -1;
};

switch ($action) {
    case 'create':
        $name = limit(trim((string) ($req['name'] ?? '')), 60);
        if ($name === '') fail('Give your procedure a name.');
        $steps = clean_steps($req['steps'] ?? null);
        if (count($steps) === 0) fail('Add at least one step.');

        $created = ugcp_update(function (array &$all) use ($recipe, $client, $clientName, $name, $steps) {
            $mine = 0;
            foreach (($all[$recipe] ?? []) as $p) if (($p['author']['id'] ?? '') === $client) $mine++;
            if ($mine >= 10) return 'limit';
            if (count($all[$recipe] ?? []) >= 100) return 'full';

            $procedure = [
                'id'           => 'p_' . bin2hex(random_bytes(4)),
                'name'         => $name,
                'author'       => ['id' => $client, 'name' => $clientName],
                'steps'        => $steps,
                'likes'        => [],
                'interactions' => 0,
                'created'      => date('c'),
            ];
            $all[$recipe][] = $procedure;
            return $procedure;
        });
        if ($created === 'limit') fail('You can share up to 10 procedures per recipe.');
        if ($created === 'full')  fail('This recipe has reached its limit of shared procedures.');
        if (!is_array($created))  fail('The server could not write data/ugcp.json. Check that the data folder is writable.', 500);
        respond(200, ['ok' => true, 'procedure' => ugcp_public($created, $client, true)]);

    case 'update':
    case 'delete':
        $newName = isset($req['name']) ? limit(trim((string) $req['name']), 60) : null;
        $newSteps = $action === 'update' && array_key_exists('steps', $req) ? clean_steps($req['steps']) : null;
        if ($action === 'update' && $newName === '') fail('Give your procedure a name.');

        $result = ugcp_update(function (array &$all) use ($recipe, $client, $find_index, $action, $newName, $newSteps) {
            $i = $find_index($all);
            if ($i < 0) return 'missing';
            if (($all[$recipe][$i]['author']['id'] ?? '') !== $client) return 'denied';
            if ($action === 'delete') {
                array_splice($all[$recipe], $i, 1);
                if (!$all[$recipe]) unset($all[$recipe]);
                return 'deleted';
            }
            if ($newName !== null) $all[$recipe][$i]['name'] = $newName;
            if ($newSteps !== null) $all[$recipe][$i]['steps'] = $newSteps;
            return $all[$recipe][$i];
        });
        if ($result === 'missing') fail('That procedure no longer exists.', 404);
        if ($result === 'denied')  fail('Only the person who shared this procedure can change it.', 403);
        if ($result === 'deleted') respond(200, ['ok' => true, 'deleted' => true]);
        if (!is_array($result))    fail('The server could not write data/ugcp.json.', 500);
        respond(200, ['ok' => true, 'procedure' => ugcp_public($result, $client, true)]);

    case 'like':
    case 'unlike':
    case 'interact':
        $result = ugcp_update(function (array &$all) use ($recipe, $client, $find_index, $action) {
            $i = $find_index($all);
            if ($i < 0) return 'missing';
            $p = &$all[$recipe][$i];
            $likes = is_array($p['likes'] ?? null) ? $p['likes'] : [];
            if ($action === 'like' && !in_array($client, $likes, true)) $likes[] = $client;
            if ($action === 'unlike') $likes = array_values(array_diff($likes, [$client]));
            $p['likes'] = $likes;
            if ($action === 'interact') $p['interactions'] = (int) ($p['interactions'] ?? 0) + 1;
            return $p;
        });
        if ($result === 'missing') fail('That procedure no longer exists.', 404);
        if (!is_array($result))    fail('The server could not write data/ugcp.json.', 500);
        respond(200, ['ok' => true, 'procedure' => ugcp_public($result, $client)]);

    default:
        fail('Unknown action.');
}
