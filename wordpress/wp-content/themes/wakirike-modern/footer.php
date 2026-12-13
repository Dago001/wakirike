<?php
/**
 * Site Footer
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$wdc_motto          = get_theme_mod('wdc_motto', 'AMA IBI GOSE — For the good of the land');
$wdc_email          = get_theme_mod('wdc_email', 'info@wakirike.org');
$wdc_facebook_url   = get_theme_mod('wdc_facebook_url', 'https://www.facebook.com/Wakirike-Development-Coalition-Inc-135534796506758/');
$wdc_twitter_url    = get_theme_mod('wdc_twitter_url', 'https://twitter.com/WakirikeCoalitn');
$wdc_youtube_url    = get_theme_mod('wdc_youtube_url', 'https://www.youtube.com/@jebjerism');
$wdc_youtube_label  = get_theme_mod('wdc_youtube_label', 'Wàkìrìkè Sè Media (YouTube)');
$wdc_member_url     = get_theme_mod('wdc_member_url', 'https://forms.gle/VEnx889mBvhUKTTP7');
$wdc_employment_url = get_theme_mod('wdc_employment_url', 'https://docs.google.com/forms/d/e/1FAIpQLScXYd-0tmsPA2mvJpz8bzobwTyjjkoXaH_yFMNzeWuRZq3izQ/viewform');
?>
</main>

<div class="lightbox" data-lightbox aria-hidden="true" role="dialog" aria-label="Photo viewer">
  <button class="lightbox-close" type="button" data-lightbox-close aria-label="Close photo viewer">&times;</button>
  <div class="lightbox-inner">
    <img src="" alt="" data-lightbox-img>
    <p class="lightbox-caption" data-lightbox-caption></p>
  </div>
</div>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <div class="footer-brand-box">
          <img src="<?php echo wdc_asset('images/logo-wakirike.png'); ?>" alt="Wakirike Development Coalition">
        </div>
        <p style="margin:0 0 0.75rem; font-size:0.93rem;">
          Established in Maryland, USA on 29th May 2010 as a worldwide, apolitical coalition dedicated to lifting our people out of poverty on the road to prosperity — one family at a time.
        </p>
        <p style="margin:0; color:#8bf5b8; font-style:italic; font-weight:600;"><?php echo esc_html($wdc_motto); ?></p>
      </div>

      <div>
        <h4>Explore</h4>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li><a href="<?php echo esc_url(home_url('/about/')); ?>">About Us</a></li>
          <li><a href="<?php echo esc_url(home_url('/programs/')); ?>">Flagship Programs</a></li>
          <li><a href="<?php echo esc_url(home_url('/media/')); ?>">Media, Radio &amp; Videos</a></li>
          <li><a href="<?php echo esc_url(home_url('/gallery/')); ?>">Photo Gallery</a></li>
          <li><a href="<?php echo esc_url(home_url('/news/')); ?>">News &amp; Events</a></li>
        </ul>
      </div>

      <div>
        <h4>Get Involved</h4>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/donate/')); ?>">Donate to WDC</a></li>
          <li><a href="<?php echo esc_url(home_url('/advertise/')); ?>">Advertise &amp; Sponsor</a></li>
          <li><a href="<?php echo esc_url(home_url('/tickets/')); ?>">Unity Concert Tickets</a></li>
          <li><a href="<?php echo esc_url($wdc_member_url); ?>" target="_blank" rel="noopener">Become a Member &rarr;</a></li>
          <li><a href="<?php echo esc_url($wdc_employment_url); ?>" target="_blank" rel="noopener">Employment Database &rarr;</a></li>
          <li><a href="<?php echo esc_url(home_url('/reports/')); ?>">Annual Reports (PDFs)</a></li>
        </ul>
      </div>

      <div>
        <h4>Global Offices &amp; Socials</h4>
        <ul class="footer-links">
          <li><strong>PH:</strong> 30 Freetown Street, Port Harcourt (+234 803 297 9445)</li>
          <li><strong>UK:</strong> Leeds LS14 2HX (+44 791 704 2487)</li>
          <li><strong>USA:</strong> Havre de Grace, MD 21078 (+1 410 939 0377)</li>
          <li><strong>Canada:</strong> Whitby, ON L1N 6J5 (+1 647 575 4758)</li>
          <li><a href="mailto:<?php echo esc_attr($wdc_email); ?>"><?php echo esc_html($wdc_email); ?></a></li>
          <li style="margin-top:0.5rem;">
            <a href="<?php echo esc_url($wdc_facebook_url); ?>" target="_blank" rel="noopener">Facebook</a> &bull;
            <a href="<?php echo esc_url($wdc_twitter_url); ?>" target="_blank" rel="noopener">Twitter/X</a> &bull;
            <a href="<?php echo esc_url($wdc_youtube_url); ?>" target="_blank" rel="noopener"><?php echo esc_html($wdc_youtube_label); ?></a>
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span>&copy; <?php echo esc_html((string) date('Y')); ?> Wakirike Development Coalition. All rights reserved.</span>
      <span>Serving Okrika, Ogu/Bolo, Port Harcourt &amp; the Global Wakirike Diaspora.</span>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
