<?php
/**
 * Single Post Template
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
?>

<?php while (have_posts()) : the_post(); ?>
  <section class="page-hero">
    <div class="container">
      <span class="eyebrow" style="color:#8bf5b8;"><?php echo esc_html(get_the_date()); ?></span>
      <h1><?php the_title(); ?></h1>
      <p>Published by Wakirike Development Coalition</p>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="about-image-wrap" style="max-width:780px; margin-bottom:2rem;">
        <img src="<?php echo wdc_get_post_image(get_the_ID()); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
      </div>
      <article class="prose">
        <?php the_content(); ?>
      </article>

      <div style="margin-top:2.5rem; padding-top:1.5rem; border-top:1px solid var(--wdc-border);">
        <a class="btn btn-outline" href="<?php echo esc_url(home_url('/news/')); ?>">&larr; Back to All News</a>
      </div>
    </div>
  </section>
<?php endwhile; ?>

<?php
get_footer();
