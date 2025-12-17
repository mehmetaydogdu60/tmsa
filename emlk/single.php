<?php get_header(); ?>

<div class="single-page">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="single-back">
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7" fill="none" stroke="currentColor" stroke-width="2"/></svg>
    Geri
  </a>

  <?php
  $postId = 0;
  $catId = 0;

  if (have_posts()):
    while (have_posts()):
      the_post();

      $cat = get_the_category();
      $primaryCat = $cat ? $cat[0] : null;

      $postId = (int) get_the_ID();
      $catId = $primaryCat ? (int) $primaryCat->term_id : 0;

      $authorId = (int) get_the_author_meta('ID');
      $isVerified = emlk_is_verified_author($authorId);

      $publishedTs = (int) get_the_time('U');
      $publishedText = emlk_format_datetime($publishedTs);

      $updatedTs = (int) get_the_modified_time('U');
      $updatedText = ($updatedTs && $updatedTs > $publishedTs + 60) ? emlk_format_datetime($updatedTs) : '';
  ?>
    <article class="single-article">
      <header class="single-hero">
        <?php if ($primaryCat): ?>
          <a class="single-cat" href="<?php echo esc_url(get_category_link($primaryCat->term_id)); ?>">
            <?php echo esc_html($primaryCat->name); ?>
          </a>
        <?php endif; ?>

        <h1 class="single-title"><?php the_title(); ?></h1>

        <div class="single-meta">
          <span class="single-author">
            <?php the_author(); ?>
            <?php if ($isVerified): ?>
              <span class="verified-badge" title="Editör">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-3.6-3.6 1.4-1.4 2.2 2.2 4.8-4.8 1.4 1.4-6.2 6.2z"/></svg>
              </span>
            <?php endif; ?>
          </span>
          <span class="single-meta-sep">•</span>
          <time class="single-date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html($publishedText); ?></time>
          <?php if ($updatedText): ?>
            <span class="single-meta-sep">•</span>
            <span class="single-updated">Güncellendi: <?php echo esc_html($updatedText); ?></span>
          <?php endif; ?>
        </div>

        <?php if (has_post_thumbnail()): ?>
          <figure class="single-thumb">
            <?php the_post_thumbnail('emlk-hero'); ?>
            <figcaption class="single-thumb-caption"><?php echo esc_html($publishedText); ?></figcaption>
          </figure>
        <?php endif; ?>
      </header>

      <div class="single-content">
        <?php the_content(); ?>
      </div>

      <div class="single-share">
        <a href="https://facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" rel="noopener" class="single-share-btn share-fb" aria-label="Facebook">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
        </a>
        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener" class="single-share-btn share-x" aria-label="X">
          <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        </a>
        <a href="https://api.whatsapp.com/send?text=<?php echo urlencode(get_the_title() . ' ' . get_permalink()); ?>" target="_blank" rel="noopener" class="single-share-btn share-wa" aria-label="WhatsApp">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884"/></svg>
        </a>
        <button type="button" class="single-share-btn share-copy share-btn" data-url="<?php echo esc_url(get_permalink()); ?>" aria-label="Kopyala">
          <svg width="18" height="18" fill="currentColor" viewBox="0 0 24 24"><path d="M16 1H4a2 2 0 0 0-2 2v14h2V3h12V1zm4 4H8a2 2 0 0 0-2 2v16h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2zm0 18H8V7h12v16z"/></svg>
        </button>
      </div>
    </article>
  <?php endwhile; endif; ?>

  <?php
  $related = new WP_Query([
    'cat' => $catId,
    'post__not_in' => [$postId],
    'posts_per_page' => 6,
    'ignore_sticky_posts' => true,
  ]);

  if ($related->have_posts()):
  ?>
    <section class="related-section">
      <h2 class="related-title">İlgili Haberler</h2>
      <div class="related-feed">
        <?php while ($related->have_posts()): $related->the_post(); ?>
          <?php get_template_part('template-parts/content', 'related'); ?>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    </section>
  <?php endif; ?>
</div>

<?php get_footer(); ?>
