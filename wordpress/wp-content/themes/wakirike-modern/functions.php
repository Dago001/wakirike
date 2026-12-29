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

define('WDC_THEME_VERSION', '1.2.0');

require_once get_template_directory() . '/inc/photo-manager.php';
require_once get_template_directory() . '/inc/employment-db.php';
require_once get_template_directory() . '/inc/members-db.php';
require_once get_template_directory() . '/inc/adverts-events.php';
require_once get_template_directory() . '/inc/cookie-consent.php';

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

    $css_ver = (string) (filemtime(get_stylesheet_directory() . '/style.css') ?: WDC_THEME_VERSION);
    $js_ver  = (string) (filemtime(get_template_directory() . '/assets/js/main.js') ?: WDC_THEME_VERSION);

    wp_enqueue_style(
        'wdc-style',
        get_stylesheet_uri(),
        ['wdc-google-fonts'],
        $css_ver
    );

    wp_enqueue_script(
        'wdc-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        $js_ver,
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
 * Image Performance & Automatic Web Optimization.
 * Caps huge uploads at 1600px and serves lightweight thumbnails for cards.
 */
add_filter('big_image_size_threshold', static fn(): int => 1600);
add_filter('jpeg_quality', static fn(): int => 82);
add_filter('wp_editor_set_quality', static fn(): int => 82);

/**
 * Preload Hero Slide 1 on the homepage for instant above-the-fold paint.
 */
function wdc_preload_hero_image(): void {
    if (!is_front_page() || !function_exists('wdc_get_hero_slides')) {
        return;
    }
    $slides = wdc_get_hero_slides();
    if (!empty($slides[0]['img'])) {
        $hero_url = wdc_fast_image_url($slides[0]['img'], 'large');
        echo '<link rel="preload" as="image" href="' . esc_url($hero_url) . '" fetchpriority="high">' . "\n";
    }
}
add_action('wp_head', 'wdc_preload_hero_image', 2);

/**
 * Resolve a full-size Media Library URL to a faster WordPress thumbnail size
 * (e.g. medium_large 768px) with transient caching (zero repeated DB queries).
 */
function wdc_fast_image_url(string $url, string $size = 'medium_large'): string {
    if ($url === '' || str_contains($url, '/themes/wakirike-modern/')) {
        return $url;
    }
    static $map = null;
    if ($map === null) {
        $cached = get_transient('wdc_fast_img_map');
        $map = is_array($cached) ? $cached : [];
    }
    $key = $size . '|' . $url;
    if (isset($map[$key])) {
        return $map[$key];
    }
    $att_id = attachment_url_to_postid($url);
    $resolved = $url;
    if ($att_id > 0) {
        $sized = wp_get_attachment_image_url($att_id, $size);
        if ($sized) {
            $resolved = $sized;
        }
    }
    $map[$key] = $resolved;
    set_transient('wdc_fast_img_map', $map, 12 * HOUR_IN_SECONDS);
    return $resolved;
}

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
    $saved = get_option('wdc_custom_programs', []);
    if (is_array($saved) && !empty($saved)) {
        return $saved;
    }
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
    $custom_gallery = get_option('wdc_custom_gallery_items', []);
    if (is_array($custom_gallery)) {
        foreach ($custom_gallery as $cg) {
            if (!empty($cg['src'])) {
                $items[] = [
                    'src'     => esc_url_raw((string) $cg['src']),
                    'cat'     => sanitize_key((string) ($cg['cat'] ?? 'community')),
                    'caption' => sanitize_text_field((string) ($cg['caption'] ?? 'Wakirike Community Photo')),
                ];
            }
        }
    }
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
        ['src' => wdc_asset('images/about-secretariat.jpg'),     'cat' => 'leadership',  'caption' => 'Wakirike Coalition Secretariat Handover'],
        ['src' => wdc_asset('images/program-skills.jpg'),        'cat' => 'skills',      'caption' => 'Youth Skills Acquisition Training Cohort'],
        ['src' => wdc_asset('images/program-maternity.jpg'),     'cat' => 'maternity',   'caption' => 'Maternal & Child Health Facility Support'],
        ['src' => wdc_asset('images/program-scholarship.jpg'),   'cat' => 'education',   'caption' => 'OBLWETFL Scholarship Beneficiaries'],
        ['src' => wdc_asset('images/hero-unity-concert.jpg'),    'cat' => 'concert',     'caption' => 'Wakirike Unity Concert — Port Harcourt'],
        ['src' => wdc_asset('images/program-concert.jpg'),       'cat' => 'concert',     'caption' => 'Unity Concert Team Visit to Sharks Stadium'],
        ['src' => wdc_asset('images/gallery-leadership-1.jpg'),  'cat' => 'leadership',  'caption' => 'Academic & Leadership Engagement'],
        ['src' => wdc_asset('images/program-safety.jpg'),        'cat' => 'community',   'caption' => 'Community Safety & Public Awareness Campaign'],
    ];
}

