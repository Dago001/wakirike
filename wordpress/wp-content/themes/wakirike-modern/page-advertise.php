<?php
/**
 * Advertise & Sponsorship Options Template (slug: advertise)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$submitted = false;
$form_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_advert_nonce'])) {
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_advert_nonce'])), 'wdc_advert_action')) {
        $name    = sanitize_text_field(wp_unslash($_POST['adv_name'] ?? ''));
        $email   = sanitize_email(wp_unslash($_POST['adv_email'] ?? ''));
        $package = sanitize_text_field(wp_unslash($_POST['adv_package'] ?? ''));
        if ($name !== '' && is_email($email)) {
            $submitted = wdc_send_safe_form_email('[WDC Advert Inquiry] ' . $package, $name, $email, "Advertiser: {$name} <{$email}>\nPackage: {$package}");
        } else {
            $form_error = 'Please enter your name/organization and a valid email address.';
        }
    }
}

get_header();

$packages = [
    [
        'tier'     => 'BRONZE Package',
        'price'    => '₦50,000',
        'badge'    => 'Entry Tier',
        'features' => [
            'Name mention across all publicity platforms',
            'Listed in the official event programme booklet',
            'Mention on WDC social media and website',
        ],
    ],
    [
        'tier'     => 'SILVER "A" Package',
        'price'    => '₦100,000',
        'badge'    => 'Brand Visibility',
        'features' => [
            'Use of your official LOGO on all publicity platforms',
            'Logo featured in programme booklet, social media & website',
            'Logo linked directly to your website or social media page',
        ],
    ],
    [
        'tier'     => 'SILVER "X" Package',
        'price'    => '₦250,000',
        'badge'    => 'Featured Profile',
        'features' => [
            'All benefits of Silver "A" Package',
            'Dedicated feature profile of person or business',
            'Prominent placement across coalition event materials',
        ],
    ],
    [
        'tier'     => 'GOLD Package',
        'price'    => '₦500,000',
        'badge'    => 'Event Stand',
        'features' => [
            'All benefits of Silver "X" Package',
            'One (1) Sales Stand at the event',
            'Sales stand is transferrable to a 3rd party',
        ],
    ],
    [
        'tier'     => 'PLATINUM Package',
        'price'    => '₦1,000,000',
        'badge'    => 'Premier Partner',
        'features' => [
            'All benefits of Silver "X" Package',
            'Two (2) Sales Stands at ALL future WDC events',
            'Sales stands are transferrable to a 3rd party',
        ],
    ],
    [
        'tier'     => 'Custom Community Support',
        'price'    => '₦10,000 – ₦49,000',
        'badge'    => 'Flexible',
        'features' => [
            'Ideal for small businesses & individual goodwill messages',
            'Directly supports Youth Skills & Unity Concert outreach',
            'Flexible online or bank transfer payment',
        ],
    ],
];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Partner &amp; Promote</span>
    <h1>Advertise &amp; Sponsorship Packages</h1>
    <p>Showcase your brand across Wakirike Unity Concert publicity, programme booklets, website, social media, and live event stands while supporting youth empowerment.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="card-grid-3" style="margin-bottom:3rem;">
      <?php foreach ($packages as $pkg) : ?>
        <div class="card">
          <div class="card-body">
            <span class="eyebrow" style="margin-bottom:0.35rem;"><?php echo esc_html($pkg['badge']); ?></span>
            <h3 style="margin-bottom:0.25rem;"><?php echo esc_html($pkg['tier']); ?></h3>
            <div class="impact-value" style="margin-bottom:1rem; color:var(--wdc-emerald);"><?php echo esc_html($pkg['price']); ?></div>
            <ul style="padding-left:1.2rem; margin:0 0 1.25rem; color:var(--wdc-muted); font-size:0.92rem; flex:1;">
              <?php foreach ($pkg['features'] as $feat) : ?>
                <li style="margin-bottom:0.4rem;"><?php echo esc_html($feat); ?></li>
              <?php endforeach; ?>
            </ul>
            <a class="btn btn-indigo" href="#book-advert">Select Package</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div id="book-advert" class="card-grid-2" style="align-items:start;">
      <form class="wdc-form" method="post" action="#book-advert">
        <h2 style="margin-bottom:1rem;">Book an Advert / Sponsorship</h2>
        <?php if ($submitted) : ?>
          <div class="notice-success" role="status">Thank you! Your advert/sponsorship request has been received. Our team will contact you shortly.</div>
        <?php elseif ($form_error !== '') : ?>
          <div class="notice-success" style="background:#fef2f2; border-color:#fca5a5; color:#991b1b;" role="alert"><?php echo esc_html($form_error); ?></div>
        <?php endif; ?>
        <?php wp_nonce_field('wdc_advert_action', 'wdc_advert_nonce'); ?>
        <input type="text" name="wdc_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute; left:-9999px; opacity:0;">

        <div class="form-row">
          <label for="adv_name">Full Name / Organization</label>
          <input id="adv_name" name="adv_name" type="text" required placeholder="Your name or business name">
        </div>
        <div class="form-row">
          <label for="adv_email">Email Address</label>
          <input id="adv_email" name="adv_email" type="email" required placeholder="you@company.com">
        </div>
        <div class="form-row">
          <label for="adv_package">Select Package</label>
          <select id="adv_package" name="adv_package">
            <option value="BRONZE (₦50,000)">BRONZE — ₦50,000</option>
            <option value="SILVER A (₦100,000)">SILVER "A" — ₦100,000</option>
            <option value="SILVER X (₦250,000)">SILVER "X" — ₦250,000</option>
            <option value="GOLD (₦500,000)">GOLD — ₦500,000</option>
            <option value="PLATINUM (₦1,000,000)">PLATINUM — ₦1,000,000</option>
            <option value="Custom (₦10,000 - ₦49,000)">Custom (₦10,000 – ₦49,000)</option>
          </select>
        </div>
        <button class="btn btn-primary" type="submit">Submit Booking Request</button>
      </form>

      <div class="wdc-form">
        <h2 style="margin-bottom:0.85rem;">Bank Transfer &amp; Offline Payment</h2>
        <p style="color:var(--wdc-muted);">You may remit sponsorship or advert payments directly via bank transfer or cheque:</p>
        <ul style="padding-left:1.25rem; line-height:1.9;">
          <li><strong>Account Name:</strong> WAKIRIKE EDUCATION TRUST FUND</li>
          <li><strong>Bank:</strong> Polaris Bank Ltd</li>
          <li><strong>Account Number:</strong> <code>1150026774</code></li>
          <li><strong>Cheque Drop-Off:</strong> 30 Freetown Street, Port Harcourt, Rivers</li>
          <li><strong>Pickup / Inquiries:</strong> +234 801 0134 1560 &bull; <a href="mailto:info@wakirike.org">info@wakirike.org</a></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
