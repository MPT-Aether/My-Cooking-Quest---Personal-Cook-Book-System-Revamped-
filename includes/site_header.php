<?php
/*
 * The header used on every page: logo + search + profile, the navigation row,
 * the Categories menu and the profile panel.
 *
 * Before including it, set:
 *   $site_root   = ''  for pages in /pages, '../' for pages in /pages/recipes
 *   $site_active = 'home' | 'recipes' | 'about' | 'faq' | 'support' (highlights that link)
 */
require_once __DIR__ . '/catalog.php';

$site_root   = $site_root ?? '';
$site_active = $site_active ?? '';
$assets      = $site_root . '../assets/';
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
$list_url = fn($tag) => $site_root . 'all_recipes_list.php?tag=' . urlencode($tag);
$nav_class = fn($key) => 'nav-link' . ($site_active === $key ? ' is-active' : '');

$view = $_GET['view'] ?? '';
$on_list = basename($_SERVER['SCRIPT_NAME'] ?? '') === 'all_recipes_list.php';
$side_class = function ($key) use ($on_list, $view, $collections) {
  $active = $on_list && ($key === 'all' ? !isset($collections[$view]) : $view === $key);
  return 'category-item' . ($active ? ' is-active' : '');
};
?>
<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header">
  <div class="site-header__top">
    <a class="brand" href="<?= $site_root ?>index.php" aria-label="My Cooking Quest - home">
      <img class="brand__logo" src="<?= $assets ?>logo.png" alt="">
      <span class="brand__name">My Cooking Quest</span>
    </a>

    <form class="site-search" action="<?= $site_root ?>all_recipes_list.php" method="get" role="search">
      <input type="search" name="q" placeholder="Search recipes" aria-label="Search recipes"
             value="<?= $h($_GET['q'] ?? '') ?>" autocomplete="off">
      <button type="submit" class="site-search__btn" aria-label="Search">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true"><circle cx="10.5" cy="10.5" r="7"/><path d="M16 16l5 5"/></svg>
      </button>
    </form>

    <a class="icon-btn" href="<?= $site_root ?>all_recipes_list.php#filterPanel" aria-label="Filter recipes" title="Filter recipes">
      <svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 4h13l-5 6.5V17l-3 2v-8.5L2 4z"/><path d="M15 12h7M15 16h7M15 8h7"/></svg>
    </a>

    <button type="button" class="profile-btn" id="profileBtn" aria-haspopup="dialog" aria-controls="profilePanel" aria-expanded="false" aria-label="Open profile">
      <img src="<?= $assets ?>user_account_logo.png" alt="">
    </button>
  </div>

  <nav class="site-nav" aria-label="Main">
    <button type="button" class="categories-btn" id="categoriesBtn" aria-controls="categorySidebar" aria-expanded="false">
      <span aria-hidden="true">☰</span> All Categories
    </button>

    <a class="<?= $nav_class('about') ?>" href="<?= $site_root ?>about_us.php">About Us</a>
    <a class="<?= $nav_class('faq') ?>" href="<?= $site_root ?>faq.php">FAQ</a>
    <a class="<?= $nav_class('support') ?>" href="<?= $site_root ?>support.php">Support</a>
  </nav>
</header>

<div class="panel-backdrop" id="panelBackdrop" hidden></div>