/**
 * Helper: pick a featured image URL for a news post (or authentic Wakirike fallback).
 */
function wdc_get_post_image(int $post_id, string $size = 'medium_large'): string {
    if (has_post_thumbnail($post_id)) {
        $url = get_the_post_thumbnail_url($post_id, $size) ?: get_the_post_thumbnail_url($post_id, 'large');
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
    echo '<ul>';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Home</a></li>';
    echo '<li><a href="' . esc_url(home_url('/about/')) . '">About</a></li>';
    echo '<li><a href="' . esc_url(home_url('/programs/')) . '">Programs</a></li>';
    echo '<li class="menu-item-has-children"><a href="' . esc_url(home_url('/media/')) . '">Media Hub</a>';
    echo '<ul class="sub-menu">';
    echo '<li><a href="' . esc_url(home_url('/media/')) . '">Media</a></li>';
    echo '<li><a href="' . esc_url(home_url('/gallery/')) . '">Gallery</a></li>';
    echo '<li><a href="' . esc_url(home_url('/news/')) . '">News</a></li>';
    echo '<li><a href="https://language.wakirike.org" target="_blank" rel="noopener noreferrer">Language App &rarr;</a></li>';
    echo '<li><a href="https://radio.wakirike.org/" target="_blank" rel="noopener noreferrer">Wàkìrìkè Radio &rarr;</a></li>';
    echo '</ul></li>';
    echo '<li class="menu-item-has-children"><a href="' . esc_url(home_url('/advertisements/')) . '">Advertise</a>';
    echo '<ul class="sub-menu">';
    echo '<li><a href="' . esc_url(home_url('/advertisements/')) . '">Advertisement</a></li>';
    echo '<li><a href="' . esc_url(home_url('/advertise/')) . '">Sponsorship Packages</a></li>';
    echo '</ul></li>';
    echo '<li><a href="' . esc_url(home_url('/reports/')) . '">Reports</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contact/')) . '">Contact</a></li>';
    echo '</ul>';
}

/**
 * Helper: rebuild the clean Wakirike Primary Menu with Media Hub dropdown.
 */
