<?php
/**
 * Wakirike NDPA 2023 Cookie Consent Management System & Legal Pages Bootstrap
 *
 * - Enforces Google Consent Mode v2 (denied by default before consent).
 * - Blocks non-essential analytics/marketing scripts server-side until consent is granted.
 * - Auto-creates /privacy-policy/ and /cookie-policy/ pages if missing.
 * - Renders accessible Cookie Consent Banner & Cookie Preferences Modal.
 *
 * @package Wakirike_Modern
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('WDC_CONSENT_COOKIE_NAME', 'wdc_cookie_consent');
define('WDC_CONSENT_POLICY_VERSION', '1.0');
define('WDC_CONSENT_EXPIRY_DAYS', 180);

/**
 * Auto-ensure Privacy Policy and Cookie Policy pages exist and are published.
 */
function wdc_ensure_legal_pages(): void {
    if (get_option('wdc_legal_pages_ver') === WDC_CONSENT_POLICY_VERSION) {
        return;
    }

    $pages = [
        'privacy-policy' => [
            'title'   => 'Privacy Statement',
            'excerpt' => 'How Wakirike Development Coalition collects, protects, and manages personal data in compliance with the Nigeria Data Protection Act (NDPA) 2023.',
        ],
        'cookie-policy' => [
            'title'   => 'Cookie Policy',
            'excerpt' => 'Transparent details on the cookies and browser storage used on wakirike.org and how to manage your preferences.',
        ],
    ];

    $privacy_page_id = 0;
    foreach ($pages as $slug => $meta) {
        $existing = get_page_by_path($slug, OBJECT, 'page');
        if ($existing) {
            if ($existing->post_status !== 'publish') {
                wp_update_post([
                    'ID'          => $existing->ID,
                    'post_status' => 'publish',
                ]);
            }
            if ($slug === 'privacy-policy') {
                $privacy_page_id = (int) $existing->ID;
            }
        } else {
            $new_id = wp_insert_post([
                'post_title'   => $meta['title'],
                'post_name'    => $slug,
                'post_content' => '',
                'post_excerpt' => $meta['excerpt'],
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ]);
            if ($slug === 'privacy-policy' && !is_wp_error($new_id)) {
                $privacy_page_id = (int) $new_id;
            }
        }
    }

    if ($privacy_page_id > 0) {
        update_option('wp_page_for_privacy_policy', $privacy_page_id);
    }

    update_option('wdc_legal_pages_ver', WDC_CONSENT_POLICY_VERSION);
}
add_action('init', 'wdc_ensure_legal_pages', 20);

/**
 * Parse the visitor's current consent state from the first-party cookie (server-side).
 *
 * @return array{valid:bool,necessary:bool,analytics:bool,functional:bool,marketing:bool,version:string}
 */
function wdc_get_server_consent(): array {
    $default = [
        'valid'      => false,
        'necessary'  => true,
        'analytics'  => false,
        'functional' => false,
        'marketing'  => false,
        'version'    => '',
    ];

    if (empty($_COOKIE[WDC_CONSENT_COOKIE_NAME])) {
        return $default;
    }

    $raw = wp_unslash((string) $_COOKIE[WDC_CONSENT_COOKIE_NAME]);
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        $decoded = json_decode(urldecode($raw), true);
    }
    if (!is_array($decoded)) {
        return $default;
    }

    $ver = (string) ($decoded['version'] ?? '');
    if ($ver !== WDC_CONSENT_POLICY_VERSION) {
        return $default;
    }

    if (!empty($decoded['expiresAt'])) {
        $exp = strtotime((string) $decoded['expiresAt']);
        if ($exp !== false && $exp < time()) {
            return $default;
        }
    }

    return [
        'valid'      => true,
        'necessary'  => true,
        'analytics'  => !empty($decoded['analytics']),
        'functional' => !empty($decoded['functional']),
        'marketing'  => !empty($decoded['marketing']),
        'version'    => $ver,
    ];
}

/**
 * Output Google Consent Mode v2 default state at the very top of <head>
 * BEFORE any analytics or third-party script (such as Google Site Kit / gtag.js) executes.
 */
function wdc_output_consent_mode_head(): void {
    if (is_admin()) {
        return;
    }
    $cookie_name = esc_js(WDC_CONSENT_COOKIE_NAME);
    $policy_ver  = esc_js(WDC_CONSENT_POLICY_VERSION);
    ?>
<script data-wdc-consent-init="1">
(function(){
  window.dataLayer = window.dataLayer || [];
  function gtag(){ window.dataLayer.push(arguments); }
  window.gtag = window.gtag || gtag;

  var consent = { analytics: false, functional: false, marketing: false };
  try {
    var m = document.cookie.match(new RegExp('(?:^|; )' + '<?php echo $cookie_name; ?>' + '=([^;]*)'));
    var raw = m ? decodeURIComponent(m[1]) : localStorage.getItem('<?php echo $cookie_name; ?>');
    if (raw) {
      var parsed = JSON.parse(raw);
      var notExpired = !parsed.expiresAt || (new Date(parsed.expiresAt).getTime() > Date.now());
      if (parsed && parsed.version === '<?php echo $policy_ver; ?>' && notExpired) {
        consent.analytics = !!parsed.analytics;
        consent.functional = !!parsed.functional;
        consent.marketing = !!parsed.marketing;
      }
    }
  } catch (e) {}

  gtag('consent', 'default', {
    'analytics_storage': consent.analytics ? 'granted' : 'denied',
    'ad_storage': consent.marketing ? 'granted' : 'denied',
    'ad_user_data': consent.marketing ? 'granted' : 'denied',
    'ad_personalization': consent.marketing ? 'granted' : 'denied',
    'functionality_storage': consent.functional ? 'granted' : 'denied',
    'personalization_storage': consent.functional ? 'granted' : 'denied',
    'security_storage': 'granted'
  });
})();
</script>
<?php
}
add_action('wp_head', 'wdc_output_consent_mode_head', 1);