<aside class="category-sidebar" id="categorySidebar" aria-label="Categories" hidden>
  <div class="category-sidebar__head">
    <h2>Categories</h2>
    <button type="button" class="profile-panel__close" id="sidebarClose" aria-label="Close categories">✕</button>
  </div>
  <nav class="category-sidebar__list" aria-label="Recipe categories">
    <a class="<?= $side_class('featured') ?>" href="<?= $site_root ?>all_recipes_list.php?view=featured">
      <span class="category-item__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-star-check" aria-hidden="true"><path d="m19.06 12.501 2.78-2.707a.53.53 0 0 0-.294-.905l-5.166-.755a2.1 2.1 0 0 1-1.595-1.16l-2.31-4.68a.53.53 0 0 0-.95.001L9.216 6.974a2.1 2.1 0 0 1-1.597 1.16l-5.165.755a.53.53 0 0 0-.294.906l3.736 3.637a2.1 2.1 0 0 1 .611 1.879l-.88 5.139a.53.53 0 0 0 .769.56l4.617-2.428.027-.014"/><path d="m15 18 2 2 4-4"/></svg></span>
      <span class="category-item__text"><strong>Featured</strong><small>New Recipes Added</small></span>
    </a>
    <a class="<?= $side_class('popular') ?>" href="<?= $site_root ?>all_recipes_list.php?view=popular">
      <span class="category-item__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-flame" aria-hidden="true"><path d="M12 3q1 4 4 6.5t3 5.5a1 1 0 0 1-14 0 5 5 0 0 1 1-3 1 1 0 0 0 5 0c0-2-1.5-3-1.5-5q0-2 2.5-4"/></svg></span>
      <span class="category-item__text"><strong>Popular &amp; Trendy</strong><small>Best rated dishes</small></span>
    </a>
    <a class="<?= $side_class('holiday') ?>" href="<?= $site_root ?>all_recipes_list.php?view=holiday">
      <span class="category-item__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-calendar-days" aria-hidden="true"><path d="M8 2v3"/><path d="M16 2v3"/><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18"/><path d="M8 13h.01"/><path d="M12 13h.01"/><path d="M16 13h.01"/><path d="M8 17h.01"/><path d="M12 17h.01"/><path d="M16 17h.01"/></svg></span>
      <span class="category-item__text"><strong>Holiday Specials</strong><small>For gatherings &amp; celebrations</small></span>
    </a>
    <a class="<?= $side_class('all') ?>" href="<?= $site_root ?>all_recipes_list.php">
      <span class="category-item__icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-chef-hat" aria-hidden="true"><path d="M10 11v5"/><path d="M14 11v5"/><path d="M6 12.65c0-.457-.316-.844-.727-1.041A4 4 0 0 1 7.52 4.034a1.53 1.53 0 0 0 1.367-.547 4 4 0 0 1 6.225 0 1.53 1.53 0 0 0 1.367.547 4 4 0 0 1 2.248 7.575c-.411.197-.727.584-.727 1.04V19a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2z"/><path d="M6 16h12"/></svg></span>
      <span class="category-item__text"><strong>All Recipes</strong><small>Browse and filter everything</small></span>
    </a>
  </nav>
</aside>


<aside class="profile-panel" id="profilePanel" role="dialog" aria-modal="true" aria-label="Profile" hidden>
  <div class="profile-panel__top">
    <img class="profile-panel__avatar" src="<?= $assets ?>user_account_logo.png" alt="">
    <div class="profile-panel__who">
      <h2 id="profileName">Guest</h2>
      <p id="profileEmail" class="profile-panel__email" hidden></p>
    </div>
    <button type="button" class="profile-panel__close" id="profileClose" aria-label="Close profile">✕</button>
  </div>

  <div class="profile-panel__body">
    <a class="panel-link" href="<?= $site_root ?>favorites.php">❤︎ Favorites</a>
    <section class="panel-list" aria-label="My List">
      <h3>🗒 My List (<span id="savedListCount">0</span>)</h3>
      <div id="savedListItems" class="saved-list-items"></div>
    </section>
  </div>

  <div class="profile-panel__foot">
    <div data-auth="guest">
      <a class="btn btn--red" href="<?= $site_root ?>login.php">Log In</a>
      <a class="btn btn--outline" href="<?= $site_root ?>signup.php">Create Account</a>
    </div>
    <div data-auth="user" hidden>
      <button type="button" class="btn btn--outline" id="logoutBtn">Log Out</button>
    </div>
  </div>
</aside>
