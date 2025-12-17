<?php get_header(); ?>

<header class="site-header">
  <h1><?php echo esc_html(get_bloginfo('name')); ?></h1>
</header>

<div class="feed" id="feedList">
  <?php
  $q = new WP_Query([
    'post_type' => 'post',
    'posts_per_page' => (int) get_option('posts_per_page'),
    'orderby' => 'date',
    'order' => 'DESC',
    'ignore_sticky_posts' => true,
  ]);

  if ($q->have_posts()):
    while ($q->have_posts()):
      $q->the_post();
      get_template_part('template-parts/content', 'feed');
    endwhile;
    wp_reset_postdata();
  endif;
  ?>
</div>

<div class="feed-sentinel" id="feedSentinel" aria-hidden="true">
  <div class="loader" id="feedLoader"><div class="loader-spinner"></div></div>
</div>

<?php get_footer(); ?>