function wdc_build_primary_menu(int $home_id, int $about_id, int $programs_id, int $media_id, int $gallery_id, int $advertise_id, int $tickets_id, int $reports_id, int $news_id, int $contact_id): int {
    $menu_name = 'Wakirike Primary Menu';
    $menu_obj  = wp_get_nav_menu_object($menu_name);
    if ($menu_obj) {
        wp_delete_nav_menu($menu_obj->term_id);
    }
    $menu_id = (int) wp_create_nav_menu($menu_name);

    $add_page = static function (string $label, int $pid, int $parent_id = 0) use ($menu_id): int {
        if ($pid <= 0) {
            return 0;
        }
        return (int) wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title'     => $label,
            'menu-item-object-id' => $pid,
            'menu-item-object'    => 'page',
            'menu-item-type'      => 'post_type',
            'menu-item-parent-id' => $parent_id,
            'menu-item-status'    => 'publish',
        ]);
    };

    $add_custom = static function (string $label, string $url, int $parent_id = 0, string $target = '') use ($menu_id): int {
        return (int) wp_update_nav_menu_item($menu_id, 0, [
            'menu-item-title'     => $label,
            'menu-item-url'       => $url,
            'menu-item-type'      => 'custom',
            'menu-item-parent-id' => $parent_id,
            'menu-item-target'    => $target,
            'menu-item-status'    => 'publish',
        ]);
    };

    $add_page('Home', $home_id);
    $add_page('About', $about_id);
    $add_page('Programs', $programs_id);

    // Media Hub dropdown parent
    $hub_id = $add_custom('Media Hub', home_url('/media/'));
    $add_page('Media', $media_id, $hub_id);
    $add_page('Gallery', $gallery_id, $hub_id);
    $add_page('News', $news_id, $hub_id);
    $add_custom('Language App', 'https://language.wakirike.org', $hub_id, '_blank');
    $add_custom('Wàkìrìkè Radio', 'https://radio.wakirike.org/', $hub_id, '_blank');

    // Advertise dropdown parent (Advertisement + Sponsorship Packages)
    $adverts_page_id = (int) (get_page_by_path('advertisements', OBJECT, 'page')->ID ?? 0);
    $adv_hub_id = $add_custom('Advertise', home_url('/advertisements/'));
    if ($adverts_page_id > 0) {
        $add_page('Advertisement', $adverts_page_id, $adv_hub_id);
    } else {
        $add_custom('Advertisement', home_url('/advertisements/'), $adv_hub_id);
    }
    $add_page('Sponsorship Packages', $advertise_id, $adv_hub_id);
    // Tickets hidden for now — re-enable when next event launches
    $add_page('Reports', $reports_id);
    $add_page('Contact', $contact_id);

    $locations = get_theme_mod('nav_menu_locations', []);
    if (!is_array($locations)) {
        $locations = [];
    }
    $locations['primary'] = $menu_id;
    set_theme_mod('nav_menu_locations', $locations);

    return $menu_id;
}

/**
 * Safe 1-Click Setup helper: creates any missing Wakirike pages, configures
 * Homepage/News/Permalinks, and assigns the clean Wakirike Primary Menu
 * without deleting existing posts or pages.
 */
function wdc_run_one_click_setup(): array {
    $upsert = static function (string $slug, string $title, string $content = '', string $excerpt = ''): int {
        $existing = get_page_by_path($slug, OBJECT, 'page');
        if ($existing) {
            if ($existing->post_status !== 'publish') {
                wp_update_post(['ID' => $existing->ID, 'post_status' => 'publish']);
            }
            return (int) $existing->ID;
        }
        return (int) wp_insert_post([
            'post_title'   => $title,
            'post_name'    => $slug,
            'post_content' => $content,
            'post_excerpt' => $excerpt,
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ]);
    };

    $about_html = '<h2>Our Origin &amp; Mission</h2>'
        . '<p><strong>Wakirike Development Coalition (WDC)</strong> was established in Maryland, USA on 29th May 2010 as a worldwide, apolitical and non-partisan development organisation with a clear mission: <em>&ldquo;to lift our people out of poverty on the road to prosperity one family at a time.&rdquo;</em></p>'
        . '<h2>Communities We Serve</h2>'
        . '<p>Rooted in the heritage and resilience of the Wakirike nation (<em>...ama ibi gose</em>), the coalition connects diaspora chapters and home-based teams across <strong>Okrika</strong>, <strong>Ogu/Bolo</strong>, and <strong>Port Harcourt</strong> Local Government Areas of Rivers State, Nigeria.</p>'
        . '<h2>Our Core Pillars</h2>'
        . '<ul><li><strong>Youth Skills Acquisition:</strong> Equipping young people with vocational and enterprise skills.</li>'
        . '<li><strong>OBLWETFL Scholarships:</strong> Supporting academic excellence.</li>'
        . '<li><strong>Maternal &amp; Child Health:</strong> Strengthening community maternity care.</li>'
        . '<li><strong>Culture, Peace &amp; Unity:</strong> Wakirike Unity Concert &amp; Development Summits.</li></ul>';

    $home_id      = $upsert('home', 'Home');
    $about_id     = $upsert('about', 'About Us', $about_html, 'Established in May 2010 to lift Wakirike communities out of poverty, one family at a time.');
    $programs_id  = $upsert('programs', 'Programs');
    $media_id     = $upsert('media', 'Media');
    $gallery_id   = $upsert('gallery', 'Gallery');
    $advertise_id = $upsert('advertise', 'Advertise');
    $tickets_id   = $upsert('tickets', 'Tickets');
    $reports_id   = $upsert('reports', 'Reports');
    $news_id      = $upsert('news', 'News');
    $donate_id    = $upsert('donate', 'Donate');
    $contact_id   = $upsert('contact', 'Contact');

    update_option('show_on_front', 'page');
    update_option('page_on_front', $home_id);
    update_option('page_for_posts', $news_id);

    $menu_id = wdc_build_primary_menu(
        $home_id,
        $about_id,
        $programs_id,
        $media_id,
        $gallery_id,
        $advertise_id,
        $tickets_id,
        $reports_id,
        $news_id,
        $contact_id
    );
    flush_rewrite_rules();

    return [
        'home' => $home_id,
        'news' => $news_id,
        'menu' => $menu_id,
    ];
}

