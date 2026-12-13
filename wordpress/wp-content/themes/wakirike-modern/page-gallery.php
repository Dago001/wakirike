<?php
/**
 * Gallery Page Template (slug: gallery)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$gallery         = wdc_get_gallery_items();
$wdc_youtube_url = get_theme_mod('wdc_youtube_url', 'https://www.youtube.com/@jebjerism');
$counts          = ['all' => count($gallery)];
foreach ($gallery as $item) {
    $c = $item['cat'];
    $counts[$c] = ($counts[$c] ?? 0) + 1;
}

$filters = [
    'all'        => 'All Photos',
    'concert'    => 'Unity Concert',
    'summit'     => 'Development Summit',
    'skills'     => 'Youth Skills',
    'maternity'  => 'Maternity & Health',
    'education'  => 'Scholarships',
    'leadership' => 'Leadership & Secretariat',
    'community'  => 'Community & Safety',
];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Photo &amp; Video Archive</span>
    <h1>Community Photo Gallery (<?php echo esc_html((string) $counts['all']); ?> Photos)</h1>
    <p>Filter by program and click any photograph to inspect full-size highlights from Wakirike Development Coalition initiatives.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-bar" role="group" aria-label="Filter photos by category">
      <?php foreach ($filters as $slug => $label) : ?>
        <?php $cnt = $counts[$slug] ?? 0; ?>
        <?php if ($slug !== 'all' && $cnt === 0) { continue; } ?>
        <button
          type="button"
          class="filter-btn<?php echo $slug === 'all' ? ' is-active' : ''; ?>"
          data-filter-btn="<?php echo esc_attr($slug); ?>"
          aria-pressed="<?php echo $slug === 'all' ? 'true' : 'false'; ?>"
        >
          <?php echo esc_html($label); ?> (<?php echo esc_html((string) $cnt); ?>)
        </button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-grid">
      <?php foreach ($gallery as $item) : ?>
        <button
          type="button"
          class="gallery-item"
          data-gallery-item
          data-cat="<?php echo esc_attr($item['cat']); ?>"
          data-src="<?php echo esc_url($item['src']); ?>"
          data-caption="<?php echo esc_attr($item['caption']); ?>"
        >
          <img src="<?php echo esc_url($item['src']); ?>" alt="<?php echo esc_attr($item['caption']); ?>" loading="lazy">
          <span class="gallery-caption"><?php echo esc_html($item['caption']); ?></span>
        </button>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner">
      <div>
        <h2>Watch Wakirike Videos &amp; Broadcasts on YouTube</h2>
        <p>Catch full recordings of the Wakirike Unity Concert, community radio interviews, and coalition events.</p>
      </div>
      <div class="hero-actions">
        <a class="btn btn-youtube" href="<?php echo esc_url($wdc_youtube_url); ?>" target="_blank" rel="noopener">Open YouTube Channel &rarr;</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
