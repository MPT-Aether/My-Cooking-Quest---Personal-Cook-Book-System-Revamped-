<?php

require_once __DIR__ . '/../includes/recipe_store.php';
require_once __DIR__ . '/../includes/ugcp_store.php';

$recipeKey = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($_GET['recipe'] ?? ''));

if ($recipeKey === '') {
    http_response_code(400);
    exit('Missing recipe identifier.');
}

$recipePage = __DIR__ . '/recipes/' . $recipeKey . '.php';

if (!is_file($recipePage)) {
    http_response_code(404);
    exit('Recipe not found.');
}

$recipeContent = recipe_store_read('instructions', $recipeKey);

if (!is_array($recipeContent)) {
    $recipeContent = [];
}

$recipeName = ucwords(str_replace(['_', '-'], ' ', $recipeKey));
$defaultSteps = [];

ob_start();
include $recipePage;
ob_end_clean();

$defaultSteps = $recipe_data['steps'] ?? [];
$defaultIngredients = $recipe_data['ingredients'] ?? [];
$recipeName = $recipe_data['name'] ?? $recipeName;

if (isset($recipeContent['steps']) && is_array($recipeContent['steps'])) {
    $stepsForPage = array_values($recipeContent['steps']);
}
else {
    $stepsForPage = [];
    foreach ($defaultSteps as $index => $description) {
        $stepsForPage[] = [
            'id' => 'default-' . ($index + 1),
            'title' => 'Step ' . ($index + 1),
            'description' => (string) $description,
            'image' => '',
        ];
    }
}

$stepsForPage = array_values($stepsForPage);
$defaultStepCount = count($stepsForPage);
$defaultSteps = $stepsForPage;

$procedure = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($_GET['procedure'] ?? ''));
$mode = 'choose';
$ugcp = null;

if ($procedure === 'default') { $mode = 'default'; }
elseif ($procedure === 'new') { $mode = 'new'; }
elseif ($procedure !== '') {
    $ugcp = ugcp_find($recipeKey, $procedure);

    if ($ugcp === null) {
        http_response_code(404);
        exit('That cooking procedure no longer exists. <a href="cooking_guide.php?recipe=' . rawurlencode($recipeKey) . '">Back to the procedures</a>');
    }

    $mode = 'ugcp';
    $stepsForPage = array_values($ugcp['steps'] ?? []);
}

