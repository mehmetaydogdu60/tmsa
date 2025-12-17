<?php
$cat = get_the_category();
$primaryCat = $cat ? $cat[0] : null;
$dateText = emlk_format_datetime((int) get_the_time('U'));

$excerpt = get_the_excerpt();
if (!$excerpt) {
  $excerpt = wp_trim_words(wp_strip_all_tags((string) get_the_content()), 20);
}
?>

<article class="related-item" data-href="<?php the_permalink(); ?>">
  <?php if (has_post_thumbnail()): ?>
    <div class="related-thumb">
      <?php the_post_thumbnail('emlk-card'); ?>
    </div>
  <?php endif; ?>

  <div class="related-body">
    <div class="related-top">
      <?php if ($primaryCat): ?>
        <span class="related-cat"><?php echo esc_html($primaryCat->name); ?></span>
      <?php endif; ?>
      <time class="related-date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html($dateText); ?></time>
    </div>

    <a class="related-title" href="<?php the_permalink(); ?>">
      <?php the_title(); ?>
    </a>

    <p class="related-excerpt"><?php echo esc_html($excerpt); ?></p>
  </div>
</article>