/**
 * Admin page: Appearance -> Wakirike Setup (1-click setup for live site).
 */
function wdc_register_setup_page(): void {
    add_theme_page(
        __('Wakirike 1-Click Setup', 'wakirike-modern'),
        __('Wakirike Setup', 'wakirike-modern'),
        'manage_options',
        'wdc-setup',
        'wdc_render_setup_page'
    );
}
add_action('admin_menu', 'wdc_register_setup_page');

function wdc_render_setup_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }
    $done = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_setup_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_setup_nonce'])), 'wdc_run_setup')) {
            wdc_run_one_click_setup();
            $done = 'All Wakirike pages, Homepage/News settings, and the Media Hub dropdown Primary Menu are now active.';
        }
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_menu_only_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_menu_only_nonce'])), 'wdc_update_menu_only')) {
            $id_of = static fn(string $slug): int => (int) (get_page_by_path($slug, OBJECT, 'page')->ID ?? 0);
            wdc_build_primary_menu(
                $id_of('home'),
                $id_of('about') ?: $id_of('about-us'),
                $id_of('programs'),
                $id_of('media'),
                $id_of('gallery'),
                $id_of('advertise'),
                $id_of('tickets'),
                $id_of('reports'),
                $id_of('news'),
                $id_of('contact')
            );
            do_action('litespeed_purge_all');
            $done = 'Navigation menu updated with the Media Hub dropdown (Media, Gallery, News, Language App, Wàkìrìkè Radio) and cache cleared!';
        }
    }
    echo '<div class="wrap"><h1>Wakirike Modern — 1-Click Live Site Setup</h1>';
    if ($done !== '') {
        echo '<div class="notice notice-success"><p><strong>Done!</strong> ' . esc_html($done) . ' <a href="' . esc_url(home_url('/')) . '" target="_blank">View Live Site &rarr;</a></p></div>';
    }
    echo '<h2>Update Header Menu Only (Recommended for Live Site)</h2>';
    echo '<p>Updates your top navigation menu to group <strong>Media</strong>, <strong>Gallery</strong>, <strong>News</strong>, <strong>Language App</strong>, and <strong>Wàkìrìkè Radio</strong> under a <strong>Media Hub</strong> dropdown. Does not touch any posts or pages.</p>';
    echo '<form method="post" style="margin-bottom:24px;">';
    wp_nonce_field('wdc_update_menu_only', 'wdc_menu_only_nonce');
    submit_button('Update Navigation Menu (Media Hub Dropdown)', 'primary');
    echo '</form><hr>';
    echo '<h2>Full Initial Setup</h2>';
    echo '<p>Creates any missing Wakirike pages, sets <strong>Home</strong> as Homepage and <strong>News</strong> as Posts page, and activates the clean <strong>Wakirike Primary Menu</strong>.</p>';
    echo '<form method="post">';
    wp_nonce_field('wdc_run_setup', 'wdc_setup_nonce');
    submit_button('Run Full 1-Click Wakirike Setup', 'secondary');
    echo '</form></div>';
}
