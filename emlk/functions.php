<?php

define('EMLK_VERSION', '1.1.0');

add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

  register_nav_menus(['primary' => 'Primary Menu']);

  add_image_size('emlk-hero', 1400, 788, true);
  add_image_size('emlk-card', 520, 340, true);
});

function emlk_infinite_context(): array
{
  if (is_category()) {
    return ['cat' => (int) get_queried_object_id()];
  }

  if (is_tag()) {
    return ['tag_id' => (int) get_queried_object_id()];
  }

  if (is_author()) {
    return ['author' => (int) get_queried_object_id()];
  }

  if (is_search()) {
    return ['s' => (string) get_search_query()];
  }

  return [];
}

add_action('wp_enqueue_scripts', function () {
  wp_enqueue_style('emlk-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', [], null);
  wp_enqueue_style('emlk-main', get_template_directory_uri() . '/assets/css/main.css', ['emlk-fonts'], EMLK_VERSION);

  wp_enqueue_script('emlk-main', get_template_directory_uri() . '/assets/js/main.js', [], EMLK_VERSION, true);

  $paged = max(1, (int) get_query_var('paged'));
  wp_localize_script('emlk-main', 'emlkData', [
    'ajax' => admin_url('admin-ajax.php'),
    'nonce' => wp_create_nonce('emlk'),
    'context' => emlk_infinite_context(),
    'startPage' => $paged + 1,
  ]);
});

function emlk_format_datetime(int $timestamp, bool $withTime = true): string
{
  $format = $withTime ? 'j F Y, H:i' : 'j F Y';
  return (string) date_i18n($format, $timestamp);
}

function emlk_get_youtube_id($content)
{
  $content = (string) $content;

  if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]+)/', $content, $m)) {
    return $m[1];
  }

  return false;
}

function emlk_is_verified_author(int $userId): bool
{
  $u = get_userdata($userId);
  if (!$u) {
    return false;
  }

  $roles = (array) $u->roles;
  return in_array('editor', $roles, true) || in_array('administrator', $roles, true);
}

add_action('wp_ajax_emlk_like', 'emlk_handle_like');
add_action('wp_ajax_nopriv_emlk_like', 'emlk_handle_like');
function emlk_handle_like(): void
{
  check_ajax_referer('emlk', 'nonce');

  $id = isset($_POST['id']) ? absint($_POST['id']) : 0;
  $act = isset($_POST['act']) ? sanitize_key((string) $_POST['act']) : 'like';

  if (!$id) {
    wp_send_json_error();
  }

  $likes = (int) get_post_meta($id, '_likes', true);
  $likes = $act === 'like' ? $likes + 1 : max(0, $likes - 1);
  update_post_meta($id, '_likes', $likes);

  wp_send_json_success(['likes' => $likes]);
}

add_action('wp_ajax_emlk_load', 'emlk_load_more');
add_action('wp_ajax_nopriv_emlk_load', 'emlk_load_more');
function emlk_load_more(): void
{
  check_ajax_referer('emlk', 'nonce');

  $page = isset($_POST['page']) ? max(2, absint($_POST['page'])) : 2;

  $contextRaw = isset($_POST['context']) ? wp_unslash((string) $_POST['context']) : '';
  $context = json_decode($contextRaw, true);
  if (!is_array($context)) {
    $context = [];
  }

  $allowed = [
    'cat' => 'absint',
    'tag_id' => 'absint',
    'author' => 'absint',
    's' => 'sanitize_text_field',
  ];

  $ctx = [];
  foreach ($allowed as $key => $sanitizer) {
    if (!array_key_exists($key, $context)) {
      continue;
    }

    $ctx[$key] = $sanitizer($context[$key]);
  }

  $args = array_merge(
    [
      'post_type' => 'post',
      'posts_per_page' => max(1, (int) get_option('posts_per_page')),
      'paged' => $page,
      'ignore_sticky_posts' => true,
    ],
    $ctx
  );

  $q = new WP_Query($args);

  ob_start();
  if ($q->have_posts()) {
    while ($q->have_posts()) {
      $q->the_post();
      get_template_part('template-parts/content', 'feed');
    }
    wp_reset_postdata();
  }

  wp_send_json_success([
    'html' => ob_get_clean(),
    'more' => $q->max_num_pages > $page,
    'next' => $page + 1,
  ]);
}

add_action('init', function () {
  remove_action('wp_head', 'print_emoji_detection_script', 7);
  remove_action('wp_print_styles', 'print_emoji_styles');
  remove_action('wp_head', 'wp_generator');
});

add_filter('excerpt_length', function () {
  return 22;
}, 999);

add_filter('jpeg_quality', function () {
  return 82;
});
