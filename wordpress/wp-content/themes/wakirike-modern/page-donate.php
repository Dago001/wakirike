<?php
/**
 * Donate / Support WDC Page Template (slug: donate)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$wdc_donate_url = get_theme_mod('wdc_donate_url', '');
$wdc_email      = get_theme_mod('wdc_email', 'info@wakirike.org');
$presets        = ['₦1,000', '₦5,000', '₦10,000', '₦20,000', '₦50,000', '₦100,000', '₦500,000', '₦1,000,000'];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Ama Ibi Gose — Support the Mission</span>
    <h1>Wakirike Unity Concert &amp; Youth Skills Donations</h1>
    <p>Every contribution — from ₦1,000 to ₦1,000,000 — powers unity across Kirike Be Se and equips at least one youth from each participating church or community with Skills for Life.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div id="wdc-selected-program" class="notice-success" style="display:none; margin-bottom:1.5rem;" role="status"></div>
    <script>
      (function () {
        var params = new URLSearchParams(window.location.search);
        var prog = params.get('program');
        if (prog) {
          var el = document.getElementById('wdc-selected-program');
          if (el) {
            el.textContent = 'Selected Program to Support: ' + prog;
            el.style.display = 'block';
          }
        }
      })();
    </script>
    <div class="card-grid-2" style="margin-bottom:2.5rem; align-items:start;">
      <div class="wdc-form">
        <span class="eyebrow">Why Give</span>
        <h2>Transforming Lives, One Family at a Time</h2>
        <p style="color:var(--wdc-muted);">
          The overriding goal of Wakirike Unity Concert is to contribute to unity in Kirike Be Se — bringing choristers, choirmasters, organists, communities, and leaders together in praise and shared purpose.
        </p>
        <p style="color:var(--wdc-muted);">
          Beyond the concert, our core objective is to channel funds toward transforming the life of at least one youth from each participating church or community by providing financial support to acquire <strong>Skills for Life</strong> toward self-employment or gainful work.
        </p>

        <h3 style="margin-top:1.5rem; margin-bottom:0.75rem;">Suggested Freewill Donation Tiers</h3>
        <div class="filter-bar" style="margin-bottom:1.5rem;">
          <?php foreach ($presets as $amt) : ?>
            <span class="filter-btn" style="cursor:default;"><?php echo esc_html($amt); ?></span>
          <?php endforeach; ?>
        </div>

        <div class="hero-actions">
          <?php if ($wdc_donate_url !== '') : ?>
            <a class="btn btn-primary" href="<?php echo esc_url($wdc_donate_url); ?>" target="_blank" rel="noopener">Donate Online Now &rarr;</a>
          <?php else : ?>
            <a class="btn btn-primary" href="<?php echo esc_url(home_url('/contact/')); ?>">Confirm Online / Diaspora Transfer &rarr;</a>
          <?php endif; ?>
          <a class="btn btn-outline" href="<?php echo esc_url(home_url('/advertise/')); ?>">View Advert &amp; Sponsor Packages</a>
        </div>
      </div>

      <div class="wdc-form">
        <span class="eyebrow">Direct Bank &amp; Cheque Details</span>
        <h2>Offline Donation Details</h2>
        <div class="report-card" style="margin-bottom:1rem;">
          <div class="report-icon">NGN</div>
          <div class="report-info">
            <h3>Direct Bank Transfer (Nigeria)</h3>
            <div class="report-meta" style="margin-bottom:0; line-height:1.8;">
              <strong>Bank:</strong> Skye Bank PLC<br>
              <strong>Account Name:</strong> Wakirike Education Trust Fund<br>
              <strong>Account Number:</strong> <code>1150026774</code>
            </div>
          </div>
        </div>

        <div class="report-card" style="margin-bottom:1rem;">
          <div class="report-icon">CHQ</div>
          <div class="report-info">
            <h3>Cheque Drop-Off / Pickup</h3>
            <div class="report-meta" style="margin-bottom:0; line-height:1.7;">
              Make cheques payable to <strong>&ldquo;Wakirike Education Trust Fund&rdquo;</strong>.<br>
              Drop off at <strong>30 Freetown Street, Port Harcourt, Rivers</strong> or call <strong>+234 801 0134 1560</strong> for pickup.
            </div>
          </div>
        </div>

        <p style="font-size:0.88rem; color:var(--wdc-muted); margin-bottom:0;">
          Admin tip: Paste your live Paystack or PayPal checkout link under <strong>Appearance &rarr; Customize &rarr; Wakirike Identity &amp; Contact</strong> to activate instant online checkout. For international transfers, email <a href="mailto:<?php echo esc_attr($wdc_email); ?>"><strong><?php echo esc_html($wdc_email); ?></strong></a>.
        </p>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
