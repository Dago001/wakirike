<?php
/**
 * Wakirike Employment Database Form Template (slug: employment-database)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$submitted  = false;
$form_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_emp_nonce'])) {
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_emp_nonce'])), 'wdc_emp_action')) {
        // Honeypot check
        if (!empty($_POST['wdc_website'])) {
            $submitted = true;
        } else {
            $full_name     = sanitize_text_field(wp_unslash($_POST['emp_name'] ?? ''));
            $email         = sanitize_email(wp_unslash($_POST['emp_email'] ?? ''));
            $phone         = sanitize_text_field(wp_unslash($_POST['emp_phone'] ?? ''));
            $gender        = sanitize_text_field(wp_unslash($_POST['emp_gender'] ?? ''));
            $community     = sanitize_text_field(wp_unslash($_POST['emp_community'] ?? ''));
            $location      = sanitize_text_field(wp_unslash($_POST['emp_location'] ?? ''));
            $qualification = sanitize_text_field(wp_unslash($_POST['emp_qualification'] ?? ''));
            $course        = sanitize_text_field(wp_unslash($_POST['emp_course'] ?? ''));
            $institution   = sanitize_text_field(wp_unslash($_POST['emp_institution'] ?? ''));
            $profession    = sanitize_text_field(wp_unslash($_POST['emp_profession'] ?? ''));
            $experience    = sanitize_text_field(wp_unslash($_POST['emp_experience'] ?? ''));
            $status        = sanitize_text_field(wp_unslash($_POST['emp_status'] ?? ''));
            $skills        = sanitize_text_field(wp_unslash($_POST['emp_skills'] ?? ''));
            $linkedin      = esc_url_raw(wp_unslash($_POST['emp_linkedin'] ?? ''));
            $summary       = sanitize_textarea_field(wp_unslash($_POST['emp_summary'] ?? ''));
            $consent_ok    = !empty($_POST['emp_privacy_consent']);

            if (!$consent_ok) {
                $form_error = 'Please confirm your data protection consent (NDPA 2023) before submitting your profile.';
            } elseif ($full_name !== '' && is_email($email) && $phone !== '' && $qualification !== '' && $profession !== '') {
                $post_id = wp_insert_post([
                    'post_title'   => $full_name,
                    'post_content' => $summary,
                    'post_status'  => 'private',
                    'post_type'    => 'wdc_applicant',
                ]);

                if ($post_id && !is_wp_error($post_id)) {
                    update_post_meta($post_id, '_wdc_email', $email);
                    update_post_meta($post_id, '_wdc_phone', $phone);
                    update_post_meta($post_id, '_wdc_gender', $gender);
                    update_post_meta($post_id, '_wdc_community', $community);
                    update_post_meta($post_id, '_wdc_location', $location);
                    update_post_meta($post_id, '_wdc_qualification', $qualification);
                    update_post_meta($post_id, '_wdc_course', $course);
                    update_post_meta($post_id, '_wdc_institution', $institution);
                    update_post_meta($post_id, '_wdc_profession', $profession);
                    update_post_meta($post_id, '_wdc_experience', $experience);
                    update_post_meta($post_id, '_wdc_status', $status);
                    update_post_meta($post_id, '_wdc_skills', $skills);
                    update_post_meta($post_id, '_wdc_linkedin', $linkedin);
                    update_post_meta($post_id, '_wdc_privacy_consent_at', gmdate('c'));
                }

                $body = "New Wakirike Employment Database Registration\n\n"
                    . "Full Name: {$full_name}\n"
                    . "Email: {$email}\n"
                    . "Phone: {$phone}\n"
                    . "Gender: {$gender}\n"
                    . "Community / LGA: {$community}\n"
                    . "Current Location: {$location}\n"
                    . "Highest Qualification: {$qualification}\n"
                    . "Field of Study: {$course}\n"
                    . "Institution & Year: {$institution}\n"
                    . "Profession / Desired Role: {$profession}\n"
                    . "Years of Experience: {$experience}\n"
                    . "Employment Status: {$status}\n"
                    . "Key Skills: {$skills}\n"
                    . "LinkedIn / Portfolio: {$linkedin}\n\n"
                    . "Career Summary:\n{$summary}\n";

                wdc_send_safe_form_email('[WDC Employment Database] ' . $full_name . ' — ' . $profession, $full_name, $email, $body);
                $submitted = true;
            } else {
                $form_error = 'Please fill in all required fields (Full Name, valid Email, Phone, Highest Qualification, and Profession).';
            }
        }
    }
}

get_header();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Wàkìrìkè Sè Talent &amp; Careers</span>
    <h1>Wakirike Employment Database</h1>
    <p>Register your educational background, skills, and career profile to connect with job openings, apprenticeships, and opportunities through Wakirike Development Coalition.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div style="max-width:860px; margin-inline:auto;">
      <form class="wdc-form" method="post" action="">
        <h2 style="margin-bottom:0.35rem;">Candidate Registration Form</h2>
        <p style="color:var(--wdc-muted); margin-top:0; margin-bottom:1.5rem;">Open to Wakirike sons and daughters in Nigeria and across the diaspora. Your details are kept confidential and used strictly for job matching and empowerment opportunities.</p>

        <?php if ($submitted) : ?>
          <div class="notice-success" role="status">Thank you! Your profile has been registered in the Wakirike Employment Database. Our team will reach out when matching job openings arise.</div>
        <?php elseif ($form_error !== '') : ?>
          <div class="notice-success" style="background:#fef2f2; border-color:#fca5a5; color:#991b1b;" role="alert"><?php echo esc_html($form_error); ?></div>
        <?php endif; ?>

        <?php wp_nonce_field('wdc_emp_action', 'wdc_emp_nonce'); ?>
        <input type="text" name="wdc_website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute; left:-9999px; opacity:0;">

        <h3 style="font-size:1.1rem; margin:1.25rem 0 0.85rem; padding-bottom:0.4rem; border-bottom:1px solid var(--wdc-border);">1. Personal Information</h3>
        <div class="card-grid-2" style="gap:1rem;">
          <div class="form-row">
            <label for="emp_name">Full Name *</label>
            <input id="emp_name" name="emp_name" type="text" required placeholder="Surname and First Name">
          </div>
          <div class="form-row">
            <label for="emp_email">Email Address *</label>
            <input id="emp_email" name="emp_email" type="email" required placeholder="you@example.com">
          </div>
          <div class="form-row">
            <label for="emp_phone">Phone / WhatsApp Number *</label>
            <input id="emp_phone" name="emp_phone" type="tel" required placeholder="+234 ...">
          </div>
          <div class="form-row">
            <label for="emp_gender">Gender</label>
            <select id="emp_gender" name="emp_gender">
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>
          <div class="form-row">
            <label for="emp_community">Wakirike Community / LGA</label>
            <select id="emp_community" name="emp_community">
              <option value="Okrika LGA">Okrika LGA</option>
              <option value="Ogu/Bolo LGA">Ogu/Bolo LGA</option>
              <option value="Port Harcourt LGA">Port Harcourt LGA</option>
              <option value="Wakirike Diaspora (UK/USA/Canada/Other)">Wakirike Diaspora (UK / USA / Canada / Other)</option>
              <option value="Other Rivers State Community">Other Rivers State Community</option>
            </select>
          </div>
          <div class="form-row">
            <label for="emp_location">Current City &amp; Country</label>
            <input id="emp_location" name="emp_location" type="text" placeholder="e.g. Port Harcourt, Nigeria">
          </div>
        </div>

        <h3 style="font-size:1.1rem; margin:1.5rem 0 0.85rem; padding-bottom:0.4rem; border-bottom:1px solid var(--wdc-border);">2. Education &amp; Qualifications</h3>
        <div class="card-grid-2" style="gap:1rem;">
          <div class="form-row">
            <label for="emp_qualification">Highest Qualification *</label>
            <select id="emp_qualification" name="emp_qualification" required>
              <option value="">-- Select Qualification --</option>
              <option value="PhD / Doctorate">PhD / Doctorate</option>
              <option value="Master's Degree (MSc / MBA / MA)">Master's Degree (MSc / MBA / MA)</option>
              <option value="Bachelor's Degree (BSc / BA / BEng) / HND">Bachelor's Degree (BSc / BA / BEng) / HND</option>
              <option value="OND / NCE">OND / NCE</option>
              <option value="SSCE / WAEC / NECO">SSCE / WAEC / NECO</option>
              <option value="Vocational / Technical / Artisan Trade">Vocational / Technical / Artisan Trade</option>
            </select>
          </div>
          <div class="form-row">
            <label for="emp_course">Field of Study / Course</label>
            <input id="emp_course" name="emp_course" type="text" placeholder="e.g. Computer Science, Accounting, Welding">
          </div>
        </div>
        <div class="form-row">
          <label for="emp_institution">Institution Attended &amp; Graduation Year</label>
          <input id="emp_institution" name="emp_institution" type="text" placeholder="e.g. University of Port Harcourt (2022)">
        </div>

        <h3 style="font-size:1.1rem; margin:1.5rem 0 0.85rem; padding-bottom:0.4rem; border-bottom:1px solid var(--wdc-border);">3. Career Profile &amp; Skills</h3>
        <div class="card-grid-2" style="gap:1rem;">
          <div class="form-row">
            <label for="emp_profession">Profession / Target Job Role *</label>
            <input id="emp_profession" name="emp_profession" type="text" required placeholder="e.g. Software Developer, Nurse, Electrician, Accountant">
          </div>
          <div class="form-row">
            <label for="emp_experience">Years of Experience</label>
            <select id="emp_experience" name="emp_experience">
              <option value="Entry Level / Fresh Graduate (0–1 yr)">Entry Level / Fresh Graduate (0–1 yr)</option>
              <option value="Early Career (2–4 yrs)">Early Career (2–4 yrs)</option>
              <option value="Mid-Level (5–9 yrs)">Mid-Level (5–9 yrs)</option>
              <option value="Senior / Executive (10+ yrs)">Senior / Executive (10+ yrs)</option>
            </select>
          </div>
          <div class="form-row">
            <label for="emp_status">Current Employment Status</label>
            <select id="emp_status" name="emp_status">
              <option value="Actively Seeking Employment">Actively Seeking Employment</option>
              <option value="Recent Graduate / NYSC">Recent Graduate / NYSC</option>
              <option value="Employed — Open to Better Roles">Employed — Open to Better Roles</option>
              <option value="Self-Employed / Freelancer">Self-Employed / Freelancer</option>
            </select>
          </div>
          <div class="form-row">
            <label for="emp_linkedin">LinkedIn / Online CV / Portfolio (Optional)</label>
            <input id="emp_linkedin" name="emp_linkedin" type="url" placeholder="https://linkedin.com/in/...">
          </div>
        </div>

        <div class="form-row">
          <label for="emp_skills">Key Skills &amp; Certifications</label>
          <input id="emp_skills" name="emp_skills" type="text" placeholder="e.g. HSE Level 3, Excel, AutoCAD, Digital Marketing, Tailoring">
        </div>

        <div class="form-row">
          <label for="emp_summary">Brief Work History &amp; Career Summary</label>
          <textarea id="emp_summary" name="emp_summary" rows="4" placeholder="Summarize your experience, notable achievements, and the types of job openings you are interested in..."></textarea>
        </div>

        <div class="wdc-consent-check">
          <label for="emp_privacy_consent">
            <input id="emp_privacy_consent" name="emp_privacy_consent" type="checkbox" value="1" required>
            <span>
              I consent to Wakirike Development Coalition securely storing and processing my personal and career information strictly for employment matching and empowerment opportunities in accordance with the <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>" target="_blank" rel="noopener">Privacy Statement (NDPA 2023)</a>. I understand I may request update or permanent deletion of my data at any time. *
            </span>
          </label>
        </div>

        <button class="btn btn-primary" type="submit">Submit to Employment Database</button>
      </form>
    </div>
  </div>
</section>

<?php
get_footer();
