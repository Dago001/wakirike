<?php
/**
 * Standard Page Template
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
?>

<?php while (have_posts()) : the_post(); ?>
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow" style="color:#8bf5b8;">Wakirike Development Coalition</span>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt()) : ?>
        <p><?php echo esc_html(get_the_excerpt()); ?></p>
      <?php endif; ?>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <?php if (is_page('about')) : ?>
        <div class="about-grid" style="margin-bottom:2.5rem; align-items:start;">
          <div class="prose">
            <?php the_content(); ?>
          </div>
          <div style="display:grid; gap:1rem;">
            <div class="about-image-wrap">
              <img src="<?php echo wdc_asset('images/about-secretariat.jpg'); ?>" alt="Wakirike Development Coalition Secretariat Handover">
            </div>
            <div class="about-image-wrap">
              <img src="<?php echo wdc_asset('images/gallery-leadership-1.jpg'); ?>" alt="Wakirike Coalition Leadership Engagement">
            </div>
          </div>
        </div>
      <?php else : ?>
        <div class="prose">
          <?php the_content(); ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php endwhile; ?>

<?php
get_footer();
