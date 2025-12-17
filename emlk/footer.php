  </main>

  <aside class="site-aside">
    <div class="aside-widget">
      <div class="aside-widget-title">Öne Çıkanlar</div>
      <?php
      $t = new WP_Query([
        'posts_per_page' => 5,
        'orderby' => 'comment_count',
        'order' => 'DESC',
        'ignore_sticky_posts' => true,
      ]);

      if ($t->have_posts()):
        while ($t->have_posts()):
          $t->the_post();
          $dateText = emlk_format_datetime((int) get_the_time('U'));
          ?>
          <a href="<?php the_permalink(); ?>" class="aside-item">
            <?php if (has_post_thumbnail()): ?>
              <span class="aside-thumb"><?php the_post_thumbnail('thumbnail'); ?></span>
            <?php endif; ?>
            <span class="aside-text">
              <span class="aside-item-title"><?php the_title(); ?></span>
              <span class="aside-item-meta"><?php echo esc_html($dateText); ?></span>
            </span>
          </a>
        <?php
        endwhile;
        wp_reset_postdata();
      endif;
      ?>
    </div>

    <div class="aside-widget">
      <div class="aside-widget-title">Kategoriler</div>
      <?php foreach (get_categories(['hide_empty' => true]) as $c): ?>
        <a href="<?php echo esc_url(get_category_link($c->term_id)); ?>" class="aside-item">
          <span class="aside-text">
            <span class="aside-item-title"><?php echo esc_html($c->name); ?></span>
            <span class="aside-item-meta"><?php echo (int) $c->count; ?> haber</span>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
  </aside>
</div>

<?php wp_footer(); ?>
</body>
</html>
