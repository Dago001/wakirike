<?php
/**
 * Reports & Publications Page Template (slug: reports)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$publications = wdc_get_publications();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Transparency &amp; Records</span>
    <h1>Annual Reports &amp; Publications</h1>
    <p>Access official Wakirike Development Coalition annual reports, financial statements, summit proceedings, convention briefs, and press releases.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid-3">
      <?php foreach ($publications as $doc) : ?>
        <div class="report-card">
          <div class="report-icon">PDF</div>
          <div class="report-info">
            <h3><?php echo esc_html($doc['title']); ?></h3>
            <div class="report-meta"><?php echo esc_html($doc['type']); ?> &bull; <?php echo esc_html($doc['year']); ?></div>
            <a class="card-link" href="<?php echo esc_url($doc['url']); ?>" target="_blank" rel="noopener">Open / Download PDF &darr;</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php
get_footer();
