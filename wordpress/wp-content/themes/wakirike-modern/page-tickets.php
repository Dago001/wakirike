<?php
/**
 * Tickets & Event Registration Template (slug: tickets)
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

$submitted = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_ticket_nonce'])) {
    if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_ticket_nonce'])), 'wdc_ticket_action')) {
        $name = sanitize_text_field(wp_unslash($_POST['t_name'] ?? ''));
        $email = sanitize_email(wp_unslash($_POST['t_email'] ?? ''));
        $role = sanitize_text_field(wp_unslash($_POST['t_role'] ?? 'Attendee'));
        if ($name !== '' && $email !== '') {
            $to = get_theme_mod('wdc_email', 'info@wakirike.org');
            @wp_mail($to, '[WDC Unity Concert Registration] ' . $role, "Name: {$name}\nEmail: {$email}\nRole: {$role}");
            $submitted = true;
        }
    }
}

get_header();
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Wakirike Unity Concert of 1,000 Voices</span>
    <h1>Event Tickets &amp; Registration</h1>
    <p>Reserve your free attendance pass or register as a Chorister, Choirmaster, Organist, Volunteer, or Donor for upcoming Wakirike Development Coalition events.</p>
  </div>
</section>

<section class="section">
  <div class="container card-grid-2" style="align-items:start;">
    <div>
      <div class="about-image-wrap" style="margin-bottom:1.5rem;">
        <img src="<?php echo wdc_asset('images/hero-unity-concert.jpg'); ?>" alt="Wakirike Unity Concert of 1,000 Voices">
      </div>
      <h2>Free Entry — United in Music &amp; Purpose</h2>
      <p style="color:var(--wdc-muted);">
        The Wakirike Unity Concert brings together a 1,000-voice mass choir representing denominations and Wakirike communities across Okrika, Ogu/Bolo, and Port Harcourt LGAs in classical, gospel, and Wakirike folklore music.
      </p>
      <p style="color:var(--wdc-muted);">
        Attendance is free to welcome everyone in peace and unity, while voluntary donations and sponsorships directly fund our Youth Skills Acquisition Project.
      </p>
    </div>

    <form class="wdc-form" method="post" action="">
      <h2 style="margin-bottom:1rem;">Register / Reserve Free Ticket</h2>
      <?php if ($submitted) : ?>
        <div class="notice-success" role="status">Registration received! Thank you for joining Wakirike Unity Concert — we will email event updates to you.</div>
      <?php endif; ?>
      <?php wp_nonce_field('wdc_ticket_action', 'wdc_ticket_nonce'); ?>

      <div class="form-row">
        <label for="t_name">Full Name</label>
        <input id="t_name" name="t_name" type="text" required placeholder="Your full name">
      </div>
      <div class="form-row">
        <label for="t_email">Email Address</label>
        <input id="t_email" name="t_email" type="email" required placeholder="you@example.com">
      </div>
      <div class="form-row">
        <label for="t_phone">Phone / WhatsApp Number</label>
        <input id="t_phone" name="t_phone" type="tel" placeholder="+234 ...">
      </div>
      <div class="form-row">
        <label for="t_role">Participation Category</label>
        <select id="t_role" name="t_role">
          <option value="General Attendee (Free Pass)">General Attendee (Free Pass)</option>
          <option value="Chorister (1,000-Voice Choir)">Chorister (1,000-Voice Choir)</option>
          <option value="Choirmaster / Organist">Choirmaster / Organist</option>
          <option value="Event Volunteer">Event Volunteer</option>
          <option value="Donor / Sponsor Guest">Donor / Sponsor Guest</option>
        </select>
      </div>
      <button class="btn btn-primary" type="submit">Complete Registration</button>
    </form>
  </div>
</section>

<?php
get_footer();
