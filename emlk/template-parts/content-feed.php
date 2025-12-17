<?php
$authorId = (int) get_the_author_meta('ID');
$author = get_the_author();
$cat = get_the_category();
$primaryCat = $cat ? $cat[0] : null;
$isVerified = emlk_is_verified_author($authorId);
$yt = emlk_get_youtube_id((string) get_the_content());
$likes = (int) get_post_meta(get_the_ID(), '_likes', true);

$excerpt = get_the_excerpt();
if (!$excerpt) {
  $excerpt = wp_trim_words(wp_strip_all_tags((string) get_the_content()), 26);
}

$dateText = emlk_format_datetime((int) get_the_time('U'));
?>

<article class="feed-item" data-href="<?php the_permalink(); ?>">
  <div class="feed-top">
    <?php if ($primaryCat): ?>
      <a class="feed-cat-pill" href="<?php echo esc_url(get_category_link($primaryCat->term_id)); ?>">
        <?php echo esc_html($primaryCat->name); ?>
      </a>
    <?php endif; ?>

    <time class="feed-date" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html($dateText); ?></time>
  </div>

  <div class="feed-body">
    <div class="feed-text">
      <a href="<?php the_permalink(); ?>" class="feed-title">
        <?php the_title(); ?>
      </a>
      <p class="feed-excerpt"><?php echo esc_html($excerpt); ?></p>

      <div class="feed-byline">
        <span class="feed-author">
          <?php echo esc_html($author); ?>
          <?php if ($isVerified): ?>
            <span class="verified-badge" title="Editör">
              <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.2 14.2-3.6-3.6 1.4-1.4 2.2 2.2 4.8-4.8 1.4 1.4-6.2 6.2z"/></svg>
            </span>
          <?php endif; ?>
        </span>
      </div>
    </div>

    <?php if (has_post_thumbnail()): ?>
      <div class="feed-thumb">
        <?php the_post_thumbnail('emlk-card'); ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($yt && !has_post_thumbnail()): ?>
    <div class="feed-media">
      <div class="feed-media-video">
        <iframe
          src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr($yt); ?>"
          title="YouTube video"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen
          loading="lazy"></iframe>
      </div>
    </div>
  <?php endif; ?>

  <div class="feed-actions">
    <a class="feed-action" href="<?php the_permalink(); ?>#comments">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v12H7l-3 3V4z"/></svg>
      <span class="feed-action-text"><?php comments_number('0', '1', '%'); ?></span>
    </a>

    <button type="button" class="feed-action like-btn" data-id="<?php the_ID(); ?>" aria-pressed="false">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-4.6-9.3-9.3A5.8 5.8 0 0 1 12 5.8a5.8 5.8 0 0 1 9.3 5.9C19 16.4 12 21 12 21z"/></svg>
      <span class="like-count"><?php echo (int) $likes; ?></span>
    </button>

    <button type="button" class="feed-action share-btn" data-url="<?php echo esc_url(get_permalink()); ?>">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16 8a3 3 0 1 0-2.8-4H13a3 3 0 0 0 0 .4L8.7 7.1A3 3 0 0 0 6 6a3 3 0 1 0 2.8 4H9a3 3 0 0 0 0-.4l4.3-2.7A3 3 0 0 0 16 8zm-10 7a3 3 0 1 0 2.8 4H9a3 3 0 0 0 0-.4l4.3-2.7A3 3 0 0 0 16 18a3 3 0 1 0-2.8-4H13a3 3 0 0 0 0 .4l-4.3 2.7A3 3 0 0 0 6 15z"/></svg>
    </button>
  </div>
</article>