$e = fn($text) => htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
$guideMode = [
    'type'        => $mode,
    'procedureId' => $mode === 'ugcp' ? $procedure : '',
    'name'        => $mode === 'ugcp' ? (string) $ugcp['name'] : '',
    'author'      => $mode === 'ugcp' ? (string) ($ugcp['author']['name'] ?? 'Guest') : '',
];
$jsonFlags = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT;
$stepsJson = json_encode(
    $stepsForPage,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
?>

<?php $site_root = ''; $site_active = ''; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $mode === 'choose' ? 'Choose a Cooking Procedure' : 'Cooking Guide' ?> - <?= $e($recipeName) ?></title>
    <?php include __DIR__ . '/../includes/site_head.php'; ?>
    <link rel="stylesheet" href="../style/cooking_guide.css?v=<?= (int) @filemtime(__DIR__ . '/../style/cooking_guide.css') ?>">
</head>

<body class="cooking-guide-page">
    <?php include __DIR__ . '/../includes/site_header.php'; ?>

    <span id="main"></span>
    <?php if ($mode === 'choose'): ?>

    <main class="cooking-guide-container chooser" id="procedureChooser"
        data-recipe="<?= $e($recipeKey) ?>" data-recipe-name="<?= $e($recipeName) ?>">
        <div class="guide-title-row">
            <div>
                <p class="guide-eyebrow">CHOOSE HOW YOU WANT TO COOK</p>
                <h1><?= $e($recipeName) ?></h1>
                <p class="guide-subtitle">Cook it the default way, or try a version shared by another cook.</p>
            </div>
            <a class="btn btn--outline" href="recipes/<?= $e($recipeKey) ?>.php">← Back to Recipe</a>
        </div>

        <div class="procedure-panels">
            <section class="procedure-panel" aria-labelledby="dcpTitle">
                <header class="procedure-panel__head">
                    <span class="panel-badge">DCP</span>
                    <div>
                        <h2 id="dcpTitle">Default Cooking Procedure</h2>
                        <p>The default way to cook this recipe, step by step.</p>
                    </div>
                </header>

                <a class="procedure-tab procedure-tab--default" href="cooking_guide.php?recipe=<?= $e(rawurlencode($recipeKey)) ?>&amp;procedure=default">
                    <img class="procedure-avatar" src="../assets/logo.png" alt="">
                    <span class="procedure-tab__body">
                        <strong class="procedure-tab__name">Default Cooking Procedure</strong>
                        <span class="procedure-tab__by">My Cooking Quest</span>
                        <span class="procedure-tab__stats"><?= $defaultStepCount ?> <?= $defaultStepCount === 1 ? 'step' : 'steps' ?></span>
                    </span>
                    <span class="procedure-tab__go">Start →</span>
                </a>

                <ol class="dcp-preview" aria-label="Preview of the default steps">
                    <?php foreach ($defaultSteps as $i => $step): ?>
                        <li>
                            <span class="dcp-preview__n"><?= $i + 1 ?></span>
                            <span><?= $e(function_exists('mb_strimwidth') ? mb_strimwidth((string) $step['description'], 0, 110, '…') : substr((string) $step['description'], 0, 110)) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ol>
            </section>

            <section class="procedure-panel" aria-labelledby="ugcpTitle">
                <header class="procedure-panel__head">
                    <span class="panel-badge panel-badge--ugcp">UGCP</span>
                    <div>
                        <h2 id="ugcpTitle">User-Generated Cooking Procedures</h2>
                        <p>Modified versions shared by other cooks. Pick one to cook it their way.</p>
                    </div>
                </header>

                <a class="btn btn--red procedure-create" href="cooking_guide.php?recipe=<?= $e(rawurlencode($recipeKey)) ?>&amp;procedure=new">＋ Create your own version</a>

                <div class="procedure-list" id="ugcpList" aria-live="polite">
                    <p class="procedure-empty">Loading shared procedures…</p>
                </div>
            </section>
        </div>
    </main>

    <?php else: ?>
    <main class="cooking-guide-container"
        id="cookingGuide"
        data-recipe="<?= $e($recipeKey) ?>"
        data-recipe-name="<?= $e($recipeName) ?>">
        <div class="guide-title-row">
            <div>
                <?php if ($mode === 'ugcp'): ?>
                    <p class="guide-eyebrow">UGCP · USER-GENERATED COOKING PROCEDURE</p>
                    <h1 id="procedureHeading"><?= $e($ugcp['name']) ?></h1>
                    <p class="guide-subtitle">
                        By <strong><?= $e($ugcp['author']['name'] ?? 'Guest') ?></strong> · for <?= $e($recipeName) ?>
                    </p>
                    <div class="procedure-social">
                        <button type="button" class="like-btn" id="likeBtn" aria-pressed="false">♥ <span id="likeCount">0</span> liked</button>
                        <span class="procedure-social__text" id="interactionText"></span>
                    </div>
                <?php elseif ($mode === 'new'): ?>
                    <p class="guide-eyebrow">NEW USER-GENERATED PROCEDURE</p>
                    <h1><?= $e($recipeName) ?></h1>
                    <p class="guide-subtitle">Change the steps below, name your version and share it with every cook.</p>
                <?php else: ?>
                    <p class="guide-eyebrow">DCP · DEFAULT COOKING PROCEDURE</p>
                    <h1><?= $e($recipeName) ?></h1>
                    <p class="guide-subtitle">Follow each card as you prepare your dish.</p>
                <?php endif; ?>
            </div>
            <div class="guide-title-actions">
                <a class="btn btn--outline" href="cooking_guide.php?recipe=<?= $e(rawurlencode($recipeKey)) ?>">← All procedures</a>
                <a class="btn btn--outline" href="recipes/<?= $e($recipeKey) ?>.php">Recipe</a>
            </div>
        </div>

        <section class="flashcard" aria-live="polite">
            <div class="flashcard-top">
                <span id="stepCounter">Step 1 of <?= count($stepsForPage) ?></span>
                <label class="step-jump-control">Jump to
                    <select id="stepJump" aria-label="Jump to cooking step"></select>
                </label>
                <span id="stepProgressLabel">0% through guide</span>
            </div>
            <div class="guide-progress"><span id="guideProgressBar"></span></div>
            <div class="flashcard-image-wrap" id="stepImageWrap">
                <img id="stepImage" alt="Cooking step illustration" hidden>
                <div class="no-step-image" id="noStepImage">No illustration has been added for this step yet.</div>
            </div>
            <div class="instruction-edit-row">
                <button type="button" class="guide-edit-toggle" id="editModeToggle"<?= $mode === 'ugcp' ? ' hidden' : '' ?>>
                    <?= $mode === 'new' ? 'Edit Steps' : 'Edit Instructions' ?>
                </button>
            </div>
            <div class="flashcard-copy">
                <h2 id="stepTitle">Preparing your guide…</h2>
                <p id="stepDescription"></p>
            </div>
            <div class="flashcard-controls">
                <button type="button" class="guide-secondary-btn" id="previousStep">← Previous</button>
                <button type="button" class="guide-primary-btn" id="nextStep">Next Step →</button>
            </div>
        </section>

        <section class="guide-editor" id="guideEditor" hidden aria-hidden="true">
        <div class="guide-editor-dialog" role="dialog" aria-modal="true" aria-labelledby="editorTitle">
            <div class="editor-heading">
                <div>
                    <h2 id="editorTitle"><?= $mode === 'default' ? 'Manage Cooking Instructions' : 'Your Cooking Procedure' ?></h2>
                    <p id="editorHint">Select <strong><?= $mode === 'default' ? 'Save Instructions' : 'Save Procedure' ?></strong> to keep your changes<?= $mode === 'default' ? ' for this recipe' : ' and share them with every cook' ?>.</p>
                </div>
                <div class="editor-header-actions">
                    <button type="button" id="closeEditor" class="guide-secondary-btn">Close</button>
                    <button type="button" id="importJsonButton" class="guide-secondary-btn">Import Backup</button>
                    <input type="file" id="importJsonFile" accept="application/json,.json" hidden>
                    <button type="button" id="addStep" class="guide-primary-btn">＋ Add Step</button>
                </div>
            </div>

            <div class="procedure-name-row" id="procedureNameRow"<?= $mode === 'default' ? ' hidden' : '' ?>>
                <label for="procedureName">Name of your procedure</label>
                <input type="text" id="procedureName" maxlength="60" autocomplete="off"
                    placeholder="e.g. 30-Minute Weeknight Version"
                    value="<?= $mode === 'ugcp' ? $e($ugcp['name']) : '' ?>">
            </div>

            <div id="stepEditorList" class="step-editor-list"></div>

            <div class="editor-footer">
                <button type="button" id="saveSteps" class="guide-primary-btn"><?= $mode === 'default' ? 'Save Instructions' : 'Save Procedure' ?></button>
                <button type="button" id="exportBackup" class="guide-secondary-btn">Download Backup</button>
                <?php if ($mode === 'ugcp'): ?>
                    <button type="button" id="deleteProcedure" class="guide-secondary-btn guide-danger-btn">Delete Procedure</button>
                <?php endif; ?>
                <span id="saveStatus" role="status" aria-live="polite"></span>
            </div>
        </section>
    </main>
    <?php endif; ?>

    <?php include __DIR__ . '/../includes/site_footer.php'; ?>

    <script src="../js/accounts.js"></script>
    <script src="../js/auth.js"></script>
    <script src="../js/site_nav.js"></script>
    <script src="../js/saved_list.js"></script>
    <script>
        window.RECIPE_KEY = <?= json_encode($recipeKey, $jsonFlags) ?>;
        window.RECIPE_SAVE_URL = '../api/save_recipe_content.php';
        window.UGCP_URL = '../api/ugcp.php';
        window.GUIDE_MODE = <?= json_encode($guideMode, $jsonFlags) ?>;
        window.COOKING_GUIDE_INITIAL_STEPS = <?= $stepsJson ?: '[]' ?>;
    </script>

    <?php if ($mode === 'choose'): ?>
    <script src="../js/procedures.js?v=<?= (int) @filemtime(__DIR__ . '/../js/procedures.js') ?>"></script>
    <?php else: ?>
    <script src="../js/cooking_guide.js?v=<?= (int) @filemtime(__DIR__ . '/../js/cooking_guide.js') ?>"></script>
    <?php endif; ?>
</body>
</html>