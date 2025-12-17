<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php if (function_exists('wp_body_open')) { wp_body_open(); } ?>

<?php
$siteName = (string) get_bloginfo('name');
$siteInitial = function_exists('mb_substr') ? mb_substr($siteName, 0, 1) : substr($siteName, 0, 1);
$siteWords = preg_split('/\s+/', trim($siteName)) ?: [];
$brandPrimary = $siteWords[0] ?? $siteName;
$brandSecondary = implode(' ', array_slice($siteWords, 1));
$cats = get_categories(['hide_empty' => true, 'number' => 8]);
?>

<div class="mobile-overlay" id="mOverlay" aria-hidden="true"></div>
<nav class="mobile-nav" id="mNav" aria-label="Mobil Menü">
  <div class="mobile-nav-header">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-logo">
      <span class="mobile-logo-box"><?php echo esc_html($siteInitial); ?></span>
      <span class="brand-name">
        <span class="brand-primary"><?php echo esc_html($brandPrimary); ?></span>
        <?php if ($brandSecondary): ?><span class="brand-secondary"><?php echo esc_html($brandSecondary); ?></span><?php endif; ?>
      </span>
    </a>
    <button class="mobile-nav-close" id="mClose" type="button" aria-label="Menüyü kapat">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6L6 18M6 6l12 12"/></svg>
    </button>
  </div>

  <a href="<?php echo esc_url(home_url('/')); ?>">Ana Sayfa</a>
  <?php foreach ($cats as $c): ?>
    <a href="<?php echo esc_url(get_category_link($c->term_id)); ?>"><?php echo esc_html($c->name); ?></a>
  <?php endforeach; ?>
</nav>

<header class="mobile-header">
  <button class="mobile-menu-btn" id="mOpen" type="button" aria-label="Menüyü aç">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 12h18M3 6h18M3 18h18"/></svg>
  </button>
  <a href="<?php echo esc_url(home_url('/')); ?>" class="mobile-logo">
    <span class="mobile-logo-box"><?php echo esc_html($siteInitial); ?></span>
    <span class="brand-name">
      <span class="brand-primary"><?php echo esc_html($brandPrimary); ?></span>
      <?php if ($brandSecondary): ?><span class="brand-secondary"><?php echo esc_html($brandSecondary); ?></span><?php endif; ?>
    </span>
  </a>
  <div style="width:36px" aria-hidden="true"></div>
</header>

<div class="site-layout">
  <aside class="site-sidebar">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo">
      <span class="site-logo-box"><?php echo esc_html($siteInitial); ?></span>
      <span class="brand-name">
        <span class="brand-primary"><?php echo esc_html($brandPrimary); ?></span>
        <?php if ($brandSecondary): ?><span class="brand-secondary"><?php echo esc_html($brandSecondary); ?></span><?php endif; ?>
      </span>
    </a>

    <form role="search" method="get" class="sidebar-search" action="<?php echo esc_url(home_url('/')); ?>">
      <input type="search" name="s" placeholder="Haber ara..." value="<?php echo esc_attr(get_search_query()); ?>">
    </form>

    <nav class="site-nav" aria-label="Kategori menüsü">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo (is_front_page() || is_home()) ? 'active' : ''; ?>">Ana Sayfa</a>
      <?php foreach ($cats as $c): ?>
        <a href="<?php echo esc_url(get_category_link($c->term_id)); ?>"><?php echo esc_html($c->name); ?></a>
      <?php endforeach; ?>
    </nav>
  </aside>

  <main class="site-main">
