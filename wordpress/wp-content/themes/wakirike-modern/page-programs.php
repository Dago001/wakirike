<?php
/**
 * Programs Page Template (slug: programs)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$programs = wdc_get_programs();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Community Impact</span>
    <h1>Flagship Programs</h1>
    <p>Practical, measurable initiatives advancing youth empowerment, healthcare, education, and unity across Wakirike communities.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid-3">
      <?php foreach ($programs as $program) : ?>
        <article class="card">
          <div class="card-media">
            <img src="<?php echo esc_url(wdc_fast_image_url($program['image'], 'medium_large')); ?>" alt="<?php echo esc_attr($program['title']); ?>" decoding="async" loading="lazy">
            <span class="card-tag"><?php echo esc_html($program['category']); ?></span>
          </div>
          <div class="card-body">
            <h3><?php echo esc_html($program['title']); ?></h3>
            <p><?php echo esc_html($program['summary']); ?></p>
            <a class="card-link" href="<?php echo esc_url(add_query_arg('program', $program['title'], home_url('/donate/'))); ?>">Support This Program &rarr;</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner">
      <div>
        <h2>Want to Sponsor a Youth Trainee or Scholar?</h2>
        <p>Every contribution goes directly toward tools, scholarships, and community health outreach.</p>
      </div>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/donate/')); ?>">Donate Now</a>
        <a class="btn btn-outline-light" href="<?php echo esc_url(home_url('/reports/')); ?>">View Financial Reports</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
