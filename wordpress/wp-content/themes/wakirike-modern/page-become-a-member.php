<?php
/**
 * Become a Member Application Form Template (slug: become-a-member)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$submitted  = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_member_nonce'])) {
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_member_nonce'])), 'wdc_member_action')) {
        if (!empty($_POST['wdc_website'])) {
            $submitted = true;
        } else {
            $full_name  = sanitize_text_field(wp_unslash($_POST['m_name'] ?? ''));
            $email      = sanitize_email(wp_unslash($_POST['m_email'] ?? ''));
            $phone      = sanitize_text_field(wp_unslash($_POST['m_phone'] ?? ''));
            $gender     = sanitize_text_field(wp_unslash($_POST['m_gender'] ?? ''));
            $community  = sanitize_text_field(wp_unslash($_POST['m_community'] ?? ''));
            $chapter    = sanitize_text_field(wp_unslash($_POST['m_chapter'] ?? ''));
            $location   = sanitize_text_field(wp_unslash($_POST['m_location'] ?? ''));
            $category   = sanitize_text_field(wp_unslash($_POST['m_category'] ?? ''));
            $profession = sanitize_text_field(wp_unslash($_POST['m_profession'] ?? ''));
            $interest   = sanitize_text_field(wp_unslash($_POST['m_interest'] ?? ''));
            $notes      = sanitize_textarea_field(wp_unslash($_POST['m_notes'] ?? ''));
            $consent_ok = !empty($_POST['m_privacy_consent']);

            if (!$consent_ok) {
                $form_error = 'Please confirm your data protection consent (NDPA 2023) before submitting your membership application.';
            } elseif ($full_name !== '' && is_email($email) && $phone !== '' && $category !== '') {
                $post_id = wp_insert_post([
                    'post_title'   => $full_name,
                    'post_content' => $notes,
                    'post_status'  => 'private',
                    'post_type'    => 'wdc_member',
                ]);

                if ($post_id && !is_wp_error($post_id)) {
                    update_post_meta($post_id, '_wdc_m_email', $email);
                    update_post_meta($post_id, '_wdc_m_phone', $phone);
                    update_post_meta($post_id, '_wdc_m_gender', $gender);
                    update_post_meta($post_id, '_wdc_m_community', $community);
                    update_post_meta($post_id, '_wdc_m_chapter', $chapter);
                    update_post_meta($post_id, '_wdc_m_location', $location);
                    update_post_meta($post_id, '_wdc_m_category', $category);
                    update_post_meta($post_id, '_wdc_m_profession', $profession);
                    update_post_meta($post_id, '_wdc_m_interest', $interest);
                    update_post_meta($post_id, '_wdc_privacy_consent_at', gmdate('c'));
                }

                $body = "New Wakirike Development Coalition Membership Application\n\n"
                    . "Full Name: {$full_name}\n"
                    . "Email: {$email}\n"
                    . "Phone / WhatsApp: {$phone}\n"
                    . "Gender: {$gender}\n"
                    . "Home Community / LGA: {$community}\n"
                    . "Preferred Chapter: {$chapter}\n"
                    . "Current City & Country: {$location}\n"
                    . "Membership Category: {$category}\n"
                    . "Profession / Occupation: {$profession}\n"
                    . "Area of Interest: {$interest}\n\n"
                    . "Notes / How Applicant Wants to Contribute:\n{$notes}\n";

                wdc_send_safe_form_email('[WDC Membership Application] ' . $full_name . ' (' . $chapter . ')', $full_name, $email, $body);
                $submitted = true;
            } else {
                $form_error = 'Please fill in all required fields (Full Name, valid Email, Phone, and Membership Category).';
            }
        }
    }
}

get_header();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Join the Coalition — Ama Ibi Gose</span>
    <h1>Become a Member of Wakirike Development Coalition</h1>
    <p>Join Wakirike sons, daughters, and friends worldwide working together to lift our communities out of poverty on the road to prosperity — one family at a time.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="max-width:860px; margin-inline:auto;">
      <form class="wdc-form" method="post" action="">
        <h2 style="margin-bottom:0.35rem;">Membership Application Form</h2>
        <p style="color:var(--wdc-muted); margin-top:0; margin-bottom:1.5rem;">Complete the form below to register with Wakirike Development Coalition. Your information is stored securely in our Members Data Bank.</p>

        <?php if ($submitted) : ?>
          <div class="notice-success" role="status">Welcome! Your membership application has been received and recorded in the Wakirike Development Coalition Members Data Bank. Our chapter coordinator will be in touch shortly.</div>
        <?php elseif ($form_error !== '') : ?>
          <div class="notice-success" style="background:#fef2f2; border-color:#fca5a5; color:#991b1b;" role="alert"><?php echo esc_html($form_error); ?></div>
        <?php endif; ?>

        <?php wp_nonce_field('wdc_member_action', 'wdc_member_nonce'); ?>
        <input type="text" name="wdc_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute; left:-9999px; opacity:0;">

        <h3 style="font-size:1.1rem; margin:1.25rem 0 0.85rem; padding-bottom:0.4rem; border-bottom:1px solid var(--wdc-border);">1. Personal Details</h3>
        <div class="card-grid-2" style="gap:1rem;">
          <div class="form-row">
            <label for="m_name">Full Name *</label>
            <input id="m_name" name="m_name" type="text" required placeholder="Surname and First Name">
          </div>
          <div class="form-row">
            <label for="m_email">Email Address *</label>
            <input id="m_email" name="m_email" type="email" required placeholder="you@example.com">
          </div>
          <div class="form-row">
            <label for="m_phone">Phone / WhatsApp Number *</label>
            <input id="m_phone" name="m_phone" type="tel" required placeholder="+234 / +44 / +1 ...">
          </div>
          <div class="form-row">
            <label for="m_gender">Gender</label>
            <select id="m_gender" name="m_gender">
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>
        </div>

        <h3 style="font-size:1.1rem; margin:1.5rem 0 0.85rem; padding-bottom:0.4rem; border-bottom:1px solid var(--wdc-border);">2. Community &amp; Chapter</h3>
        <div class="card-grid-2" style="gap:1rem;">
          <div class="form-row">
            <label for="m_community">Wakirike Community / Town / LGA</label>
            <input id="m_community" name="m_community" type="text" placeholder="e.g. Okrika, Ogu, Bolo, Abuloma, Borikiri">
          </div>
          <div class="form-row">
            <label for="m_chapter">Preferred WDC Chapter</label>
            <select id="m_chapter" name="m_chapter">
              <option value="Port Harcourt (Rivers State)">Port Harcourt (Rivers State)</option>
              <option value="Lagos Chapter">Lagos Chapter</option>
              <option value="Abuja Chapter">Abuja Chapter</option>
              <option value="United Kingdom Chapter">United Kingdom Chapter</option>
              <option value="United States Chapter">United States Chapter</option>
              <option value="Canada Chapter">Canada Chapter</option>
              <option value="Other Global Diaspora">Other Global Diaspora</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <label for="m_location">Current City &amp; Country</label>
          <input id="m_location" name="m_location" type="text" placeholder="e.g. Port Harcourt, Nigeria / London, UK / Houston, USA">
        </div>

        <h3 style="font-size:1.1rem; margin:1.5rem 0 0.85rem; padding-bottom:0.4rem; border-bottom:1px solid var(--wdc-border);">3. Membership &amp; Involvement</h3>
        <div class="card-grid-2" style="gap:1rem;">
          <div class="form-row">
            <label for="m_category">Membership Category *</label>
            <select id="m_category" name="m_category" required>
              <option value="Full Member">Full Member</option>
              <option value="Youth / Student Member">Youth / Student Member</option>
              <option value="Associate / Friend of Wakirike">Associate / Friend of Wakirike</option>
              <option value="Corporate / Institutional Partner">Corporate / Institutional Partner</option>
            </select>
          </div>
          <div class="form-row">
            <label for="m_profession">Profession / Occupation</label>
            <input id="m_profession" name="m_profession" type="text" placeholder="e.g. Engineer, Educator, Entrepreneur, Healthcare">
          </div>
        </div>

        <div class="form-row">
          <label for="m_interest">Committee / Area of Interest</label>
          <select id="m_interest" name="m_interest">
            <option value="Youth Skills Acquisition Project">Youth Skills Acquisition Project</option>
            <option value="OBLWETFL Scholarship & Education">OBLWETFL Scholarship &amp; Education</option>
            <option value="Maternal & Community Health">Maternal &amp; Community Health</option>
            <option value="Wakirike Unity Concert & Culture">Wakirike Unity Concert &amp; Culture</option>
            <option value="Media, Radio & Language Preservation">Media, Radio &amp; Language Preservation</option>
            <option value="Fundraising & Sponsorship">Fundraising &amp; Sponsorship</option>
            <option value="General Coalition Support">General Coalition Support</option>
          </select>
        </div>

        <div class="form-row">
          <label for="m_notes">How Would You Like to Contribute? (Optional)</label>
          <textarea id="m_notes" name="m_notes" rows="4" placeholder="Tell us about your skills, ideas, or how you would like to support Wakirike Development Coalition..."></textarea>
        </div>

        <div class="wdc-consent-check">
          <label for="m_privacy_consent">
            <input id="m_privacy_consent" name="m_privacy_consent" type="checkbox" value="1" required>
            <span>
              I consent to Wakirike Development Coalition securely recording my membership details in the WDC Members Data Bank in accordance with the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank" rel="noopener">Privacy Statement (NDPA 2023)</a>. *
            </span>
          </label>
        </div>

        <button class="btn btn-primary" type="submit">Submit Membership Application</button>
      </form>
    </div>
  </div>
</section>

<?php
get_footer();
