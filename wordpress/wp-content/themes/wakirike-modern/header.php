<?php
/**
 * Site Header
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$wdc_phones       = get_theme_mod('wdc_phones', '+2348032979445 (Nigeria) | +447917042487 (UK) | +14109390377 (USA)');
$wdc_email        = get_theme_mod('wdc_email', 'info@wakirike.org');
$wdc_facebook_url = get_theme_mod('wdc_facebook_url', 'https://www.facebook.com/Wakirike-Development-Coalition-Inc-135534796506758/');
$wdc_twitter_url  = get_theme_mod('wdc_twitter_url', 'https://twitter.com/WakirikeCoalitn');
$wdc_youtube_url  = get_theme_mod('wdc_youtube_url', 'https://www.youtube.com/@jebjerism');
$wdc_member_url   = get_theme_mod('wdc_member_url', 'https://forms.gle/VEnx889mBvhUKTTP7');
$wdc_donate_url   = get_theme_mod('wdc_donate_url', '');
$donate_href      = $wdc_donate_url !== '' ? $wdc_donate_url : home_url('/donate/');
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Wakirike Breathing Logo Page Transition Loader -->
<div id="wdc-page-loader" class="wdc-page-loader is-visible" data-wdc-page-loader role="status" aria-live="polite" aria-label="Loading Wakirike Development Coalition">
  <div class="wdc-page-loader-inner">
    <img class="wdc-page-loader-logo" src="<?php echo wdc_asset('images/logo-wakirike.png'); ?>" alt="Wakirike Development Coalition" width="240" height="84" decoding="sync">
    <span class="wdc-page-loader-bar" aria-hidden="true"><span></span></span>
  </div>
</div>

<div class="top-bar">
  <div class="container top-bar-inner">
    <span>Call us: <?php echo esc_html($wdc_phones); ?> &nbsp;|&nbsp; Mail us: <a href="mailto:<?php echo esc_attr($wdc_email); ?>"><?php echo esc_html($wdc_email); ?></a></span>
    <div class="top-bar-meta">
      <?php if ($wdc_facebook_url !== '') : ?>
        <a href="<?php echo esc_url($wdc_facebook_url); ?>" target="_blank" rel="noopener">Facebook</a>
      <?php endif; ?>
      <?php if ($wdc_twitter_url !== '') : ?>
        <a href="<?php echo esc_url($wdc_twitter_url); ?>" target="_blank" rel="noopener">Twitter / X</a>
      <?php endif; ?>
      <?php if ($wdc_youtube_url !== '') : ?>
        <a class="yt-link-pill" href="<?php echo esc_url($wdc_youtube_url); ?>" target="_blank" rel="noopener">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
          YouTube
        </a>
      <?php endif; ?>
      <a href="<?php echo esc_url(home_url('/become-a-member/')); ?>" style="color:#8bf5b8; font-weight:700;">Become a Member &rarr;</a>
    </div>
  </div>
</div>

<header class="site-header">
  <div class="container header-inner">
    <a class="site-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> Home">
      <?php if (has_custom_logo()) : ?>
        <?php the_custom_logo(); ?>
      <?php else : ?>
        <img src="<?php echo wdc_asset('images/logo-wakirike.png'); ?>" alt="Wakirike Development Coalition Logo">
      <?php endif; ?>
    </a>

    <button class="nav-toggle" type="button" data-nav-toggle aria-expanded="false" aria-controls="primary-navigation" aria-label="Toggle navigation menu">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="3" y1="6" x2="21" y2="6"></line>
        <line x1="3" y1="12" x2="21" y2="12"></line>
        <line x1="3" y1="18" x2="21" y2="18"></line>
      </svg>
    </button>

    <nav id="primary-navigation" class="primary-nav" data-primary-nav aria-label="Primary Navigation">
      <?php
      wp_nav_menu([
          'theme_location' => 'primary',
          'container'      => false,
          'fallback_cb'    => 'wdc_fallback_menu',
      ]);
      ?>
      <a class="btn btn-primary" href="<?php echo esc_url($donate_href); ?>">Donate</a>
    </nav>
  </div>
</header>
<main id="main-content">
