<?php
/*
 * Shared <head> pieces: viewport, fonts and the site-wide stylesheet.
 * Before including it, set $site_root = '' (pages in /pages) or '../' (pages in /pages/recipes).
 */
$site_root = $site_root ?? '';
?>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Allura&family=Jost:wght@600;700&family=Roboto:wght@400;500;700&family=Sorts+Mill+Goudy:ital@0;1&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $site_root ?>../style/site.css?v=<?= (int) @filemtime(__DIR__ . '/../style/site.css') ?>">
