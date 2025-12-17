<?php get_header(); ?>

<header class="site-header">
  <h1><?php the_archive_title(); ?></h1>
</header>

<div class="feed" id="feedList">
  <?php if (have_posts()): while (have_posts()): the_post(); ?>
    <?php get_template_part('template-parts/content', 'feed'); ?>
  <?php endwhile; endif; ?>
</div>

<div class="feed-sentinel" id="feedSentinel" aria-hidden="true">
  <div class="loader" id="feedLoader"><div class="loader-spinner"></div></div>
</div>

<?php get_footer(); ?>
