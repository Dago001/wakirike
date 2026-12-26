<?php
/**
 * Media Hub Template (slug: media) — Internet Radio, YouTube Videos & Language Class
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$wdc_youtube_url = get_theme_mod('wdc_youtube_url', 'https://www.youtube.com/@jebjerism');
$videos = [
    ['id' => 's0E-nyjz_Os', 'title' => 'Wakirike Unity Concert — Rehearsals Highlight', 'tag' => 'Rehearsals'],
    ['id' => 'bt9BfqGIDHo', 'title' => 'Wakirike Unity Concert — D-Day LIVE Cast (Part 1)', 'tag' => 'Live Cast'],
    ['id' => 'Su9o6J5t7TY', 'title' => 'Wakirike Unity Concert — D-Day LIVE Cast (Part 2)', 'tag' => 'Live Cast'],
    ['id' => 'i7ckikMHSI8', 'title' => 'More Rehearsals — 1,000-Voice Choir', 'tag' => 'Choir'],
];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Broadcasts, Video &amp; Culture</span>
    <h1>Wakirike Media Hub</h1>
    <p>Listen to Wàkìrìkè Sè Internet Radio live, watch Wakirike Unity Concert recordings, and learn the Wakirike language with our YouTube video classes.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="youtube-showcase" style="margin-bottom:3.5rem; grid-template-columns:1fr;">
      <div>
        <span class="eyebrow" style="color:#8bf5b8;">Live Community Broadcast</span>
        <h2>Wàkìrìkè Sè Internet Radio</h2>
        <p style="max-width:68ch;">
          Our community internet radio station broadcasts cultural programs, <em>OTOKUPAKASAM</em>, gospel &amp; Wakirike folklore music, and coalition updates to Wakirike sons and daughters worldwide.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="https://radio.wakirike.org/" target="_blank" rel="noopener">Open radio.wakirike.org &rarr;</a>
          <a class="btn btn-youtube" href="<?php echo esc_url($wdc_youtube_url); ?>" target="_blank" rel="noopener">Visit YouTube Channel</a>
        </div>
      </div>
      <?php if (false) : /* Embedded Radiojar player temporarily disabled */ ?>
      <div style="background:#ffffff; border-radius:16px; padding:1rem; box-shadow:var(--wdc-shadow-md);">
        <iframe
          src="https://www.radiojar.com/widget/radio/6hhdy72qvzzuv/player/?trackinfo&show_now"
          title="Wàkìrìkè Sè Internet Radio Live Player"
          style="width:100%; height:220px; border:0; border-radius:10px;"
          loading="lazy"
        ></iframe>
      </div>
      <?php endif; ?>
    </div>

    <div class="section-header">
      <span class="eyebrow">YouTube Recordings</span>
      <h2>Wakirike Unity Concert Videos</h2>
      <p>Official video clips and live casts from the Wakirike Unity Concert of 1,000 Voices.</p>
    </div>

    <div class="card-grid-2" style="margin-bottom:3.5rem;">
      <?php foreach ($videos as $vid) : ?>
        <div class="card">
          <div class="youtube-iframe-wrap" style="border-radius:0; border:none;">
            <iframe
              src="https://www.youtube-nocookie.com/embed/<?php echo esc_attr($vid['id']); ?>"
              title="<?php echo esc_attr($vid['title']); ?>"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
              allowfullscreen
              loading="lazy"
            ></iframe>
          </div>
          <div class="card-body">
            <span class="eyebrow" style="margin-bottom:0.35rem;"><?php echo esc_html($vid['tag']); ?></span>
            <h3 style="margin-bottom:0;"><?php echo esc_html($vid['title']); ?></h3>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="section-header">
      <span class="eyebrow">Cultural Preservation</span>
      <h2>Wakirike Language Class for Beginners</h2>
      <p>Learn to speak and preserve the Wakirike language through our official YouTube video series.</p>
    </div>

    <div class="card" style="overflow:hidden;">
      <div class="youtube-iframe-wrap" style="border-radius:0; border:none; max-height:480px;">
        <iframe
          src="https://www.youtube-nocookie.com/embed/videoseries?list=PLE121yz3KfRlAVaUY-ElYCgVVtXS-sXlW"
          title="Wakirike Language Class for Beginners Playlist"
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowfullscreen
          loading="lazy"
        ></iframe>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
