<?php
/**
 * Front Page Template
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();

$programs          = wdc_get_programs();
$all_gallery       = wdc_get_gallery_items();
$total_photos      = count($all_gallery);
$publications      = array_slice(wdc_get_publications(), 0, 6);
$wdc_youtube_url    = get_theme_mod('wdc_youtube_url', 'https://www.youtube.com/@jebjerism');
$wdc_youtube_label  = get_theme_mod('wdc_youtube_label', 'Wàkìrìkè Sè Media');
$wdc_yt_vid         = trim((string) get_theme_mod('wdc_youtube_video_id', 's0E-nyjz_Os'));
$wdc_member_url     = get_theme_mod('wdc_member_url', 'https://forms.gle/VEnx889mBvhUKTTP7');
$wdc_employment_url = get_theme_mod('wdc_employment_url', 'https://docs.google.com/forms/d/e/1FAIpQLScXYd-0tmsPA2mvJpz8bzobwTyjjkoXaH_yFMNzeWuRZq3izQ/viewform');

// Pick 12 balanced photos across categories for the Home preview
$gallery = [];
$per_cat_seen = [];
foreach ($all_gallery as $item) {
    $c = $item['cat'];
    $per_cat_seen[$c] = ($per_cat_seen[$c] ?? 0) + 1;
    if ($per_cat_seen[$c] <= 2) {
        $gallery[] = $item;
    }
    if (count($gallery) >= 12) {
        break;
    }
}
?>

<?php
$hero_slides = [
    ['img' => wdc_asset('images/hero-unity-concert.jpg'),  'title' => 'Wakirike Unity Concert of 1,000 Voices'],
    ['img' => wdc_asset('images/program-skills.jpg'),      'title' => 'Youth Skills Acquisition Project'],
    ['img' => wdc_asset('images/program-summit.jpg'),      'title' => 'Wakirike Development Summit'],
    ['img' => wdc_asset('images/program-maternity.jpg'),   'title' => 'Maternal & Child Health Support'],
    ['img' => wdc_asset('images/program-scholarship.jpg'), 'title' => 'OBLWETFL Scholarship Program'],
];
?>
<section class="hero hero-cinematic" data-hero-slider>
  <div class="hero-bg-slides" aria-hidden="true">
    <?php foreach ($hero_slides as $idx => $slide) : ?>
      <div
        class="hero-bg-slide<?php echo $idx === 0 ? ' is-active' : ''; ?>"
        data-hero-slide="<?php echo esc_attr((string) $idx); ?>"
        data-slide-title="<?php echo esc_attr($slide['title']); ?>"
        style="background-image:url('<?php echo esc_url($slide['img']); ?>');"
      ></div>
    <?php endforeach; ?>
    <div class="hero-bg-overlay"></div>
  </div>

  <div class="container hero-cinematic-inner">
    <div class="hero-cinematic-copy">
      <span class="hero-motto">
        <span class="hero-motto-org">Wakirike Development Coalition</span>
        <span class="hero-motto-sep" aria-hidden="true">&bull;</span>
        <span class="hero-motto-tag">...ama ibi gose</span>
      </span>
      <h1>Lifting Our People Out of Poverty, One Family at a Time.</h1>
      <p class="hero-lead">
        Founded in May 2010 as a worldwide, apolitical coalition uniting Wakirike communities across Okrika, Ogu/Bolo, Port Harcourt, and the global diaspora around youth skills, education, healthcare, and unity.
      </p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/programs/')); ?>">Explore Our Programs</a>
        <a class="btn btn-outline-light" href="<?php echo esc_url(home_url('/reports/')); ?>">Read Annual Reports</a>
      </div>
    </div>

    <div class="hero-slider-bar">
      <span class="hero-slide-caption" data-hero-caption>Now showing: <?php echo esc_html($hero_slides[0]['title']); ?></span>
      <div class="hero-slider-dots" role="tablist" aria-label="Hero showcase slides">
        <?php foreach ($hero_slides as $idx => $slide) : ?>
          <button
            type="button"
            class="hero-dot<?php echo $idx === 0 ? ' is-active' : ''; ?>"
            data-hero-dot="<?php echo esc_attr((string) $idx); ?>"
            aria-label="Show slide <?php echo esc_attr((string) ($idx + 1)); ?>: <?php echo esc_attr($slide['title']); ?>"
          ></button>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="impact-strip" aria-label="Coalition Highlights">
  <div class="container">
    <div class="impact-grid">
      <div class="impact-item">
        <div class="impact-value">2010</div>
        <div class="impact-label">Established in Maryland, USA on 29th May 2010</div>
      </div>
      <div class="impact-item">
        <div class="impact-value">3 LGAs+</div>
        <div class="impact-label">Serving Okrika, Ogu/Bolo, Port Harcourt &amp; Diaspora</div>
      </div>
      <div class="impact-item">
        <div class="impact-value">6+ Pillars</div>
        <div class="impact-label">Youth Skills, Scholarships, Health, Safety &amp; Unity</div>
      </div>
      <div class="impact-item">
        <div class="impact-value">100%</div>
        <div class="impact-label">Apolitical, Transparent &amp; Community-Led</div>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container about-grid">
    <div class="about-image-wrap">
      <img src="<?php echo wdc_asset('images/about-secretariat.jpg'); ?>" alt="Wakirike Development Coalition Secretariat Handover">
    </div>
    <div>
      <span class="eyebrow">Who We Are</span>
      <h2>A Global Coalition Rooted in Wakirike Heritage</h2>
      <p>
        Wakirike Development Coalition (WDC) brings together sons, daughters, and friends of the Wakirike nation — at home in Rivers State and across the diaspora — to drive practical, measurable socio-economic development.
      </p>
      <blockquote class="mission-quote">
        &ldquo;A worldwide, apolitical organisation with a mission to lift our people out of poverty on the road to prosperity one family at a time.&rdquo;
      </blockquote>
      <p>
        From our flagship Youth Skills Acquisition Project and OBLWETFL Scholarships to maternal health support and the 1,000-voice Wakirike Unity Concert, every initiative is built for lasting community impact.
      </p>
      <a class="btn btn-indigo" href="<?php echo esc_url(home_url('/about/')); ?>">Learn More About WDC</a>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">Our Work</span>
        <h2>Flagship Community Programs</h2>
        <p>Targeted initiatives empowering youth, supporting mothers, advancing education, and fostering lasting unity.</p>
      </div>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/programs/')); ?>">View All Programs</a>
    </div>

    <div class="card-grid-3">
      <?php foreach ($programs as $program) : ?>
        <article class="card">
          <div class="card-media">
            <img src="<?php echo esc_url($program['image']); ?>" alt="<?php echo esc_attr($program['title']); ?>" loading="lazy">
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

<section class="section">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">Impact in Pictures</span>
        <h2>Community Photo Gallery</h2>
        <p>Moments from our summits, skills workshops, maternity outreaches, scholarships, and unity concerts.</p>
      </div>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/gallery/')); ?>">Open Full Gallery (<?php echo esc_html((string) $total_photos); ?> Photos)</a>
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

<section class="section" style="padding-top:0;">
  <div class="container">
    <div class="youtube-showcase">
      <div>
        <span class="eyebrow" style="color:#ff8a8a;">Wakirike Video Archive &amp; Broadcasts</span>
        <h2>Watch Wakirike on YouTube</h2>
        <p>
          Explore full recordings of the <strong>Wakirike Unity Concert</strong>, <strong>Wàkìrìkè Sè Internet Radio</strong> broadcasts (<em>OTOKUPAKASAM</em>), community interviews, cultural showcases, and coalition updates on our official YouTube channel.
        </p>
        <div class="youtube-topics">
          <span>Unity Concert</span>
          <span>OTOKUPAKASAM Broadcasts</span>
          <span>Community Interviews</span>
          <span>Wakirike Culture</span>
        </div>
        <div class="hero-actions">
          <a class="btn btn-youtube" href="<?php echo esc_url($wdc_youtube_url); ?>" target="_blank" rel="noopener">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.5 12 3.5 12 3.5s-7.5 0-9.4.6A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.6 9.4.6 9.4.6s7.5 0 9.4-.6a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
            Visit <?php echo esc_html($wdc_youtube_label); ?>
          </a>
          <a class="btn btn-outline-light" href="<?php echo esc_url(home_url('/media/')); ?>">Live Radio &amp; All Videos</a>
        </div>
      </div>

      <div>
        <?php if ($wdc_yt_vid !== '') : ?>
          <div class="youtube-iframe-wrap">
            <iframe
              src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr($wdc_yt_vid); ?>"
              title="Wakirike Development Coalition Video"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen
              loading="lazy"
            ></iframe>
          </div>
        <?php else : ?>
          <a class="youtube-preview-card" href="<?php echo esc_url($wdc_youtube_url); ?>" target="_blank" rel="noopener" aria-label="Watch Wakirike Development Coalition on YouTube">
            <img src="<?php echo wdc_asset('images/hero-unity-concert.jpg'); ?>" alt="Watch Wakirike Development Coalition on YouTube" loading="lazy">
            <span class="youtube-play-badge">
              <span class="youtube-play-circle">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg>
              </span>
            </span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">Accountability &amp; Archives</span>
        <h2>Annual Reports &amp; Publications</h2>
        <p>Download official WDC financial reports, summit proceedings, convention briefs, and newsletters.</p>
      </div>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/reports/')); ?>">All 9 Publications</a>
    </div>

    <div class="card-grid-3">
      <?php foreach ($publications as $doc) : ?>
        <div class="report-card">
          <div class="report-icon">PDF</div>
          <div class="report-info">
            <h3><?php echo esc_html($doc['title']); ?></h3>
            <div class="report-meta"><?php echo esc_html($doc['type']); ?> &bull; <?php echo esc_html($doc['year']); ?></div>
            <a class="card-link" href="<?php echo esc_url($doc['url']); ?>" target="_blank" rel="noopener">Download PDF &darr;</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-header-row">
      <div class="section-header">
        <span class="eyebrow">Newsroom</span>
        <h2>Latest News &amp; Announcements</h2>
        <p>Updates from the Board of Trustees, community chapters, and project teams.</p>
      </div>
      <a class="btn btn-outline" href="<?php echo esc_url(home_url('/news/')); ?>">All News</a>
    </div>

    <div class="card-grid-3">
      <?php
      $recent_posts = new WP_Query([
          'post_type'      => 'post',
          'posts_per_page' => 3,
          'post_status'    => 'publish',
      ]);

      if ($recent_posts->have_posts()) :
          while ($recent_posts->have_posts()) :
              $recent_posts->the_post();
              ?>
              <article class="card">
                <div class="card-media">
                  <img src="<?php echo wdc_get_post_image(get_the_ID()); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" loading="lazy">
                </div>
                <div class="card-body">
                  <span class="eyebrow" style="margin-bottom:0.45rem;"><?php echo esc_html(get_the_date()); ?></span>
                  <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                  <p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
                  <a class="card-link" href="<?php the_permalink(); ?>">Read Article &rarr;</a>
                </div>
              </article>
              <?php
          endwhile;
          wp_reset_postdata();
      else :
          ?>
          <p>No announcements published yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section" style="padding-top:1rem;">
  <div class="container">
    <div class="cta-banner">
      <div>
        <h2>Partner With Wakirike Development Coalition</h2>
        <p>Your support powers youth skills acquisition, scholarships, and maternal health across Wakirike communities.</p>
      </div>
      <div class="hero-actions">
        <a class="btn btn-primary" href="<?php echo esc_url(home_url('/donate/')); ?>">Make a Donation</a>
        <a class="btn btn-outline-light" href="<?php echo esc_url($wdc_member_url); ?>" target="_blank" rel="noopener">Become a Member</a>
        <a class="btn btn-outline-light" href="<?php echo esc_url($wdc_employment_url); ?>" target="_blank" rel="noopener">Employment Database</a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