/**
 * Server-side script gating: prevent known non-essential analytics/marketing scripts
 * (e.g., Google Site Kit gtag / GA4) from executing before explicit visitor consent.
 * Blocked scripts are converted to type="text/plain" with data-cookie-category so
 * our consent manager can activate them immediately if the visitor opts in.
 */
function wdc_gate_non_essential_scripts(string $tag, string $handle, string $src): string {
    if (is_admin()) {
        return $tag;
    }

    $analytics_patterns = [
        'google_gtagjs',
        'googlesitekit-gtag',
        'google-analytics',
        'googletagmanager.com/gtag/js',
        'google-analytics.com/analytics.js',
    ];
    $marketing_patterns = [
        'fbevents.js',
        'connect.facebook.net',
        'adsbygoogle',
        'doubleclick.net',
        'tiktok',
    ];

    $category = '';
    foreach ($analytics_patterns as $pat) {
        if (stripos($handle, $pat) !== false || stripos($src, $pat) !== false) {
            $category = 'analytics';
            break;
        }
    }
    if ($category === '') {
        foreach ($marketing_patterns as $pat) {
            if (stripos($handle, $pat) !== false || stripos($src, $pat) !== false) {
                $category = 'marketing';
                break;
            }
        }
    }

    if ($category === '') {
        return $tag;
    }

    $consent = wdc_get_server_consent();
    if (!empty($consent[$category])) {
        return $tag;
    }

    // Rewrite script tag to inert text/plain until consent is granted
    $tag = preg_replace('/\stype=(["\'])[^"\']*\1/i', '', $tag);
    $tag = preg_replace('/<script\b/i', '<script type="text/plain" data-cookie-category="' . esc_attr($category) . '"', $tag, 1);
    return (string) $tag;
}
add_filter('script_loader_tag', 'wdc_gate_non_essential_scripts', 20, 3);

/**
 * Render Cookie Consent Banner & Cookie Preferences Modal in wp_footer.
 */
