<?php
/**
 * Cookie Policy Template (slug: cookie-policy)
 * Accurately documents only cookies and storage actually present on wakirike.org.
 *
 * @package Wakirike_Modern
 */
declare(strict_types=1);

get_header();
$wdc_email = (string) get_theme_mod('wdc_email', 'info@wakirike.org');
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow" style="color:#8bf5b8;">Transparency &amp; Control &bull; NDPA 2023</span>
    <h1>Cookie Policy</h1>
    <p>Clear information about the cookies and browser storage used on wakirike.org, why we use them, and how you can control or withdraw your consent at any time.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="legal-layout">
      <div class="legal-card legal-summary-box">
        <div class="legal-meta-row">
          <span><strong>Policy Version:</strong> <?php echo esc_html(defined('WDC_CONSENT_POLICY_VERSION') ? WDC_CONSENT_POLICY_VERSION : '1.0'); ?></span>
          <span><strong>Consent Validity:</strong> 180 Days</span>
          <span><strong>Compliance:</strong> Nigeria Data Protection Act (NDPA) 2023</span>
        </div>
        <p style="margin:0.85rem 0 1rem;">
          Cookies are small text files stored on your device by your web browser when you visit a website. On <strong>wakirike.org</strong>, we only enable strictly necessary cookies by default. Optional cookies remain disabled until you explicitly grant consent.
        </p>
        <button type="button" class="btn btn-primary" data-cookie-open-modal>Manage Your Cookie Preferences</button>
      </div>

      <article class="legal-card">
        <h2>1. Categories of Cookies Used on Wakirike.org</h2>

        <h3>Strictly Necessary Cookies (Always Active)</h3>
        <p>Essential for website security, form CSRF protection, page delivery, and storing your cookie consent choice. These cannot be disabled.</p>
        <div class="legal-table-wrap">
          <table class="legal-table">
            <thead>
              <tr>
                <th>Cookie / Storage Name</th>
                <th>Provider</th>
                <th>Purpose</th>
                <th>Duration</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><code>wdc_cookie_consent</code></td>
                <td>Wakirike.org (First-Party)</td>
                <td>Stores your cookie consent selections, policy version, and timestamp so your preferences are respected across pages.</td>
                <td>180 days</td>
              </tr>
              <tr>
                <td><code>wordpress_*</code> / <code>wp-settings-*</code></td>
                <td>WordPress Core</td>
                <td>Used only for authenticated administrators/editors and security session validation. Not set for ordinary visitors.</td>
                <td>Session / 14 days</td>
              </tr>
              <tr>
                <td><code>litespeed_hash</code> / Security Tokens</td>
                <td>LiteSpeed / Wordfence</td>
                <td>Ensures fast cached page delivery and protects the site against automated attacks and CSRF abuse.</td>
                <td>Session</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h3>Analytics Cookies (Optional &mdash; Disabled by Default)</h3>
        <p>Used only when you opt in to understand aggregate visitor statistics (such as page views and traffic sources) so we can improve our community portal.</p>
        <div class="legal-table-wrap">
          <table class="legal-table">
            <thead>
              <tr>
                <th>Cookie Name</th>
                <th>Provider</th>
                <th>Purpose</th>
                <th>Duration</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><code>_ga</code>, <code>_ga_*</code></td>
                <td>Google Analytics (via Site Kit by Google)</td>
                <td>Distinguishes anonymous visits and measures page performance. Blocked via Google Consent Mode v2 and server-side script gating until you consent.</td>
                <td>Up to 13&ndash;24 months</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h3>Functional Cookies &amp; Browser Storage (Optional &mdash; Disabled by Default)</h3>
        <p>Used to remember non-essential UI preferences on wakirike.org.</p>
        <div class="legal-table-wrap">
          <table class="legal-table">
            <thead>
              <tr>
                <th>Storage Key</th>
                <th>Provider</th>
                <th>Purpose</th>
                <th>Duration</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><code>wdc_popup_dismissed_*</code></td>
                <td>Wakirike.org (Local Storage)</td>
                <td>Remembers if you dismissed the floating Wakirike Updates notification so it does not re-appear repeatedly.</td>
                <td>Persistent until cleared</td>
              </tr>
              <tr>
                <td><code>wdc_ad_seen_*</code></td>
                <td>Wakirike.org (Session / Local Storage)</td>
                <td>Remembers if you already viewed a Wakirike community announcement modal during your session.</td>
                <td>Session / Campaign</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h3>Marketing Cookies (Optional &mdash; Disabled by Default)</h3>
        <p>
          <strong>Current Status:</strong> Wakirike.org does <strong>not</strong> currently deploy any third-party marketing, retargeting, or advertising tracking pixels (such as Meta Pixel or Google Ads remarketing). If marketing scripts are ever introduced in the future, they will remain strictly blocked unless you explicitly enable Marketing Cookies.
        </p>

        <h3>Embedded Media &amp; External Services</h3>
        <ul>
          <li><strong>YouTube Privacy-Enhanced Mode (<code>youtube-nocookie.com</code>):</strong> Videos on our Homepage and Media Hub use YouTube's privacy-enhanced domain, which avoids setting tracking cookies unless you play the video.</li>
          <li><strong>Payment Gateways (Donations):</strong> If you initiate an online donation, our payment processor (e.g., Paystack) may set strictly necessary security cookies on its checkout page to process your transaction safely.</li>
        </ul>
      </article>

      <article class="legal-card">
        <h2>2. How Consent Is Stored &amp; Enforced</h2>
        <ul>
          <li>Your choice is stored in a first-party cookie (<code>wdc_cookie_consent</code>, <code>SameSite=Lax</code>, <code>Secure</code> on HTTPS) along with the consent timestamp, expiry date (180 days), and policy version.</li>
          <li>Simply closing or ignoring the banner never grants consent for optional cookies.</li>
          <li>If you withdraw Analytics consent, we immediately signal <code>analytics_storage: denied</code> via Google Consent Mode v2 and clear first-party <code>_ga</code> cookies.</li>
          <li>Whenever our Cookie Policy version changes or your 180-day consent expires, the banner will re-appear so you can review and renew your preferences.</li>
        </ul>
        <p style="margin-bottom:0;">
          Questions? Email <a href="mailto:<?php echo esc_attr($wdc_email); ?>"><?php echo esc_html($wdc_email); ?></a> or view our <a href="<?php echo esc_url(home_url('/privacy-policy/')); ?>">Privacy Statement</a>.
        </p>
      </article>
    </div>
  </div>
</section>

<?php
get_footer();
