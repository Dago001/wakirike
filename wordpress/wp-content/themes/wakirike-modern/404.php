<?php
/**
 * 404 Not Found Template
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Error 404</span>
    <h1>Page Not Found</h1>
    <p>The page you requested may have moved during our site upgrade.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <p>Use the links below to explore Wakirike Development Coalition:</p>
    <div class="hero-actions" style="margin-top:1.25rem;">
      <a class="btn btn-indigo" href="<?php echo esc_url(home_url('/')); ?>">Return Home</a>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/programs/')); ?>">View Programs</a>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/reports/')); ?>">Annual Reports</a>
    </div>
  </div>
</section>

<?php
get_footer();