function wdc_render_cookie_consent_ui(): void {
    if (is_admin()) {
        return;
    }
    $privacy_url = home_url('/privacy-policy/');
    $cookie_url  = home_url('/cookie-policy/');
    ?>
    <!-- Wakirike NDPA 2023 Cookie Consent Banner -->
    <section
      id="wdc-cookie-banner"
      class="wdc-cookie-banner"
      data-cookie-banner
      data-policy-version="<?php echo esc_attr(WDC_CONSENT_POLICY_VERSION); ?>"
      data-expiry-days="<?php echo esc_attr((string) WDC_CONSENT_EXPIRY_DAYS); ?>"
      data-cookie-name="<?php echo esc_attr(WDC_CONSENT_COOKIE_NAME); ?>"
      role="dialog"
      aria-labelledby="wdc-cookie-banner-title"
      aria-describedby="wdc-cookie-banner-desc"
      aria-live="polite"
      aria-hidden="true"
      style="display:none;"
    >
      <div class="wdc-cookie-banner-inner">
        <div class="wdc-cookie-banner-copy">
          <div class="wdc-cookie-banner-head">
            <span class="wdc-cookie-badge">NDPA 2023 Compliant</span>
            <h2 id="wdc-cookie-banner-title">Cookie Information</h2>
          </div>
          <p id="wdc-cookie-banner-desc">
            We use cookies on this website to provide you with a better browsing experience, understand how visitors use our website, and ensure that our services function properly.
          </p>
          <div class="wdc-cookie-links">
            <button type="button" class="wdc-cookie-text-link" data-cookie-open-modal>Manage your cookie preferences</button>
            <span aria-hidden="true">&bull;</span>
            <a href="<?php echo esc_url($privacy_url); ?>">Privacy Statement</a>
            <span aria-hidden="true">&bull;</span>
            <a href="<?php echo esc_url($cookie_url); ?>">Cookie Policy</a>
          </div>
        </div>
        <div class="wdc-cookie-banner-actions">
          <button type="button" class="btn btn-primary" data-cookie-accept-all>Accept All</button>
          <button type="button" class="btn btn-outline" data-cookie-necessary-only>Necessary Only</button>
          <button type="button" class="btn wdc-cookie-btn-ghost" data-cookie-open-modal>Manage Preferences</button>
        </div>
      </div>
    </section>

    <!-- Wakirike Cookie Preferences Modal -->
    <div
      id="wdc-cookie-modal"
      class="wdc-cookie-modal"
      data-cookie-modal
      role="dialog"
      aria-modal="true"
      aria-labelledby="wdc-cookie-modal-title"
      aria-hidden="true"
      style="display:none;"
    >
      <div class="wdc-cookie-modal-card" tabindex="-1">
        <div class="wdc-cookie-modal-header">
          <div>
            <span class="wdc-cookie-badge">Privacy &amp; Consent Controls</span>
            <h2 id="wdc-cookie-modal-title">Manage Cookie Preferences</h2>
          </div>
          <button type="button" class="wdc-cookie-modal-close" data-cookie-close-modal aria-label="Close cookie preferences">&times;</button>
        </div>

        <div class="wdc-cookie-modal-body">
          <p class="wdc-cookie-modal-intro">
            In accordance with the <strong>Nigeria Data Protection Act (NDPA) 2023</strong>, you have full control over optional cookies on <strong>wakirike.org</strong>. Rejecting optional cookies will never restrict your access to our website content. Read our <a href="<?php echo esc_url($privacy_url); ?>">Privacy Statement</a> and <a href="<?php echo esc_url($cookie_url); ?>">Cookie Policy</a> for full details.
          </p>

          <div class="wdc-cookie-cat-list">
            <!-- 1. Strictly Necessary -->
            <div class="wdc-cookie-cat">
              <div class="wdc-cookie-cat-top">
                <div>
                  <h3>1. Strictly Necessary Cookies</h3>
                  <span class="wdc-cookie-status-pill is-locked">Always Enabled</span>
                </div>
                <label class="wdc-switch" aria-label="Strictly Necessary Cookies (Always Enabled)">
                  <input type="checkbox" checked disabled data-cookie-toggle="necessary">
                  <span class="wdc-switch-slider"></span>
                </label>
              </div>
              <p>Required for core website operations, form security tokens (CSRF protection), page caching, and storing your cookie consent choice. These cannot be disabled because the website cannot function safely without them.</p>
            </div>

            <!-- 2. Analytics -->
            <div class="wdc-cookie-cat">
              <div class="wdc-cookie-cat-top">
                <div>
                  <h3>2. Analytics Cookies</h3>
                  <span class="wdc-cookie-status-pill" data-cookie-status="analytics">Disabled</span>
                </div>
                <label class="wdc-switch" aria-label="Toggle Analytics Cookies">
                  <input type="checkbox" data-cookie-toggle="analytics">
                  <span class="wdc-switch-slider"></span>
                </label>
              </div>
              <p>Used via Google Site Kit / Google Analytics to understand website traffic, popular pages, and visitor behaviour so we can improve our community portal. Disabled by default until you consent.</p>
            </div>

            <!-- 3. Functional -->
            <div class="wdc-cookie-cat">
              <div class="wdc-cookie-cat-top">
                <div>
                  <h3>3. Functional Cookies</h3>
                  <span class="wdc-cookie-status-pill" data-cookie-status="functional">Disabled</span>
                </div>
                <label class="wdc-switch" aria-label="Toggle Functional Cookies">
                  <input type="checkbox" data-cookie-toggle="functional">
                  <span class="wdc-switch-slider"></span>
                </label>
              </div>
              <p>Used to remember your non-essential browsing preferences on this site, such as whether you have already dismissed the Updates notification or Announcement banner. Disabled by default until you consent.</p>
            </div>

            <!-- 4. Marketing -->
            <div class="wdc-cookie-cat">
              <div class="wdc-cookie-cat-top">
                <div>
                  <h3>4. Marketing Cookies</h3>
                  <span class="wdc-cookie-status-pill" data-cookie-status="marketing">Disabled</span>
                </div>
                <label class="wdc-switch" aria-label="Toggle Marketing Cookies">
                  <input type="checkbox" data-cookie-toggle="marketing">
                  <span class="wdc-switch-slider"></span>
                </label>
              </div>
              <p>Reserved for advertising and cross-site tracking where applicable. <strong>Note:</strong> Wakirike.org does not currently run third-party advertising trackers; keeping this off ensures any future marketing scripts remain blocked unless you opt in.</p>
            </div>
          </div>

          <p class="wdc-cookie-meta-note" data-cookie-meta-note></p>
        </div>

        <div class="wdc-cookie-modal-footer">
          <button type="button" class="btn btn-outline" data-cookie-necessary-only>Reject All Optional</button>
          <div class="wdc-cookie-modal-footer-right">
            <button type="button" class="btn wdc-cookie-btn-indigo" data-cookie-save-prefs>Save Preferences</button>
            <button type="button" class="btn btn-primary" data-cookie-accept-all>Accept All</button>
          </div>
        </div>
      </div>
    </div>
    <?php
}
add_action('wp_footer', 'wdc_render_cookie_consent_ui', 5);
