<?php
/**
 * Contact Page Template (slug: contact) — All 6 International Offices + Working Form
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$submitted = false;
$form_error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_contact_nonce'])) {
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_contact_nonce'])), 'wdc_contact_action')) {
        $name    = sanitize_text_field(wp_unslash($_POST['wdc_name'] ?? ''));
        $email   = sanitize_email(wp_unslash($_POST['wdc_email'] ?? ''));
        $subject = sanitize_text_field(wp_unslash($_POST['wdc_subject'] ?? 'General Inquiry'));
        $message = sanitize_textarea_field(wp_unslash($_POST['wdc_message'] ?? ''));

        if ($name !== '' && is_email($email) && $message !== '') {
            $submitted = wdc_send_safe_form_email('[WDC Website] ' . $subject, $name, $email, "From: {$name} <{$email}>\n\n{$message}");
        } else {
            $form_error = 'Please enter your name, a valid email address, and a message.';
        }
    }
}

get_header();
$wdc_email = get_theme_mod('wdc_email', 'info@wakirike.org');
$offices = [
    ['code' => 'PH',  'title' => 'Port Harcourt Secretariat (Nigeria)', 'addr' => '30 Freetown Street, Port Harcourt, Rivers State', 'phone' => '+234 803 297 9445 / +234 801 0134 1560'],
    ['code' => 'LOS', 'title' => 'Lagos Liaison Office (Nigeria)',      'addr' => '1b Tiamiyu Bello-Osagie Avenue, Parkview Estate, Ikoyi, Lagos', 'phone' => ''],
    ['code' => 'ABJ', 'title' => 'Abuja Liaison Office (Nigeria)',      'addr' => '20 Birni Kebbi Crescent, Garki 2, Abuja', 'phone' => ''],
    ['code' => 'UK',  'title' => 'United Kingdom Chapter',              'addr' => '18 Westwinn Garth, Skelton Woods, Leeds LS14 2HX', 'phone' => '+44 791 704 2487'],
    ['code' => 'USA', 'title' => 'United States Headquarters',          'addr' => '3041 Lewis Lane, Havre de Grace, MD 21078, USA', 'phone' => '+1 410 939 0377'],
    ['code' => 'CAN', 'title' => 'Canada Chapter',                      'addr' => '28-1621 McEwen Dr., Whitby, ON L1N 6J5, Canada', 'phone' => '+1 647 575 4758'],
];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Global Secretariat &amp; Chapters</span>
    <h1>Contact Wakirike Development Coalition</h1>
    <p>Connect with our offices in Nigeria (Port Harcourt, Lagos, Abuja), the United Kingdom, the United States, and Canada — or send us a message below.</p>
  </div>
</section>

<section class="section">
  <div class="container card-grid-2" style="align-items:start;">
    <div>
      <h2>International Offices &amp; Contacts</h2>
      <p style="color:var(--wdc-muted);">Official email: <a href="mailto:<?php echo esc_attr($wdc_email); ?>"><strong><?php echo esc_html($wdc_email); ?></strong></a></p>

      <?php foreach ($offices as $off) : ?>
        <div class="report-card" style="margin-bottom:0.85rem;">
          <div class="report-icon"><?php echo esc_html($off['code']); ?></div>
          <div class="report-info">
            <h3><?php echo esc_html($off['title']); ?></h3>
            <div class="report-meta" style="margin-bottom:0;">
              <?php echo esc_html($off['addr']); ?>
              <?php if ($off['phone'] !== '') : ?>
                <br><strong>Tel:</strong> <?php echo esc_html($off['phone']); ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div>
      <form class="wdc-form" method="post" action="">
        <h2 style="margin-bottom:1rem;">Send Us a Message</h2>
        <?php if ($submitted) : ?>
          <div class="notice-success" role="status">Thank you! Your message has been received by the Wakirike Development Coalition team.</div>
        <?php elseif ($form_error !== '') : ?>
          <div class="notice-success" style="background:#fef2f2; border-color:#fca5a5; color:#991b1b;" role="alert"><?php echo esc_html($form_error); ?></div>
        <?php endif; ?>

        <?php wp_nonce_field('wdc_contact_action', 'wdc_contact_nonce'); ?>
        <input type="text" name="wdc_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute; left:-9999px; opacity:0;">

        <div class="form-row">
          <label for="wdc_name">Full Name</label>
          <input id="wdc_name" name="wdc_name" type="text" required placeholder="Your full name">
        </div>

        <div class="form-row">
          <label for="wdc_email">Email Address</label>
          <input id="wdc_email" name="wdc_email" type="email" required placeholder="you@example.com">
        </div>

        <div class="form-row">
          <label for="wdc_subject">Topic</label>
          <select id="wdc_subject" name="wdc_subject">
            <option value="General Inquiry">General Inquiry</option>
            <option value="Youth Skills Acquisition">Youth Skills Acquisition</option>
            <option value="OBLWETFL Scholarship">OBLWETFL Scholarship</option>
            <option value="Donations & Sponsorship">Donations &amp; Sponsorship</option>
            <option value="Wakirike Unity Concert">Wakirike Unity Concert</option>
            <option value="Media & Press">Media &amp; Press</option>
          </select>
        </div>

        <div class="form-row">
          <label for="wdc_message">Message</label>
          <textarea id="wdc_message" name="wdc_message" rows="5" required placeholder="How can we work together?"></textarea>
        </div>

        <button class="btn btn-primary" type="submit">Send Message</button>
      </form>
    </div>
  </div>
</section>

<?php
get_footer();
