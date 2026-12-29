<?php
/**
 * Privacy Statement & Data Protection Policy Template (slug: privacy-policy)
 * Compliant with the Nigeria Data Protection Act (NDPA) 2023 and international
 * diaspora privacy standards (UK GDPR / EU GDPR).
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$wdc_email = (string) get_theme_mod('wdc_email', 'info@wakirike.org');
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Data Protection &amp; PII Security &bull; NDPA 2023</span>
    <h1>Privacy Statement &amp; Data Protection Policy</h1>
    <p>How Wakirike Development Coalition (WDC) collects, secures, processes, and protects your Personally Identifiable Information (PII) across wakirike.org — including the Wakirike Employment Database and Membership Data Bank.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="legal-layout">
      <div class="legal-card legal-summary-box">
        <div class="legal-meta-row">
          <span><strong>Data Controller:</strong> Wakirike Development Coalition (WDC)</span>
          <span><strong>Policy Version:</strong> <?php echo esc_html(defined('WDC_CONSENT_POLICY_VERSION') ? WDC_CONSENT_POLICY_VERSION : '1.0'); ?></span>
          <span><strong>Effective Date:</strong> <?php echo esc_html(date('F Y')); ?></span>
          <span><strong>Governing Law:</strong> Nigeria Data Protection Act (NDPA) 2023</span>
        </div>
        <p style="margin:0.85rem 0 0;">
          Wakirike Development Coalition is committed to safeguarding the privacy, dignity, and personal data of every visitor, member, donor, and job seeker who interacts with <strong>wakirike.org</strong> in Nigeria and across the global diaspora (UK, USA, Canada, and worldwide).
        </p>
      </div>

      <article class="legal-card">
        <h2>1. Who We Are (Data Controller)</h2>
        <p>
          <strong>Wakirike Development Coalition (WDC)</strong> is a worldwide, apolitical, non-partisan community development organisation established in Maryland, USA on 29th May 2010, with our Nigerian Secretariat at <strong>30 Freetown Street, Port Harcourt, Rivers State, Nigeria</strong> and diaspora chapters in the UK, USA, and Canada.
        </p>
        <p>
          For all data protection, privacy, or PII requests, you may contact our Data Protection Contact at
          <a href="mailto:<?php echo esc_attr($wdc_email); ?>"><strong><?php echo esc_html($wdc_email); ?></strong></a>.
        </p>
      </article>

      <article class="legal-card legal-card--highlight">
        <span class="eyebrow">PII Security &amp; Confidentiality</span>
        <h2>2. Wakirike Employment Database — How Candidate PII Is Handled</h2>
        <p>
          We treat all personal data submitted to the <strong>Wakirike Employment Database</strong> (<a href="<?php echo esc_url(home_url('/employment-database/')); ?>">/employment-database/</a>) as confidential Personally Identifiable Information (PII) under the <strong>Nigeria Data Protection Act (NDPA) 2023</strong>.
        </p>
        <h3>2.1 Personal Data Collected</h3>
        <ul>
          <li><strong>Identity &amp; Contact PII:</strong> Full Name, Email Address, Phone / WhatsApp Number, Gender (optional), Wakirike Community / LGA, and Current City &amp; Country.</li>
          <li><strong>Education &amp; Career PII:</strong> Highest Qualification, Field of Study, Institution Attended &amp; Graduation Year, Profession / Target Role, Years of Experience, Employment Status, Key Skills &amp; Certifications, Optional LinkedIn / CV Link, and Career Summary.</li>
          <li><strong>Consent Record:</strong> Timestamp confirming your explicit consent to process your profile for employment matching.</li>
        </ul>
        <h3>2.2 Purpose Limitation &amp; Lawful Basis</h3>
        <ul>
          <li><strong>Lawful Basis:</strong> Explicit, informed consent (Section 25(1)(a) of the NDPA 2023). You may withdraw consent at any time.</li>
          <li><strong>Strict Purpose Limitation:</strong> Employment Database records are used <strong>exclusively</strong> to connect Wakirike sons and daughters with verified job openings, apprenticeships, career mentorship, and WDC empowerment programmes.</li>
          <li><strong>Zero Sale of Data:</strong> WDC <strong>never sells, rents, or trades</strong> candidate PII to marketers, data brokers, or unauthorised third parties.</li>
          <li><strong>Controlled Employer Sharing:</strong> Your profile is only shared with a prospective employer or recruitment partner when relevant to an active role you qualify for, and with strict confidentiality expectations.</li>
        </ul>
        <h3>2.3 Technical &amp; Organisational PII Security Safeguards</h3>
        <ul>
          <li><strong>Private Non-Public Storage:</strong> All Employment Database submissions are stored as <strong>private</strong> database records (never indexed by search engines and never publicly accessible via URL).</li>
          <li><strong>Role-Based Access Control (RBAC):</strong> Access to the Employment Database and CSV exports is restricted exclusively to authorised WDC Administrators protected by strong credentials, hidden admin login paths, firewall monitoring, and two-factor authentication (2FA).</li>
          <li><strong>Encryption in Transit:</strong> All form submissions and administrative sessions are encrypted via HTTPS / TLS.</li>
          <li><strong>Anti-Abuse &amp; Input Sanitisation:</strong> Forms enforce cryptographic CSRF nonces, server-side input sanitisation, and anti-bot honeypots.</li>
          <li><strong>Data Minimisation &amp; Retention:</strong> Employment profiles are retained for up to <strong>24 months</strong> (or until you request earlier deletion) so we can match you with opportunities, after which inactive records are periodically reviewed and securely purged.</li>
        </ul>
      </article>

      <article class="legal-card">
        <h2>3. Other Personal Data We Collect</h2>
        <ul>
          <li><strong>Membership Applications (<a href="<?php echo esc_url(home_url('/become-a-member/')); ?>">Become a Member</a>):</strong> Name, email, phone/WhatsApp, gender, Wakirike community, chapter preference, location, membership category, profession, and committee interest. Stored privately in the WDC Members Data Bank for coalition membership administration and chapter coordination.</li>
          <li><strong>Donations &amp; Sponsorships (<a href="<?php echo esc_url(home_url('/donate/')); ?>">Donate</a>):</strong> Donations processed via licensed third-party payment gateways (such as Paystack / GiveWP) or direct bank transfer are handled securely by those regulated financial institutions. <strong>WDC never stores your debit/credit card number or CVV on our servers.</strong></li>
          <li><strong>Contact &amp; Event Enquiries (<a href="<?php echo esc_url(home_url('/contact/')); ?>">Contact</a>):</strong> Name, email, phone, and message content used solely to respond to your enquiry.</li>
          <li><strong>Technical &amp; Analytics Data (Consent-Based):</strong> Only if you explicitly opt in to Analytics Cookies, aggregated website usage metrics (such as page views and device type via Google Site Kit / Google Analytics) are collected to improve site performance.</li>
        </ul>
      </article>

      <article class="legal-card">
        <h2>4. Your Rights Under the Nigeria Data Protection Act (NDPA) 2023</h2>
        <p>Under Part VI of the Nigeria Data Protection Act 2023 (and comparable UK/EU GDPR rights for our diaspora members), you have the right to:</p>
        <ul>
          <li><strong>Right to Be Informed:</strong> Receive clear, transparent information about how your personal data is collected and used.</li>
          <li><strong>Right of Access:</strong> Request confirmation and a copy of the personal data WDC holds about you.</li>
          <li><strong>Right to Rectification:</strong> Request correction of inaccurate or outdated details in our Employment Database or Members Data Bank.</li>
          <li><strong>Right to Erasure (&ldquo;Right to Be Forgotten&rdquo;):</strong> Request permanent deletion of your Employment Database profile, Membership record, or contact data at any time.</li>
          <li><strong>Right to Withdraw Consent:</strong> Withdraw your consent for Employment Database processing or optional cookies at any time, without affecting the lawfulness of prior processing.</li>
          <li><strong>Right to Data Portability &amp; Restriction:</strong> Request your data in a structured, commonly used format or ask us to restrict processing.</li>
          <li><strong>Right to Lodge a Complaint:</strong> If you believe your data protection rights have been infringed, you have the right to contact us first at <a href="mailto:<?php echo esc_attr($wdc_email); ?>"><?php echo esc_html($wdc_email); ?></a> and/or lodge a complaint with the <strong>Nigeria Data Protection Commission (NDPC)</strong> at <a href="https://ndpc.gov.ng" target="_blank" rel="noopener noreferrer">ndpc.gov.ng</a>.</li>
        </ul>
      </article>

      <article class="legal-card">
        <h2>5. International Transfers, Third-Party Services &amp; Security Incidents</h2>
        <p>
          Because Wakirike Development Coalition serves both Rivers State, Nigeria and global diaspora chapters (UK, USA, Canada), authorised coalition officers may access administrative records securely over encrypted connections solely for WDC's charitable and empowerment mission.
        </p>
        <p>
          In the unlikely event of a personal data breach that poses a risk to your rights and freedoms, WDC will investigate immediately, take containment action, and notify the Nigeria Data Protection Commission (NDPC) within 72 hours and affected individuals without undue delay, in full compliance with Section 40 of the NDPA 2023.
        </p>
      </article>

      <article class="legal-card">
        <h2>6. Cookies &amp; Consent Management</h2>
        <p>
          We do not activate non-essential analytics or tracking scripts until you explicitly provide consent. You can review our full <a href="<?php echo esc_url(home_url('/cookie-policy/')); ?>"><strong>Cookie Policy</strong></a> or update/withdraw your cookie preferences at any time below:
        </p>
        <div class="hero-actions" style="margin-top:1rem;">
          <button type="button" class="btn btn-primary" data-cookie-open-modal>Manage Cookie Preferences</button>
          <a class="btn btn-outline" href="<?php echo esc_url(home_url('/cookie-policy/')); ?>">Read Cookie Policy &rarr;</a>
        </div>
      </article>
    </div>
  </div>
</section>

<?php
get_footer();
