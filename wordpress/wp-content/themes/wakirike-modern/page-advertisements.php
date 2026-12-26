<?php
/**
 * Advertisement & Upcoming Events Hub Template (slug: advertisements)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();

$type_labels = [
    'event'     => 'Upcoming Event',
    'business'  => 'Business Advert',
    'sponsored' => 'Sponsored Promotion',
    'notice'    => 'Community Notice',
];

$adverts_q = new WP_Query([
    'post_type'      => 'wdc_advert',
    'post_status'    => 'publish',
    'posts_per_page' => 60,
    'meta_key'       => '_wdc_ad_featured',
    'orderby'        => ['meta_value' => 'DESC', 'date' => 'DESC'],
]);

$items = [];
$counts = ['all' => 0, 'event' => 0, 'business' => 0, 'sponsored' => 0, 'notice' => 0];
if ($adverts_q->have_posts()) {
    while ($adverts_q->have_posts()) {
        $adverts_q->the_post();
        $id   = get_the_ID();
        $type = (string) get_post_meta($id, '_wdc_ad_type', true) ?: 'event';
        if (!isset($type_labels[$type])) {
            $type = 'event';
        }
        $counts['all']++;
        $counts[$type]++;
        $items[] = [
            'title'    => get_the_title(),
            'content'  => wp_strip_all_tags(get_the_content()),
            'thumb'    => has_post_thumbnail($id) ? (string) (get_the_post_thumbnail_url($id, 'medium_large') ?: get_the_post_thumbnail_url($id, 'large')) : '',
            'image'    => has_post_thumbnail($id) ? (string) get_the_post_thumbnail_url($id, 'large') : '',
            'type'     => $type,
            'label'    => $type_labels[$type],
            'date'     => (string) get_post_meta($id, '_wdc_ad_date', true),
            'venue'    => (string) get_post_meta($id, '_wdc_ad_venue', true),
            'contact'  => (string) get_post_meta($id, '_wdc_ad_contact', true),
            'cta_lbl'  => (string) get_post_meta($id, '_wdc_ad_cta_label', true),
            'cta_url'  => (string) get_post_meta($id, '_wdc_ad_cta_url', true),
            'featured' => (string) get_post_meta($id, '_wdc_ad_featured', true) === '1',
        ];
    }
    wp_reset_postdata();
}
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Adverts, Flyers &amp; Upcoming Events</span>
    <h1>Wakirike Advertisements &amp; Upcoming Events</h1>
    <p>Discover upcoming Wakirike community events, partner promotions, business listings, and official coalition announcements across Rivers State and the global diaspora.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <?php if (!empty($items)) : ?>
      <div class="filter-bar" role="group" aria-label="Filter adverts and events">
        <button type="button" class="filter-btn is-active" data-filter-btn="all" aria-pressed="true">All (<?php echo esc_html((string) $counts['all']); ?>)</button>
        <?php foreach ($type_labels as $slug => $lbl) : ?>
          <?php if ($counts[$slug] === 0) { continue; } ?>
          <button type="button" class="filter-btn" data-filter-btn="<?php echo esc_attr($slug); ?>" aria-pressed="false">
            <?php echo esc_html($lbl); ?> (<?php echo esc_html((string) $counts[$slug]); ?>)
          </button>
        <?php endforeach; ?>
      </div>

      <div class="card-grid-3">
        <?php foreach ($items as $idx => $ad) : ?>
          <article class="card" data-filter-item data-cat="<?php echo esc_attr($ad['type']); ?>">
            <?php if ($ad['image'] !== '') : ?>
              <div class="card-media" data-gallery-item data-src="<?php echo esc_url($ad['image']); ?>" data-caption="<?php echo esc_attr($ad['title']); ?>" style="background:#100b2c; aspect-ratio:4/3; cursor:pointer;" title="Click flyer to enlarge">
                <img
                  src="<?php echo esc_url($ad['thumb']); ?>"
                  alt="<?php echo esc_attr($ad['title']); ?>"
                  style="object-fit:contain;"
                  decoding="async"
                  loading="<?php echo $idx < 3 ? 'eager' : 'lazy'; ?>"
                  <?php echo $idx < 3 ? 'fetchpriority="high"' : ''; ?>
                >
                <span class="card-tag"><?php echo esc_html($ad['featured'] ? '★ ' . $ad['label'] : $ad['label']); ?></span>
              </div>
            <?php endif; ?>
            <div class="card-body">
              <?php if ($ad['image'] === '') : ?>
                <span class="eyebrow" style="margin-bottom:0.4rem;"><?php echo esc_html($ad['label']); ?></span>
              <?php endif; ?>
              <h3><?php echo esc_html($ad['title']); ?></h3>
              <?php if ($ad['date'] !== '' || $ad['venue'] !== '') : ?>
                <div class="report-meta" style="margin-bottom:0.65rem; line-height:1.6;">
                  <?php if ($ad['date'] !== '') : ?><div><strong>Date:</strong> <?php echo esc_html($ad['date']); ?></div><?php endif; ?>
                  <?php if ($ad['venue'] !== '') : ?><div><strong>Venue:</strong> <?php echo esc_html($ad['venue']); ?></div><?php endif; ?>
                  <?php if ($ad['contact'] !== '') : ?><div><strong>Contact:</strong> <?php echo esc_html($ad['contact']); ?></div><?php endif; ?>
                </div>
              <?php elseif ($ad['contact'] !== '') : ?>
                <div class="report-meta" style="margin-bottom:0.65rem;"><strong>Contact:</strong> <?php echo esc_html($ad['contact']); ?></div>
              <?php endif; ?>
              <?php if ($ad['content'] !== '') : ?>
                <p><?php echo esc_html($ad['content']); ?></p>
              <?php endif; ?>
              <?php if ($ad['cta_lbl'] !== '' && $ad['cta_url'] !== '') : ?>
                <a class="btn btn-primary" style="align-self:flex-start; padding:0.6rem 1.15rem; font-size:0.86rem;" href="<?php echo esc_url($ad['cta_url']); ?>" target="_blank" rel="noopener noreferrer">
                  <?php echo esc_html($ad['cta_lbl']); ?> &rarr;
                </a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php else : ?>
      <div class="wdc-form" style="text-align:center; padding:3rem 1.5rem;">
        <span class="eyebrow">Coming Soon</span>
        <h2>Featured Adverts &amp; Upcoming Events Board</h2>
        <p style="color:var(--wdc-muted); max-width:56ch; margin:0 auto 1.5rem;">
          New community events, business adverts, and sponsored promotions will appear here as soon as they are published. Want to feature your brand or upcoming event on wakirike.org?
        </p>
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/advertise/')); ?>">Explore Sponsorship Packages &rarr;</a>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="cta-banner">
      <div>
        <h2>Promote Your Business or Upcoming Event</h2>
        <p>Reach Wakirike communities across Rivers State, Nigeria, the UK, USA, and Canada through our Bronze to Platinum sponsorship packages.</p>
      </div>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/advertise/')); ?>">View Sponsorship Packages</a>
        <a class="btn btn-outline-light" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact Ad Team</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
