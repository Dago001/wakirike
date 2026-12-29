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
          <li><a href="https://language.wakirike.org" target="_blank" rel="noopener noreferrer">Language App &rarr;</a></li>
          <li><a href="https://radio.wakirike.org/" target="_blank" rel="noopener noreferrer">Wàkìrìkè Radio &rarr;</a></li>
          <li><a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Statement</a></li>
          <li><a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Cookie Policy</a></li>
          <li><button type="button" class="footer-cookie-btn" data-cookie-open-modal>Manage Cookie Preferences</button></li>
        </ul>
      </div>

      <div>
        <h4>Get Involved</h4>
        <ul class="footer-links">
          <li><a href="<?php echo esc_url(home_url('/donate/')); ?>">Donate to WDC</a></li>
          <li><a href="<?php echo esc_url(home_url('/advertise/')); ?>">Advertise &amp; Sponsor</a></li>
          <li><a href="<?php echo esc_url(home_url('/become-a-member/')); ?>">Become a Member</a></li>
          <li><a href="<?php echo esc_url(home_url('/employment-database/')); ?>">Employment Database</a></li>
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
      <span class="footer-legal-links">
        <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Statement</a>
        <span aria-hidden="true">&bull;</span>
        <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Cookie Policy</a>
        <span aria-hidden="true">&bull;</span>
        <button type="button" class="footer-cookie-btn" data-cookie-open-modal>Cookie Preferences</button>
      </span>
      <span>Developed by <a href="https://giftdagogo-dev.vercel.app/" target="_blank" rel="noopener noreferrer" style="color:#8bf5b8; font-weight:600;">Gift Dagogo</a></span>
    </div>
  </div>
</footer>

<?php
$popup_enabled = (bool) get_theme_mod('wdc_popup_enabled', true);
if ($popup_enabled) :
    $popup_ver   = (string) get_theme_mod('wdc_popup_version', 'wdc-update-2026-1');
    $popup_badge = (string) get_theme_mod('wdc_popup_badge', 'New Update • Live Broadcast');
    $popup_title = (string) get_theme_mod('wdc_popup_title', 'Wàkìrìkè Sè Radio & Latest Coalition Updates');
    $popup_msg   = (string) get_theme_mod('wdc_popup_message', 'Tune in to Wàkìrìkè Sè Internet Radio live, explore our 92-photo community gallery, or read the latest news from Wakirike Development Coalition.');
    $popup_cta   = (string) get_theme_mod('wdc_popup_cta_label', 'Listen Live & Watch Videos');
    $popup_url   = (string) get_theme_mod('wdc_popup_cta_url', home_url('/media/'));
    $popup_sec   = (string) get_theme_mod('wdc_popup_sec_label', 'Latest News');
    $popup_surl  = (string) get_theme_mod('wdc_popup_sec_url', home_url('/news/'));
    if (str_starts_with($popup_url, '/')) {
        $popup_url = home_url($popup_url);
    }
    if (str_starts_with($popup_surl, '/')) {
        $popup_surl = home_url($popup_surl);
    }
    ?>
    <aside
      class="wdc-popup"
      data-wdc-popup
      data-popup-version="<?php echo esc_attr($popup_ver); ?>"
      aria-label="Wakirike Updates Notification"
      aria-hidden="true"
    >
      <div class="wdc-popup-accent"></div>
      <button class="wdc-popup-close" type="button" data-popup-close aria-label="Dismiss update notification">&times;</button>
      <div class="wdc-popup-body">
        <span class="wdc-popup-badge"><?php echo esc_html($popup_badge); ?></span>
        <h3><?php echo esc_html($popup_title); ?></h3>
        <p><?php echo esc_html($popup_msg); ?></p>
        <div class="wdc-popup-actions">
          <?php if ($popup_cta !== '') : ?>
            <a class="btn btn-primary" href="<?php echo esc_url($popup_url); ?>"><?php echo esc_html($popup_cta); ?></a>
          <?php endif; ?>
          <?php if ($popup_sec !== '') : ?>
            <a class="btn btn-outline" href="<?php echo esc_url($popup_surl); ?>"><?php echo esc_html($popup_sec); ?></a>
          <?php endif; ?>
        </div>
      </div>
    </aside>

    <button class="wdc-popup-bell" type="button" data-popup-open aria-label="View latest Wakirike updates" title="Latest Wakirike Updates">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
      </svg>
      <span>Updates</span>
      <span class="wdc-popup-dot" aria-hidden="true"></span>
    </button>
<?php endif; ?>

<?php
$ad_cfg = function_exists('wdc_get_ad_popup_config') ? wdc_get_ad_popup_config() : [];
if (!empty($ad_cfg['enabled'])) :
    ?>
    <div
      class="wdc-ad-modal"
      data-wdc-ad-modal
      data-ad-campaign="<?php echo esc_attr((string) $ad_cfg['campaign_id']); ?>"
      data-ad-delay="<?php echo esc_attr((string) $ad_cfg['delay']); ?>"
      data-ad-freq="<?php echo esc_attr((string) $ad_cfg['frequency']); ?>"
      role="dialog"
      aria-modal="true"
      aria-label="<?php echo esc_attr((string) $ad_cfg['title']); ?>"
      aria-hidden="true"
      style="display:none;"
    >
      <div class="wdc-ad-card">
        <button class="wdc-ad-close" type="button" data-ad-close aria-label="Close advertisement">&times;</button>
        <?php if (!empty($ad_cfg['image'])) : ?>
          <div class="wdc-ad-media">
            <img src="<?php echo esc_url((string) $ad_cfg['image']); ?>" alt="<?php echo esc_attr((string) $ad_cfg['title']); ?>">
          </div>
        <?php endif; ?>
        <div class="wdc-ad-content">
          <?php if (!empty($ad_cfg['badge'])) : ?>
            <span class="wdc-ad-badge"><?php echo esc_html((string) $ad_cfg['badge']); ?></span>
          <?php endif; ?>
          <h3><?php echo esc_html((string) $ad_cfg['title']); ?></h3>
          <?php if (!empty($ad_cfg['message'])) : ?>
            <p><?php echo esc_html((string) $ad_cfg['message']); ?></p>
          <?php endif; ?>
          <div class="wdc-ad-actions">
            <?php if (!empty($ad_cfg['cta_label']) && !empty($ad_cfg['cta_url'])) : ?>
              <a class="btn btn-primary" href="<?php echo esc_url((string) $ad_cfg['cta_url']); ?>" <?php echo str_starts_with((string) $ad_cfg['cta_url'], 'http') ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
                <?php echo esc_html((string) $ad_cfg['cta_label']); ?> &rarr;
              </a>
            <?php endif; ?>
            <button class="btn btn-outline" type="button" data-ad-close>Close</button>
          </div>
        </div>
      </div>
    </div>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
