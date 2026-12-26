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
      <?php if (is_page(['about', 'about-us'])) : ?>
        <!-- Redesigned Top Section: Our Origin & Mission + Communities We Serve -->
        <div class="about-cards-2">
          <article class="about-feature-card">
            <span class="eyebrow">Established 29th May 2010</span>
            <h2>Our Origin &amp; Mission</h2>
            <p><strong>Wakirike Development Coalition (WDC)</strong> was established in Maryland, USA on 29th May 2010 as a worldwide, apolitical and non-partisan development organisation united by a shared commitment to community advancement.</p>
            <blockquote class="about-mission-box">
              &ldquo;To lift our people out of poverty on the road to prosperity one family at a time.&rdquo;
            </blockquote>
            <div class="about-pill-list">
              <span class="about-pill">Apolitical &amp; Non-Partisan</span>
              <span class="about-pill">Founded 2010</span>
              <span class="about-pill about-pill--emerald">Community-Led</span>
            </div>
          </article>

          <article class="about-feature-card about-feature-card--emerald">
            <span class="eyebrow">Home &amp; Diaspora</span>
            <h2>Communities We Serve</h2>
            <p>Rooted in the heritage and resilience of the Wakirike nation (<em>...ama ibi gose</em>), the coalition connects diaspora chapters and home-based teams across <strong>Okrika</strong>, <strong>Ogu/Bolo</strong>, and <strong>Port Harcourt</strong> Local Government Areas of Rivers State, Nigeria.</p>
            <p>Through collaborative programmes, transparent governance, and partnerships across continents, WDC channels skills, scholarships, healthcare support, and unity initiatives directly to families at home and abroad.</p>
            <div class="about-pill-list">
              <span class="about-pill about-pill--emerald">Okrika LGA</span>
              <span class="about-pill about-pill--emerald">Ogu/Bolo LGA</span>
              <span class="about-pill about-pill--emerald">Port Harcourt LGA</span>
              <span class="about-pill">USA &amp; UK Chapters</span>
              <span class="about-pill">Global Diaspora</span>
            </div>
          </article>
        </div>

        <!-- Redesigned Our Core Pillars (4-Column Grid) -->
        <div class="about-pillars-wrap">
          <div class="section-header">
            <span class="eyebrow">Strategic Focus</span>
            <h2>Our Core Pillars</h2>
            <p>Four foundational commitments guiding every Wakirike Development Coalition programme and community partnership.</p>
          </div>
          <div class="about-pillars-grid">
            <article class="pillar-card">
              <span class="pillar-num">01</span>
              <h3>Youth Skills Acquisition</h3>
              <p>Equipping young people with vocational, technical, and enterprise skills for sustainable livelihoods and self-reliance.</p>
            </article>
            <article class="pillar-card">
              <span class="pillar-num">02</span>
              <h3>OBLWETFL Scholarships</h3>
              <p>Supporting academic excellence and expanding higher-education access through the Wakirike Education Trust Fund.</p>
            </article>
            <article class="pillar-card">
              <span class="pillar-num">03</span>
              <h3>Maternal &amp; Child Health</h3>
              <p>Strengthening community maternity care, primary healthcare outreach, and essential wellbeing for mothers and children.</p>
            </article>
            <article class="pillar-card">
              <span class="pillar-num">04</span>
              <h3>Culture, Peace &amp; Unity</h3>
              <p>Preserving Wakirike heritage and fostering harmony through the Wakirike Unity Concert and Development Summits.</p>
            </article>
          </div>
        </div>

        <?php
        $about_bios = function_exists('wdc_get_about_bios') ? wdc_get_about_bios() : [];
        if (!empty($about_bios)) :
            ?>
            <div style="margin-top:3.5rem; padding-top:3rem; border-top:1px solid var(--wdc-border);">
              <div class="section-header">
                <span class="eyebrow">Leadership &amp; People</span>
                <h2>Coalition Leadership &amp; Bios</h2>
                <p>Meet the trustees, executives, and coalition leaders driving Wakirike Development Coalition forward.</p>
              </div>
              <div class="card-grid-3">
                <?php foreach ($about_bios as $idx => $person) : ?>
                  <article class="card">
                    <?php if (!empty($person['photo'])) : ?>
                      <div class="card-media" style="aspect-ratio:4/3;">
                        <img src="<?php echo esc_url(wdc_fast_image_url($person['photo'], 'medium_large')); ?>" alt="<?php echo esc_attr($person['name']); ?>" style="object-position:top center;" decoding="async" loading="<?php echo $idx < 3 ? 'eager' : 'lazy'; ?>">
                        <?php if (!empty($person['role'])) : ?>
                          <span class="card-tag"><?php echo esc_html($person['role']); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <div class="card-body">
                      <h3><?php echo esc_html($person['name']); ?></h3>
                      <?php if (!empty($person['role']) && empty($person['photo'])) : ?>
                        <span class="eyebrow" style="margin-bottom:0.5rem;"><?php echo esc_html($person['role']); ?></span>
                      <?php endif; ?>
                      <p style="white-space:pre-line;"><?php echo esc_html($person['bio']); ?></p>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
        <?php endif; ?>

        <?php
        $community_bios = function_exists('wdc_get_community_leaders_bios') ? wdc_get_community_leaders_bios() : [];
        if (!empty($community_bios)) :
            ?>
            <div style="margin-top:3.5rem; padding-top:3rem; border-top:1px solid var(--wdc-border);">
              <div class="section-header">
                <span class="eyebrow">Home &amp; Diaspora</span>
                <h2>Community Leaders &amp; Bios (Home &amp; Diaspora)</h2>
                <p>Meet the respected community leaders representing Wakirike chapters and communities at home in Rivers State and across the global diaspora.</p>
              </div>
              <div class="card-grid-3">
                <?php foreach ($community_bios as $person) : ?>
                  <article class="card">
                    <?php if (!empty($person['photo'])) : ?>
                      <div class="card-media" style="aspect-ratio:4/3;">
                        <img src="<?php echo esc_url(wdc_fast_image_url($person['photo'], 'medium_large')); ?>" alt="<?php echo esc_attr($person['name']); ?>" style="object-position:top center;" decoding="async" loading="lazy">
                        <?php if (!empty($person['role'])) : ?>
                          <span class="card-tag"><?php echo esc_html($person['role']); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <div class="card-body">
                      <h3><?php echo esc_html($person['name']); ?></h3>
                      <?php if (!empty($person['role']) && empty($person['photo'])) : ?>
                        <span class="eyebrow" style="margin-bottom:0.5rem;"><?php echo esc_html($person['role']); ?></span>
                      <?php endif; ?>
                      <p style="white-space:pre-line;"><?php echo esc_html($person['bio']); ?></p>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
        <?php endif; ?>

        <?php
        $digital_bios = function_exists('wdc_get_digital_leaders_bios') ? wdc_get_digital_leaders_bios() : [];
        if (!empty($digital_bios)) :
            ?>
            <div style="margin-top:3.5rem; padding-top:3rem; border-top:1px solid var(--wdc-border);">
              <div class="section-header">
                <span class="eyebrow">Wakirike Digital</span>
                <h2>Wakirike Digital Leaders &amp; Bios</h2>
                <p>Meet the innovators and leaders powering Wakirike Online Radio, the Wakirike Language App, and the Wakirike Digital Platform.</p>
              </div>
              <div class="card-grid-3">
                <?php foreach ($digital_bios as $person) : ?>
                  <article class="card">
                    <?php if (!empty($person['photo'])) : ?>
                      <div class="card-media" style="aspect-ratio:4/3;">
                        <img src="<?php echo esc_url(wdc_fast_image_url($person['photo'], 'medium_large')); ?>" alt="<?php echo esc_attr($person['name']); ?>" style="object-position:top center;" decoding="async" loading="lazy">
                        <?php if (!empty($person['role'])) : ?>
                          <span class="card-tag"><?php echo esc_html($person['role']); ?></span>
                        <?php endif; ?>
                      </div>
                    <?php endif; ?>
                    <div class="card-body">
                      <h3><?php echo esc_html($person['name']); ?></h3>
                      <?php if (!empty($person['role']) && empty($person['photo'])) : ?>
                        <span class="eyebrow" style="margin-bottom:0.5rem;"><?php echo esc_html($person['role']); ?></span>
                      <?php endif; ?>
                      <p style="white-space:pre-line;"><?php echo esc_html($person['bio']); ?></p>
                    </div>
                  </article>
                <?php endforeach; ?>
              </div>
            </div>
        <?php endif; ?>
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
