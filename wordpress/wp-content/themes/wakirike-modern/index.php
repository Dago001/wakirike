<?php
/**
 * Main Index / News Listing Template
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Newsroom</span>
    <h1><?php echo is_home() && !is_front_page() ? esc_html(single_post_title('', false)) : 'News &amp; Announcements'; ?></h1>
    <p>Press releases, community briefings, and milestone updates from Wakirike Development Coalition.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (have_posts()) : ?>
      <div class="card-grid-3">
        <?php while (have_posts()) : the_post(); ?>
          <article class="card">
            <div class="card-media">
              <img src="<?php echo wdc_get_post_image(get_the_ID(), 'medium_large'); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" decoding="async" loading="lazy">
            </div>
            <div class="card-body">
              <span class="eyebrow" style="margin-bottom:0.45rem;"><?php echo esc_html(get_the_date()); ?></span>
              <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
              <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 28)); ?></p>
              <a class="card-link" href="<?php the_permalink(); ?>">Read Full Story &rarr;</a>
            </div>
          </article>
        <?php endwhile; ?>
      </div>

      <div style="margin-top:2.5rem;">
        <?php the_posts_pagination(['mid_size' => 2]); ?>
      </div>
    <?php else : ?>
      <p>No posts found yet.</p>
    <?php endif; ?>
  </div>
</section>

<?php
get_footer();
