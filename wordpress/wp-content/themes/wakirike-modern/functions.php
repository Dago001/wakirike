<?php
/**
 * Wakirike Modern Theme Functions
 *
 * @package Wakirike_Modern
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

define('WDC_THEME_VERSION', '1.0.0');

/**
 * Theme setup.
 */
function wdc_theme_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', [
        'height'      => 120,
        'width'       => 360,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ]);

    register_nav_menus([
        'primary' => __('Primary Navigation', 'wakirike-modern'),
        'footer'  => __('Footer Navigation', 'wakirike-modern'),
    ]);
}
add_action('after_setup_theme', 'wdc_theme_setup');

/**
 * Enqueue styles and scripts.
 */
function wdc_enqueue_assets(): void {
    wp_enqueue_style(
        'wdc-google-fonts',
        'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'wdc-style',
        get_stylesheet_uri(),
        ['wdc-google-fonts'],
        WDC_THEME_VERSION
    );

    wp_enqueue_script(
        'wdc-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        WDC_THEME_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'wdc_enqueue_assets');

/**
 * WordPress Customizer settings for Wakirike Development Coalition.
 */
function wdc_customize_register(WP_Customize_Manager $wp_customize): void {
    $wp_customize->add_section('wdc_identity_section', [
        'title'    => __('Wakirike Identity & Contact', 'wakirike-modern'),
        'priority' => 30,
    ]);

    $fields = [
        'wdc_motto'            => ['Motto', 'AMA IBI GOSE — For the good of the land'],
        'wdc_phones'           => ['Top Bar Phones', '+2348032979445 (Nigeria) | +447917042487 (UK) | +14109390377 (USA)'],
        'wdc_address'          => ['Port Harcourt Secretariat', '30 Freetown Street, Port Harcourt, Rivers State, Nigeria'],
        'wdc_email'            => ['Contact Email', 'info@wakirike.org'],
        'wdc_phone'            => ['Primary Secretariat Phone', '+234 801 0134 1560'],
        'wdc_facebook_url'     => ['Facebook Page URL', 'https://www.facebook.com/Wakirike-Development-Coalition-Inc-135534796506758/'],
        'wdc_twitter_url'      => ['Twitter / X URL', 'https://twitter.com/WakirikeCoalitn'],
        'wdc_youtube_url'      => ['YouTube Channel URL', 'https://www.youtube.com/@jebjerism'],
        'wdc_youtube_label'    => ['YouTube Channel Name', 'Wàkìrìkè Sè Media (YouTube)'],
        'wdc_youtube_video_id' => ['Featured YouTube Video ID', 's0E-nyjz_Os'],
        'wdc_member_url'       => ['Become a Member Form URL', 'https://forms.gle/VEnx889mBvhUKTTP7'],
        'wdc_employment_url'   => ['Employment Database Form URL', 'https://docs.google.com/forms/d/e/1FAIpQLScXYd-0tmsPA2mvJpz8bzobwTyjjkoXaH_yFMNzeWuRZq3izQ/viewform'],
        'wdc_donate_url'       => ['External Donation / Paystack URL (optional)', ''],
    ];

    foreach ($fields as $key => [$label, $default]) {
        $sanitizer = 'sanitize_text_field';
        if ($key === 'wdc_email') {
            $sanitizer = 'sanitize_email';
        } elseif (str_ends_with($key, '_url')) {
            $sanitizer = 'esc_url_raw';
        } elseif ($key === 'wdc_youtube_video_id') {
            $sanitizer = 'wdc_sanitize_youtube_id';
        }
        $wp_customize->add_setting($key, [
            'default'           => $default,
            'sanitize_callback' => $sanitizer,
        ]);
        $wp_customize->add_control($key, [
            'label'   => __($label, 'wakirike-modern'),
            'section' => 'wdc_identity_section',
            'type'    => 'text',
        ]);
    }

    // Popup Notification & Updates Section
    $wp_customize->add_section('wdc_popup_section', [
        'title'    => __('Wakirike Popup & Updates', 'wakirike-modern'),
        'priority' => 35,
    ]);

    $wp_customize->add_setting('wdc_popup_enabled', [
        'default'           => true,
        'sanitize_callback' => static fn($val): bool => (bool) $val,
    ]);
    $wp_customize->add_control('wdc_popup_enabled', [
        'label'   => __('Enable Updates Popup Notification', 'wakirike-modern'),
        'section' => 'wdc_popup_section',
        'type'    => 'checkbox',
    ]);

    $popup_fields = [
        'wdc_popup_version'   => ['Update Version ID (change to re-show popup)', 'wdc-update-2026-1', 'text'],
        'wdc_popup_badge'     => ['Badge / Eyebrow', 'New Update • Live Broadcast', 'text'],
        'wdc_popup_title'     => ['Popup Heading', 'Wàkìrìkè Sè Radio & Latest Coalition Updates', 'text'],
        'wdc_popup_message'   => ['Popup Message', 'Tune in to Wàkìrìkè Sè Internet Radio live, explore our 92-photo community gallery, or read the latest news from Wakirike Development Coalition.', 'textarea'],
        'wdc_popup_cta_label' => ['Primary Button Label', 'Listen Live & Watch Videos', 'text'],
        'wdc_popup_cta_url'   => ['Primary Button URL', '/media/', 'text'],
        'wdc_popup_sec_label' => ['Secondary Button Label', 'Latest News', 'text'],
        'wdc_popup_sec_url'   => ['Secondary Button URL', '/news/', 'text'],
    ];

    foreach ($popup_fields as $key => [$label, $default, $type]) {
        $wp_customize->add_setting($key, [
            'default'           => $default,
            'sanitize_callback' => $type === 'textarea' ? 'sanitize_textarea_field' : 'sanitize_text_field',
        ]);
        $wp_customize->add_control($key, [
            'label'   => __($label, 'wakirike-modern'),
            'section' => 'wdc_popup_section',
            'type'    => $type,
        ]);
    }
}
add_action('customize_register', 'wdc_customize_register');

/**
 * Production Security Hardening.
 */
remove_action('wp_head', 'wp_generator');
add_filter('xmlrpc_enabled', '__return_false');

function wdc_security_headers(): void {
    if (is_admin() || headers_sent()) {
        return;
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(), microphone=(), camera=()');
}
add_action('send_headers', 'wdc_security_headers');

/**
 * Strict YouTube 11-character video ID sanitizer.
 */
function wdc_sanitize_youtube_id(string $value): string {
    $value = trim($value);
    return preg_match('/^[A-Za-z0-9_-]{11}$/', $value) ? $value : '';
}

/**
 * Safe form submission mailer with honeypot bot check, strict email validation,
 * and header-injection stripping.
 */
function wdc_send_safe_form_email(string $subject, string $from_name, string $from_email, string $body): bool {
    // Honeypot: bots fill hidden wdc_website field; silently pretend success
    if (!empty($_POST['wdc_website'])) {
        return true;
    }
    $clean_email = sanitize_email($from_email);
    if (!is_email($clean_email)) {
        return false;
    }
    $clean_name    = preg_replace('/[\r\n]+/', ' ', sanitize_text_field($from_name));
    $clean_subject = preg_replace('/[\r\n]+/', ' ', sanitize_text_field($subject));
    $to            = sanitize_email((string) get_theme_mod('wdc_email', 'info@wakirike.org'));
    if (!is_email($to)) {
        $to = 'info@wakirike.org';
    }
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        'Reply-To: ' . $clean_name . ' <' . $clean_email . '>',
    ];
    @wp_mail($to, $clean_subject, $body, $headers);
    return true;
}

/**
 * Use Wakirike square logo as default Site Icon / Favicon (overrides WordPress "W" icon).
 */
function wdc_default_site_icon_url(string $url): string {
    if ($url !== '' && !str_contains($url, 'w-logo-blue')) {
        return $url;
    }
    return get_template_directory_uri() . '/assets/images/favicon-wakirike.png?v=' . WDC_THEME_VERSION;
}
add_filter('get_site_icon_url', 'wdc_default_site_icon_url', 20);

function wdc_output_favicon_links(): void {
    if (has_site_icon()) {
        return;
    }
    $icon = esc_url(get_template_directory_uri() . '/assets/images/favicon-wakirike.png?v=' . WDC_THEME_VERSION);
    echo '<link rel="icon" type="image/png" sizes="192x192" href="' . $icon . '">' . "\n";
    echo '<link rel="shortcut icon" type="image/png" href="' . $icon . '">' . "\n";
    echo '<link rel="apple-touch-icon" href="' . $icon . '">' . "\n";
}
add_action('wp_head', 'wdc_output_favicon_links', 5);
add_action('admin_head', 'wdc_output_favicon_links', 5);
add_action('login_head', 'wdc_output_favicon_links', 5);

/**
 * Helper: theme asset URI.
 */
function wdc_asset(string $path): string {
    return esc_url(get_template_directory_uri() . '/assets/' . ltrim($path, '/'));
}

/**
 * Helper: curated flagship programs.
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_programs(): array {
    return [
        [
            'title'    => 'Youth Skills Acquisition Project',
            'category' => 'Empowerment',
            'image'    => wdc_asset('images/program-skills.jpg'),
            'summary'  => 'Equipping Wakirike youth with practical vocational, technical, and entrepreneurial skills to build sustainable livelihoods and lift families out of poverty.',
        ],
        [
            'title'    => 'Maternal & Child Health Support',
            'category' => 'Healthcare',
            'image'    => wdc_asset('images/program-maternity.jpg'),
            'summary'  => 'Strengthening community maternity centers, maternal care access, and health outreach across Okrika, Ogu/Bolo, and Port Harcourt communities.',
        ],
        [
            'title'    => 'OBLWETFL Scholarship Program',
            'category' => 'Education',
            'image'    => wdc_asset('images/program-scholarship.jpg'),
            'summary'  => 'Investing in the next generation of Wakirike scholars through merit and need-based educational grants, mentorship, and academic excellence awards.',
        ],
        [
            'title'    => 'Wakirike Unity Concert',
            'category' => 'Culture & Unity',
            'image'    => wdc_asset('images/program-concert.jpg'),
            'summary'  => 'A flagship gathering uniting a 1,000-voice choir across denominations and Wakirike communities through classical, gospel, and folklore music.',
        ],
        [
            'title'    => 'Wakirike Development Summit',
            'category' => 'Governance & Strategy',
            'image'    => wdc_asset('images/program-summit.jpg'),
            'summary'  => 'Bringing together home and diaspora leaders, traditional institutions, and development partners to chart long-term socio-economic progress.',
        ],
        [
            'title'    => 'Community Safety & Civic Outreach',
            'category' => 'Community',
            'image'    => wdc_asset('images/program-safety.jpg'),
            'summary'  => 'Promoting community safety awareness, peacebuilding, and collaborative civic engagement across Wakirike and neighboring Rivers State communities.',
        ],
    ];
}

/**
 * Helper: gallery items loaded dynamically from wp-content/uploads/wakirike-gallery/
 * with automatic fallback to bundled theme gallery photos.
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_gallery_items(): array {
    $upload_dir = wp_upload_dir();
    $gal_dir    = trailingslashit($upload_dir['basedir']) . 'wakirike-gallery';
    $gal_url    = trailingslashit($upload_dir['baseurl']) . 'wakirike-gallery';

    $cat_labels = [
        'concert'    => 'Wakirike Unity Concert',
        'summit'     => 'Wakirike Development Summit',
        'skills'     => 'Youth Skills Acquisition',
        'maternity'  => 'Maternal & Child Health',
        'education'  => 'OBLWETFL Scholarships',
        'leadership' => 'Leadership & Secretariat',
        'community'  => 'Community & Safety Outreach',
    ];

    $items = [];
    if (is_dir($gal_dir)) {
        foreach ($cat_labels as $slug => $label) {
            $sub_dir = $gal_dir . '/' . $slug;
            if (!is_dir($sub_dir)) {
                continue;
            }
            $files = scandir($sub_dir);
            if (!is_array($files)) {
                continue;
            }
            $index = 0;
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                    continue;
                }
                $index++;
                $clean = preg_replace('/^(summit|skills-acquisition|maternity|oblwetfl-scholarship|professor-ajienka|office-handover|safety)-/i', '', pathinfo($file, PATHINFO_FILENAME));
                $clean = trim((string) preg_replace('/[-_]+/', ' ', (string) $clean));
                $is_generic_cam = (bool) preg_match('/^(IMG|DSC|WP|201\d|WhatsApp|\d+$)/i', $clean);
                $caption = $is_generic_cam ? "{$label} — Photo {$index}" : ucwords(strtolower($clean));

                $items[] = [
                    'src'     => $gal_url . '/' . $slug . '/' . rawurlencode($file),
                    'cat'     => $slug,
                    'caption' => $caption,
                ];
            }
        }
    }

    if (!empty($items)) {
        return $items;
    }

    return [
        ['src' => wdc_asset('images/program-summit.jpg'),        'cat' => 'summit',      'caption' => 'Wakirike Development Summit — Plenary Session'],
        ['src' => wdc_asset('images/gallery/summit-1.jpg'),      'cat' => 'summit',      'caption' => 'Community Leaders & Stakeholders at the Summit'],
        ['src' => wdc_asset('images/program-skills.jpg'),        'cat' => 'skills',      'caption' => 'Youth Skills Acquisition Training Cohort'],
        ['src' => wdc_asset('images/program-maternity.jpg'),     'cat' => 'maternity',   'caption' => 'Maternal & Child Health Facility Support'],
        ['src' => wdc_asset('images/program-scholarship.jpg'),   'cat' => 'education',   'caption' => 'OBLWETFL Scholarship Beneficiaries'],
        ['src' => wdc_asset('images/hero-unity-concert.jpg'),    'cat' => 'concert',     'caption' => 'Wakirike Unity Concert — Port Harcourt'],
        ['src' => wdc_asset('images/gallery-leadership-1.jpg'),  'cat' => 'leadership',  'caption' => 'Academic & Leadership Engagement'],
        ['src' => wdc_asset('images/program-safety.jpg'),        'cat' => 'community',   'caption' => 'Community Safety & Public Awareness Campaign'],
    ];
}

/**
 * Helper: pick a featured image URL for a news post (or authentic Wakirike fallback).
 */
function wdc_get_post_image(int $post_id): string {
    if (has_post_thumbnail($post_id)) {
        $url = get_the_post_thumbnail_url($post_id, 'large');
        if ($url) {
            return esc_url($url);
        }
    }
    $slug = (string) get_post_field('post_name', $post_id);
    if (str_contains($slug, 'concert')) {
        return wdc_asset('images/hero-unity-concert.jpg');
    }
    if (str_contains($slug, 'skills')) {
        return wdc_asset('images/program-skills.jpg');
    }
    if (str_contains($slug, 'summit') || str_contains($slug, 'report')) {
        return wdc_asset('images/program-summit.jpg');
    }
    return wdc_asset('images/about-secretariat.jpg');
}

/**
 * Helper: official PDF publications stored in wp-content/uploads/documents/.
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_publications(): array {
    $upload_dir = wp_upload_dir();
    $base_url   = trailingslashit($upload_dir['baseurl']) . 'documents/';

    $docs = [
        ['title' => '2017 Wakirike Unity Concert Press Release',       'year' => '2017', 'type' => 'Press Release',   'file' => '2017-Wakirike-Unity-Concert-Press-Release.pdf'],
        ['title' => '2016 Annual Report (v3)',                         'year' => '2016', 'type' => 'Annual Report',   'file' => '2016 Annual Reportv3.pdf'],
        ['title' => '2013/2014 Annual Report',                         'year' => '2014', 'type' => 'Annual Report',   'file' => 'Annual Report 201314.pdf'],
        ['title' => '2013 Annual Report',                              'year' => '2013', 'type' => 'Annual Report',   'file' => '2013-Annual-Report.pdf'],
        ['title' => '2012 Annual Report & Financials',                 'year' => '2012', 'type' => 'Financials',      'file' => '2012-Annual-Report-Financials.pdf'],
        ['title' => 'Report to Wakirike USA 2012 Convention',          'year' => '2012', 'type' => 'Diaspora Report', 'file' => 'Report-to-Wakirike-USA-2012-Convention.pdf'],
        ['title' => 'Wakirike Development Summit Report',              'year' => 'Summit', 'type' => 'Summit Report', 'file' => 'Copy of Summit Report.pdf'],
        ['title' => 'Coalition Promoters — Wakirike Needs You',        'year' => 'Brief', 'type' => 'Coalition Brief','file' => 'Coalition-Promoters-Wakirike-Needs-You.pdf'],
        ['title' => 'Wakirike Newsletter (December 2010)',             'year' => '2010', 'type' => 'Newsletter',      'file' => 'WAKIRIKE-NEWSLETTER-Dec2010-1.pdf'],
    ];

    foreach ($docs as &$doc) {
        $doc['url'] = $base_url . rawurlencode($doc['file']);
    }
    unset($doc);

    return $docs;
}

/**
 * Fallback navigation menu if none assigned yet.
 */
function wdc_fallback_menu(): void {
    $pages = [
        'Home'      => home_url('/'),
        'About Us'  => home_url('/about/'),
        'Programs'  => home_url('/programs/'),
        'Media'     => home_url('/media/'),
        'Gallery'   => home_url('/gallery/'),
        'Reports'   => home_url('/reports/'),
        'Advertise' => home_url('/advertise/'),
        'Tickets'   => home_url('/tickets/'),
        'News'      => home_url('/news/'),
        'Contact'   => home_url('/contact/'),
    ];
    echo '<ul>';
    foreach ($pages as $label => $url) {
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}
