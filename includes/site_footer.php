<?php
/* Footer used on every page. Set $site_root first (see site_header.php). */
$site_root = $site_root ?? '';
?>
<footer class="site-footer">
  <div class="site-footer__inner">
    <span class="site-footer__brand">My Cooking Quest</span>
    <nav aria-label="Footer">
      <a href="<?= $site_root ?>all_recipes_list.php">All Recipes</a>
      <a href="<?= $site_root ?>about_us.php">About Us</a>
      <a href="<?= $site_root ?>faq.php">FAQ</a>
      <a href="<?= $site_root ?>support.php">Support</a>
    </nav>
    <span>© <?= date('Y') ?> My Cooking Quest</span>
  </div>
</footer>
