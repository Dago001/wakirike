<?php
/**
 * Wakirike Photos Admin Manager (WordPress Sidebar: "Wakirike Photos")
 * Lets admins upload/change Hero Slides, Flagship Program photos, and Gallery photos
 * directly from WordPress Media Library with zero cPanel access needed.
 *
 * @package Wakirike_Modern
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Default Hero Slides (used until customized in Wakirike Photos).
 *
 * @return array<int, array<string, string>>
 */
function wdc_default_hero_slides(): array {
    return [
        ['img' => wdc_asset('images/hero-unity-concert.jpg'),  'title' => 'Wakirike Unity Concert of 1,000 Voices'],
        ['img' => wdc_asset('images/program-skills.jpg'),      'title' => 'Youth Skills Acquisition Project'],
        ['img' => wdc_asset('images/program-summit.jpg'),      'title' => 'Wakirike Development Summit'],
        ['img' => wdc_asset('images/program-maternity.jpg'),   'title' => 'Maternal & Child Health Support'],
        ['img' => wdc_asset('images/program-scholarship.jpg'), 'title' => 'OBLWETFL Scholarship Program'],
    ];
}

/**
 * Active Hero Slides (admin-managed with automatic fallback to defaults).
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_hero_slides(): array {
    $saved = get_option('wdc_hero_slides', []);
    if (is_array($saved) && !empty($saved)) {
        $valid = [];
        foreach ($saved as $row) {
            if (!empty($row['img'])) {
                $valid[] = [
                    'img'   => esc_url_raw((string) $row['img']),
                    'title' => sanitize_text_field((string) ($row['title'] ?? 'Wakirike Development Coalition')),
                ];
            }
        }
        if (!empty($valid)) {
            return $valid;
        }
    }
    return wdc_default_hero_slides();
}

/**
 * Gallery category labels shared by admin manager and frontend.
 *
 * @return array<string, string>
 */
function wdc_gallery_categories(): array {
    return [
        'concert'    => 'Unity Concert',
        'summit'     => 'Development Summit',
        'skills'     => 'Youth Skills',
        'maternity'  => 'Maternity & Health',
        'education'  => 'Scholarships',
        'leadership' => 'Leadership & Secretariat',
        'community'  => 'Community & Safety',
    ];
}

/**
 * Active Homepage "Who We Are" featured photo.
 */
function wdc_get_home_about_image(): string {
    $saved = esc_url_raw((string) get_option('wdc_home_about_image', ''));
    return $saved !== '' ? $saved : wdc_asset('images/about-secretariat.jpg');
}

/**
 * Active About Us Leadership / Team Bios.
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_about_bios(): array {
    return wdc_read_bios_option('wdc_about_bios');
}

/**
 * Active About Us Community Leaders & Bios (Home & Diaspora).
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_community_leaders_bios(): array {
    return wdc_read_bios_option('wdc_community_leaders_bios');
}

/**
 * Active About Us Wakirike Digital Leaders & Bios.
 *
 * @return array<int, array<string, string>>
 */
function wdc_get_digital_leaders_bios(): array {
    return wdc_read_bios_option('wdc_digital_leaders_bios');
}

/**
 * Shared reader for bio card options.
 *
 * @return array<int, array<string, string>>
 */
function wdc_read_bios_option(string $option_key): array {
    $saved = get_option($option_key, []);
    if (!is_array($saved)) {
        return [];
    }
    $clean = [];
    foreach ($saved as $row) {
        if (!empty($row['name']) || !empty($row['photo'])) {
            $clean[] = [
                'name'  => sanitize_text_field((string) ($row['name'] ?? '')),
                'role'  => sanitize_text_field((string) ($row['role'] ?? '')),
                'photo' => esc_url_raw((string) ($row['photo'] ?? '')),
                'bio'   => sanitize_textarea_field((string) ($row['bio'] ?? '')),
            ];
        }
    }
    return $clean;
}

/**
 * Active Popup Advertisement configuration.
 *
 * @return array<string, mixed>
 */
function wdc_get_ad_popup_config(): array {
    $defaults = [
        'enabled'     => false,
        'campaign_id' => 'wdc-ad-2026-1',
        'badge'       => 'Featured Announcement',
        'title'       => 'Advertise With Wakirike Development Coalition',
        'message'     => 'Promote your brand, event, or community initiative across wakirike.org, Wàkìrìkè Sè Radio, and our global diaspora network.',
        'image'       => wdc_asset('images/hero-unity-concert.jpg'),
        'cta_label'   => 'View Advert Packages',
        'cta_url'     => home_url('/advertise/'),
        'delay'       => 3,
        'frequency'   => 'session',
    ];
    $saved = get_option('wdc_ad_popup_config', []);
    if (!is_array($saved)) {
        return $defaults;
    }
    return array_merge($defaults, $saved);
}

/**
 * Register top-level "Wakirike Photos" menu in WordPress Admin Sidebar.
 */
function wdc_register_photos_menu(): void {
    add_menu_page(
        __('Wakirike Photos Manager', 'wakirike-modern'),
        __('Wakirike Photos', 'wakirike-modern'),
        'manage_options',
        'wdc-photos',
        'wdc_render_photos_page',
        'dashicons-images-alt2',
        26
    );
}
add_action('admin_menu', 'wdc_register_photos_menu');

/**
 * Enqueue WordPress Media Library scripts on the Wakirike Photos admin page.
 */
function wdc_enqueue_photos_admin_assets(string $hook): void {
    if ($hook !== 'toplevel_page_wdc-photos') {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('jquery-ui-sortable');
}
add_action('admin_enqueue_scripts', 'wdc_enqueue_photos_admin_assets');

/**
 * Render and process the Wakirike Photos admin screen.
 */
function wdc_render_photos_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $notice = '';

    // 1. Handle Hero Slides Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_hero_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_hero_nonce'])), 'wdc_save_hero')) {
            $imgs   = isset($_POST['hero_img']) && is_array($_POST['hero_img']) ? wp_unslash($_POST['hero_img']) : [];
            $titles = isset($_POST['hero_title']) && is_array($_POST['hero_title']) ? wp_unslash($_POST['hero_title']) : [];
            $clean  = [];
            foreach ($imgs as $i => $url) {
                $url = esc_url_raw(trim((string) $url));
                if ($url !== '') {
                    $clean[] = [
                        'img'   => $url,
                        'title' => sanitize_text_field((string) ($titles[$i] ?? 'Wakirike Development Coalition')),
                    ];
                }
            }
            update_option('wdc_hero_slides', $clean);
            if (isset($_POST['home_about_img'])) {
                update_option('wdc_home_about_image', esc_url_raw(trim((string) wp_unslash($_POST['home_about_img']))));
            }
            do_action('litespeed_purge_all');
            $notice = 'Homepage Hero slides & Who We Are photo saved and cache cleared!';
        }
    }

    // 2. Handle Flagship Programs Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_programs_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_programs_nonce'])), 'wdc_save_programs')) {
            $p_imgs  = isset($_POST['prog_img']) && is_array($_POST['prog_img']) ? wp_unslash($_POST['prog_img']) : [];
            $p_title = isset($_POST['prog_title']) && is_array($_POST['prog_title']) ? wp_unslash($_POST['prog_title']) : [];
            $p_cat   = isset($_POST['prog_cat']) && is_array($_POST['prog_cat']) ? wp_unslash($_POST['prog_cat']) : [];
            $p_sum   = isset($_POST['prog_summary']) && is_array($_POST['prog_summary']) ? wp_unslash($_POST['prog_summary']) : [];
            $clean   = [];
            foreach ($p_title as $i => $t) {
                $clean[] = [
                    'title'    => sanitize_text_field((string) $t),
                    'category' => sanitize_text_field((string) ($p_cat[$i] ?? '')),
                    'image'    => esc_url_raw((string) ($p_imgs[$i] ?? '')),
                    'summary'  => sanitize_textarea_field((string) ($p_sum[$i] ?? '')),
                ];
            }
            update_option('wdc_custom_programs', $clean);
            do_action('litespeed_purge_all');
            $notice = 'Flagship Community Program photos and details saved and cache cleared!';
        }
    }

    // 3. Handle Add Gallery Photo
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_gallery_add_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_gallery_add_nonce'])), 'wdc_add_gallery_photo')) {
            $src = esc_url_raw(trim((string) wp_unslash($_POST['gal_img'] ?? '')));
            $cat = sanitize_key((string) wp_unslash($_POST['gal_cat'] ?? 'community'));
            $cap = sanitize_text_field((string) wp_unslash($_POST['gal_caption'] ?? ''));
            $cats = wdc_gallery_categories();
            if (!isset($cats[$cat])) {
                $cat = 'community';
            }
            if ($src !== '') {
                $existing = get_option('wdc_custom_gallery_items', []);
                if (!is_array($existing)) {
                    $existing = [];
                }
                array_unshift($existing, [
                    'id'      => uniqid('wdc_', true),
                    'src'     => $src,
                    'cat'     => $cat,
                    'caption' => $cap !== '' ? $cap : $cats[$cat],
                ]);
                update_option('wdc_custom_gallery_items', $existing);
                $notice = 'New photo added to the Community Photo Gallery!';
            }
        }
    }

    // 4. Handle Delete Admin-Added Gallery Photo
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_gallery_del_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_gallery_del_nonce'])), 'wdc_del_gallery_photo')) {
            $del_id   = sanitize_text_field((string) wp_unslash($_POST['del_id'] ?? ''));
            $existing = get_option('wdc_custom_gallery_items', []);
            if (is_array($existing)) {
                $filtered = array_values(array_filter($existing, static fn($item): bool => ($item['id'] ?? '') !== $del_id));
                update_option('wdc_custom_gallery_items', $filtered);
                $notice = 'Photo removed from Community Photo Gallery.';
            }
        }
    }

    // 5. Handle Popup Advertisement Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_ad_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_ad_nonce'])), 'wdc_save_ad_popup')) {
            $freq = sanitize_key((string) wp_unslash($_POST['ad_frequency'] ?? 'session'));
            if (!in_array($freq, ['session', 'campaign', 'always'], true)) {
                $freq = 'session';
            }
            $delay = max(0, min(30, (int) ($_POST['ad_delay'] ?? 3)));
            $ad_cfg = [
                'enabled'     => !empty($_POST['ad_enabled']),
                'campaign_id' => sanitize_text_field((string) wp_unslash($_POST['ad_campaign_id'] ?? 'wdc-ad-2026-1')),
                'badge'       => sanitize_text_field((string) wp_unslash($_POST['ad_badge'] ?? 'Featured Announcement')),
                'title'       => sanitize_text_field((string) wp_unslash($_POST['ad_title'] ?? '')),
                'message'     => sanitize_textarea_field((string) wp_unslash($_POST['ad_message'] ?? '')),
                'image'       => esc_url_raw((string) wp_unslash($_POST['ad_image'] ?? '')),
                'cta_label'   => sanitize_text_field((string) wp_unslash($_POST['ad_cta_label'] ?? '')),
                'cta_url'     => esc_url_raw((string) wp_unslash($_POST['ad_cta_url'] ?? '')),
                'delay'       => $delay,
                'frequency'   => $freq,
            ];
            update_option('wdc_ad_popup_config', $ad_cfg);
            do_action('litespeed_purge_all');
            $notice = 'Popup Advertisement settings saved and cache cleared!';
        }
    }

    // 6. Handle About Us Bios & Photos Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_bios_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_bios_nonce'])), 'wdc_save_bios')) {
            $b_names  = isset($_POST['bio_name']) && is_array($_POST['bio_name']) ? wp_unslash($_POST['bio_name']) : [];
            $b_roles  = isset($_POST['bio_role']) && is_array($_POST['bio_role']) ? wp_unslash($_POST['bio_role']) : [];
            $b_photos = isset($_POST['bio_photo']) && is_array($_POST['bio_photo']) ? wp_unslash($_POST['bio_photo']) : [];
            $b_texts  = isset($_POST['bio_text']) && is_array($_POST['bio_text']) ? wp_unslash($_POST['bio_text']) : [];
            $clean    = [];
            foreach ($b_names as $i => $n) {
                $name  = sanitize_text_field((string) $n);
                $photo = esc_url_raw(trim((string) ($b_photos[$i] ?? '')));
                if ($name !== '' || $photo !== '') {
                    $clean[] = [
                        'name'  => $name,
                        'role'  => sanitize_text_field((string) ($b_roles[$i] ?? '')),
                        'photo' => $photo,
                        'bio'   => sanitize_textarea_field((string) ($b_texts[$i] ?? '')),
                    ];
                }
            }
            update_option('wdc_about_bios', $clean);
            do_action('litespeed_purge_all');
            $notice = 'About Us Leadership & Bios saved and cache cleared! Open your About Us page to view.';
        }
    }

    // 7. Handle Community Leaders & Bios (Home & Diaspora) Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_community_bios_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_community_bios_nonce'])), 'wdc_save_community_bios')) {
            $c_names  = isset($_POST['cbio_name']) && is_array($_POST['cbio_name']) ? wp_unslash($_POST['cbio_name']) : [];
            $c_roles  = isset($_POST['cbio_role']) && is_array($_POST['cbio_role']) ? wp_unslash($_POST['cbio_role']) : [];
            $c_photos = isset($_POST['cbio_photo']) && is_array($_POST['cbio_photo']) ? wp_unslash($_POST['cbio_photo']) : [];
            $c_texts  = isset($_POST['cbio_text']) && is_array($_POST['cbio_text']) ? wp_unslash($_POST['cbio_text']) : [];
            $clean    = [];
            foreach ($c_names as $i => $n) {
                $name  = sanitize_text_field((string) $n);
                $photo = esc_url_raw(trim((string) ($c_photos[$i] ?? '')));
                if ($name !== '' || $photo !== '') {
                    $clean[] = [
                        'name'  => $name,
                        'role'  => sanitize_text_field((string) ($c_roles[$i] ?? '')),
                        'photo' => $photo,
                        'bio'   => sanitize_textarea_field((string) ($c_texts[$i] ?? '')),
                    ];
                }
            }
            update_option('wdc_community_leaders_bios', $clean);
            do_action('litespeed_purge_all');
            $notice = 'Community Leaders & Bios (Home & Diaspora) saved and cache cleared!';
        }
    }

    // 8. Handle Wakirike Digital Leaders & Bios Save
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['wdc_digital_bios_nonce'])) {
        if (wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_digital_bios_nonce'])), 'wdc_save_digital_bios')) {
            $d_names  = isset($_POST['dbio_name']) && is_array($_POST['dbio_name']) ? wp_unslash($_POST['dbio_name']) : [];
            $d_roles  = isset($_POST['dbio_role']) && is_array($_POST['dbio_role']) ? wp_unslash($_POST['dbio_role']) : [];
            $d_photos = isset($_POST['dbio_photo']) && is_array($_POST['dbio_photo']) ? wp_unslash($_POST['dbio_photo']) : [];
            $d_texts  = isset($_POST['dbio_text']) && is_array($_POST['dbio_text']) ? wp_unslash($_POST['dbio_text']) : [];
            $clean    = [];
            foreach ($d_names as $i => $n) {
                $name  = sanitize_text_field((string) $n);
                $photo = esc_url_raw(trim((string) ($d_photos[$i] ?? '')));
                if ($name !== '' || $photo !== '') {
                    $clean[] = [
                        'name'  => $name,
                        'role'  => sanitize_text_field((string) ($d_roles[$i] ?? '')),
                        'photo' => $photo,
                        'bio'   => sanitize_textarea_field((string) ($d_texts[$i] ?? '')),
                    ];
                }
            }
            update_option('wdc_digital_leaders_bios', $clean);
            do_action('litespeed_purge_all');
            $notice = 'Wakirike Digital Leaders & Bios saved and cache cleared! Open your About Us page to view.';
        }
    }

    $hero_slides   = wdc_get_hero_slides();
    $home_about_img = wdc_get_home_about_image();
    $programs      = wdc_get_programs();
    $ad_cfg        = wdc_get_ad_popup_config();
    $about_bios     = wdc_get_about_bios();
    $community_bios = wdc_get_community_leaders_bios();
    $digital_bios   = wdc_get_digital_leaders_bios();
    $custom_photos = get_option('wdc_custom_gallery_items', []);
    if (!is_array($custom_photos)) {
        $custom_photos = [];
    }
    $cats = wdc_gallery_categories();
    ?>
    <div class="wrap">
      <h1>Wakirike Photos Manager</h1>
      <p>Upload and manage your <strong>Hero Slides</strong>, <strong>Flagship Community Program photos</strong>, and <strong>Community Photo Gallery</strong> directly from WordPress Media Library.</p>

      <?php if ($notice !== '') : ?>
        <div class="notice notice-success is-dismissible"><p><strong><?php echo esc_html($notice); ?></strong></p></div>
      <?php endif; ?>

      <style>
        .wdc-admin-card { background:#fff; border:1px solid #dcdcde; border-radius:8px; padding:20px; margin:20px 0; max-width:1100px; }
        .wdc-admin-row { display:grid; grid-template-columns:140px 1fr auto; gap:16px; align-items:center; padding:12px 0; border-bottom:1px solid #f0f0f1; background:#fff; }
        .wdc-admin-row.ui-sortable-helper { box-shadow:0 8px 24px rgba(0,0,0,0.12); border:1px solid #2271b1; padding:12px; border-radius:6px; }
        .wdc-drag-handle { cursor:grab; color:#646970; font-size:12px; font-weight:600; text-align:center; padding:3px 6px; border:1px dashed #c3c4c7; border-radius:4px; background:#f6f7f7; user-select:none; }
        .wdc-move-group { display:grid; grid-template-columns:1fr 1fr; gap:4px; }
        .wdc-admin-thumb { width:140px; height:92px; object-fit:cover; border-radius:6px; border:1px solid #ddd; background:#f6f7f7; }
        .wdc-admin-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(190px, 1fr)); gap:14px; margin-top:16px; }
        .wdc-gal-tile { border:1px solid #dcdcde; border-radius:8px; overflow:hidden; background:#fff; }
        .wdc-gal-tile img { width:100%; height:130px; object-fit:cover; display:block; }
        .wdc-gal-tile-body { padding:10px; font-size:12px; }
      </style>

      <!-- SECTION 1: HERO SLIDES -->
      <div class="wdc-admin-card">
        <h2>1. Homepage Hero Sliding Background Photos</h2>
        <p class="description">These photos crossfade across the top hero section of your homepage. Click <strong>Choose Photo</strong> to upload or pick from your Media Library.</p>
        <form method="post">
          <?php wp_nonce_field('wdc_save_hero', 'wdc_hero_nonce'); ?>
          <div id="wdc-hero-rows">
            <?php foreach ($hero_slides as $slide) : ?>
              <div class="wdc-admin-row" data-slide-row>
                <img class="wdc-admin-thumb" src="<?php echo esc_url($slide['img']); ?>" alt="" data-preview>
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:4px;">Slide Caption ("Now showing: ...")</label>
                  <input type="text" name="hero_title[]" value="<?php echo esc_attr($slide['title']); ?>" class="regular-text" style="width:100%; margin-bottom:8px;">
                  <input type="url" name="hero_img[]" value="<?php echo esc_url($slide['img']); ?>" class="regular-text" style="width:100%;" placeholder="Image URL" data-url-input>
                </div>
                <div style="display:flex; flex-direction:column; gap:6px;">
                  <button type="button" class="button wdc-pick-media">Choose Photo</button>
                  <button type="button" class="button button-link-delete wdc-remove-row">Remove</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <hr style="margin:18px 0;">
          <h3 style="margin:0 0 6px;">Homepage &ldquo;Who We Are&rdquo; Photo</h3>
          <p class="description">The featured photo next to &ldquo;A Global Coalition Rooted in Wakirike Heritage&rdquo; on the homepage.</p>
          <div class="wdc-admin-row" style="border-bottom:none;">
            <img class="wdc-admin-thumb" src="<?php echo esc_url($home_about_img); ?>" alt="" data-preview>
            <div>
              <input type="url" name="home_about_img" value="<?php echo esc_url($home_about_img); ?>" class="regular-text" style="width:100%;" placeholder="Click Choose Photo ->" data-url-input>
            </div>
            <div>
              <button type="button" class="button wdc-pick-media">Choose Photo</button>
            </div>
          </div>

          <p style="margin-top:14px;">
            <button type="button" class="button" id="wdc-add-hero-slide">+ Add Another Hero Slide</button>
            <button type="submit" class="button button-primary" style="margin-left:8px;">Save Hero &amp; Who We Are Photos</button>
          </p>
        </form>
      </div>

      <!-- SECTION 2: FLAGSHIP COMMUNITY PROGRAMS -->
      <div class="wdc-admin-card">
        <h2>2. Flagship Community Programs Photos</h2>
        <p class="description">Update any of the 6 Flagship Program card photos, titles, badges, or summaries (updates both Home and Programs pages).</p>
        <form method="post">
          <?php wp_nonce_field('wdc_save_programs', 'wdc_programs_nonce'); ?>
          <?php foreach ($programs as $prog) : ?>
            <div class="wdc-admin-row">
              <img class="wdc-admin-thumb" src="<?php echo esc_url($prog['image']); ?>" alt="" data-preview>
              <div>
                <div style="display:grid; grid-template-columns:2fr 1fr; gap:8px; margin-bottom:6px;">
                  <input type="text" name="prog_title[]" value="<?php echo esc_attr($prog['title']); ?>" placeholder="Program Title">
                  <input type="text" name="prog_cat[]" value="<?php echo esc_attr($prog['category']); ?>" placeholder="Category Badge">
                </div>
                <input type="url" name="prog_img[]" value="<?php echo esc_url($prog['image']); ?>" style="width:100%; margin-bottom:6px;" placeholder="Image URL" data-url-input>
                <textarea name="prog_summary[]" rows="2" style="width:100%;"><?php echo esc_textarea($prog['summary']); ?></textarea>
              </div>
              <div>
                <button type="button" class="button wdc-pick-media">Choose Photo</button>
              </div>
            </div>
          <?php endforeach; ?>
          <p style="margin-top:14px;">
            <button type="submit" class="button button-primary">Save Program Photos</button>
          </p>
        </form>
      </div>

      <!-- SECTION 3: ADD NEW COMMUNITY GALLERY PHOTOS -->
      <div class="wdc-admin-card">
        <h2>3. Add New Photos to Community Photo Gallery</h2>
        <p class="description">Photos added here automatically appear at the top of your <strong>Community Photo Gallery</strong> (alongside your existing 92 archive photos).</p>
        <form method="post" style="display:grid; grid-template-columns:140px 1fr auto; gap:16px; align-items:end; padding:12px 0;">
          <?php wp_nonce_field('wdc_add_gallery_photo', 'wdc_gallery_add_nonce'); ?>
          <img class="wdc-admin-thumb" src="<?php echo esc_url(wdc_asset('images/hero-unity-concert.jpg')); ?>" alt="" data-preview>
          <div>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px;">
              <div>
                <label style="display:block; font-weight:600; margin-bottom:3px;">Category</label>
                <select name="gal_cat" style="width:100%;">
                  <?php foreach ($cats as $slug => $label) : ?>
                    <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($label); ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label style="display:block; font-weight:600; margin-bottom:3px;">Caption</label>
                <input type="text" name="gal_caption" style="width:100%;" placeholder="e.g. 2026 Youth Skills Graduation">
              </div>
            </div>
            <input type="url" name="gal_img" required style="width:100%;" placeholder="Click 'Select / Upload Photo' ->" data-url-input>
          </div>
          <div style="display:flex; flex-direction:column; gap:6px;">
            <button type="button" class="button wdc-pick-media">Select / Upload Photo</button>
            <button type="submit" class="button button-primary">Add to Gallery</button>
          </div>
        </form>

        <?php if (!empty($custom_photos)) : ?>
          <h3 style="margin-top:20px;">Photos Added via WordPress Admin (<?php echo esc_html((string) count($custom_photos)); ?>)</h3>
          <div class="wdc-admin-grid">
            <?php foreach ($custom_photos as $item) : ?>
              <div class="wdc-gal-tile">
                <img src="<?php echo esc_url((string) $item['src']); ?>" alt="<?php echo esc_attr((string) $item['caption']); ?>">
                <div class="wdc-gal-tile-body">
                  <strong><?php echo esc_html((string) $item['caption']); ?></strong><br>
                  <span style="color:#646970;"><?php echo esc_html($cats[$item['cat']] ?? (string) $item['cat']); ?></span>
                  <form method="post" style="margin-top:6px;">
                    <?php wp_nonce_field('wdc_del_gallery_photo', 'wdc_gallery_del_nonce'); ?>
                    <input type="hidden" name="del_id" value="<?php echo esc_attr((string) ($item['id'] ?? '')); ?>">
                    <button type="submit" class="button button-small button-link-delete">Remove</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- SECTION 4: PROFESSIONAL POPUP ADVERTISEMENT MANAGER -->
      <div class="wdc-admin-card">
        <h2>4. Popup Advertisement Banner (Center-Screen Modal)</h2>
        <p class="description">Display a professional full-flyer popup advertisement to visitors (great for sponsor banners, event flyers, or coalition campaigns). Upload any flyer image from your Media Library.</p>
        <form method="post">
          <?php wp_nonce_field('wdc_save_ad_popup', 'wdc_ad_nonce'); ?>
          <p style="margin-bottom:14px;">
            <label style="font-weight:700; font-size:14px;">
              <input type="checkbox" name="ad_enabled" value="1" <?php checked(!empty($ad_cfg['enabled'])); ?>>
              Enable Popup Advertisement on Website
            </label>
          </p>

          <div class="wdc-admin-row" style="border-bottom:none;">
            <img class="wdc-admin-thumb" style="height:120px;" src="<?php echo esc_url((string) $ad_cfg['image']); ?>" alt="" data-preview>
            <div>
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px;">
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:3px;">Badge Label</label>
                  <input type="text" name="ad_badge" value="<?php echo esc_attr((string) $ad_cfg['badge']); ?>" style="width:100%;" placeholder="e.g. Sponsored / Special Event">
                </div>
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:3px;">Campaign ID (change to re-show)</label>
                  <input type="text" name="ad_campaign_id" value="<?php echo esc_attr((string) $ad_cfg['campaign_id']); ?>" style="width:100%;">
                </div>
              </div>
              <label style="display:block; font-weight:600; margin-bottom:3px;">Advert Headline</label>
              <input type="text" name="ad_title" value="<?php echo esc_attr((string) $ad_cfg['title']); ?>" style="width:100%; margin-bottom:8px;">
              <label style="display:block; font-weight:600; margin-bottom:3px;">Advert Flyer / Banner Image URL</label>
              <input type="url" name="ad_image" value="<?php echo esc_url((string) $ad_cfg['image']); ?>" style="width:100%; margin-bottom:8px;" data-url-input>
              <label style="display:block; font-weight:600; margin-bottom:3px;">Short Message</label>
              <textarea name="ad_message" rows="2" style="width:100%; margin-bottom:8px;"><?php echo esc_textarea((string) $ad_cfg['message']); ?></textarea>
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:8px;">
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:3px;">Button Text</label>
                  <input type="text" name="ad_cta_label" value="<?php echo esc_attr((string) $ad_cfg['cta_label']); ?>" style="width:100%;">
                </div>
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:3px;">Button Link URL</label>
                  <input type="url" name="ad_cta_url" value="<?php echo esc_url((string) $ad_cfg['cta_url']); ?>" style="width:100%;">
                </div>
              </div>
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:3px;">Show Delay (seconds)</label>
                  <input type="number" min="0" max="30" name="ad_delay" value="<?php echo esc_attr((string) $ad_cfg['delay']); ?>" style="width:100%;">
                </div>
                <div>
                  <label style="display:block; font-weight:600; margin-bottom:3px;">Display Frequency</label>
                  <select name="ad_frequency" style="width:100%;">
                    <option value="session" <?php selected($ad_cfg['frequency'], 'session'); ?>>Once per browser session (Recommended)</option>
                    <option value="campaign" <?php selected($ad_cfg['frequency'], 'campaign'); ?>>Once per visitor until Campaign ID changes</option>
                    <option value="always" <?php selected($ad_cfg['frequency'], 'always'); ?>>Every page load</option>
                  </select>
                </div>
              </div>
            </div>
            <div>
              <button type="button" class="button wdc-pick-media">Upload / Choose Flyer</button>
            </div>
          </div>

          <p style="margin-top:12px;">
            <button type="submit" class="button button-primary">Save Popup Advertisement</button>
          </p>
        </form>
      </div>

      <!-- SECTION 5: ABOUT US LEADERSHIP & BIOS -->
      <div class="wdc-admin-card">
        <h2>5. About Us — Leadership, Team Photos &amp; Bios</h2>
        <p class="description">Add Board of Trustees, Executives, or Community Leaders with portraits and biographies. Use <strong>↑ / ↓</strong> buttons or drag the <strong>☰ Drag</strong> handle to reorder who appears first, then click <strong>Save About Us Bios</strong>.</p>
        <form method="post">
          <?php wp_nonce_field('wdc_save_bios', 'wdc_bios_nonce'); ?>
          <div id="wdc-bio-rows">
            <?php foreach ($about_bios as $person) : ?>
              <div class="wdc-admin-row" data-slide-row>
                <img class="wdc-admin-thumb" style="height:115px; object-position:top;" src="<?php echo esc_url($person['photo']); ?>" alt="" data-preview>
                <div>
                  <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:6px;">
                    <input type="text" name="bio_name[]" value="<?php echo esc_attr($person['name']); ?>" placeholder="Full Name (e.g. Dr. Abiye Hector-Goma)">
                    <input type="text" name="bio_role[]" value="<?php echo esc_attr($person['role']); ?>" placeholder="Title / Role (e.g. Board of Trustees)">
                  </div>
                  <input type="url" name="bio_photo[]" value="<?php echo esc_url($person['photo']); ?>" style="width:100%; margin-bottom:6px;" placeholder="Portrait Photo URL" data-url-input>
                  <textarea name="bio_text[]" rows="3" style="width:100%;" placeholder="Short biography..."><?php echo esc_textarea($person['bio']); ?></textarea>
                </div>
                <div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">
                  <span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>
                  <div class="wdc-move-group">
                    <button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>
                    <button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>
                  </div>
                  <button type="button" class="button wdc-pick-media">Choose Photo</button>
                  <button type="button" class="button button-link-delete wdc-remove-row">Remove</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <p style="margin-top:14px;">
            <button type="button" class="button" id="wdc-add-bio">+ Add Person / Bio</button>
            <button type="submit" class="button button-primary" style="margin-left:8px;">Save About Us Bios</button>
          </p>
        </form>
      </div>

      <!-- SECTION 6: COMMUNITY LEADERS & BIOS (HOME & DIASPORA) -->
      <div class="wdc-admin-card">
        <h2>6. About Us — Community Leaders &amp; Bios (Home &amp; Diaspora)</h2>
        <p class="description">Appears directly between <strong>Coalition Leadership &amp; Bios</strong> and <strong>Wakirike Digital Leaders &amp; Bios</strong>. Use <strong>↑ / ↓</strong> or <strong>☰ Drag</strong> to reorder, then click <strong>Save Community Leaders Bios</strong>.</p>
        <form method="post">
          <?php wp_nonce_field('wdc_save_community_bios', 'wdc_community_bios_nonce'); ?>
          <div id="wdc-community-bio-rows">
            <?php foreach ($community_bios as $person) : ?>
              <div class="wdc-admin-row" data-slide-row>
                <img class="wdc-admin-thumb" style="height:115px; object-position:top;" src="<?php echo esc_url($person['photo']); ?>" alt="" data-preview>
                <div>
                  <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:6px;">
                    <input type="text" name="cbio_name[]" value="<?php echo esc_attr($person['name']); ?>" placeholder="Full Name">
                    <input type="text" name="cbio_role[]" value="<?php echo esc_attr($person['role']); ?>" placeholder="Title / Community / Diaspora Chapter">
                  </div>
                  <input type="url" name="cbio_photo[]" value="<?php echo esc_url($person['photo']); ?>" style="width:100%; margin-bottom:6px;" placeholder="Portrait Photo URL" data-url-input>
                  <textarea name="cbio_text[]" rows="3" style="width:100%;" placeholder="Short biography..."><?php echo esc_textarea($person['bio']); ?></textarea>
                </div>
                <div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">
                  <span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>
                  <div class="wdc-move-group">
                    <button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>
                    <button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>
                  </div>
                  <button type="button" class="button wdc-pick-media">Choose Photo</button>
                  <button type="button" class="button button-link-delete wdc-remove-row">Remove</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <p style="margin-top:14px;">
            <button type="button" class="button" id="wdc-add-community-bio">+ Add Community Leader / Bio</button>
            <button type="submit" class="button button-primary" style="margin-left:8px;">Save Community Leaders Bios</button>
          </p>
        </form>
      </div>

      <!-- SECTION 7: WAKIRIKE DIGITAL LEADERS & BIOS -->
      <div class="wdc-admin-card">
        <h2>7. About Us — Wakirike Digital Leaders &amp; Bios</h2>
        <p class="description">Add leaders driving Wakirike Digital (Online Radio, Language App &amp; Website). Use <strong>↑ / ↓</strong> buttons or drag <strong>☰ Drag</strong> to reorder, then click <strong>Save Digital Leaders Bios</strong>.</p>
        <form method="post">
          <?php wp_nonce_field('wdc_save_digital_bios', 'wdc_digital_bios_nonce'); ?>
          <div id="wdc-digital-bio-rows">
            <?php foreach ($digital_bios as $person) : ?>
              <div class="wdc-admin-row" data-slide-row>
                <img class="wdc-admin-thumb" style="height:115px; object-position:top;" src="<?php echo esc_url($person['photo']); ?>" alt="" data-preview>
                <div>
                  <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:6px;">
                    <input type="text" name="dbio_name[]" value="<?php echo esc_attr($person['name']); ?>" placeholder="Full Name">
                    <input type="text" name="dbio_role[]" value="<?php echo esc_attr($person['role']); ?>" placeholder="Title / Role (e.g. Wakirike Digital Lead)">
                  </div>
                  <input type="url" name="dbio_photo[]" value="<?php echo esc_url($person['photo']); ?>" style="width:100%; margin-bottom:6px;" placeholder="Portrait Photo URL" data-url-input>
                  <textarea name="dbio_text[]" rows="3" style="width:100%;" placeholder="Short biography..."><?php echo esc_textarea($person['bio']); ?></textarea>
                </div>
                <div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">
                  <span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>
                  <div class="wdc-move-group">
                    <button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>
                    <button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>
                  </div>
                  <button type="button" class="button wdc-pick-media">Choose Photo</button>
                  <button type="button" class="button button-link-delete wdc-remove-row">Remove</button>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <p style="margin-top:14px;">
            <button type="button" class="button" id="wdc-add-digital-bio">+ Add Digital Leader / Bio</button>
            <button type="submit" class="button button-primary" style="margin-left:8px;">Save Digital Leaders Bios</button>
          </p>
        </form>
      </div>
    </div>

    <script>
    (function ($) {
      function bindPickers(scope) {
        $(scope).find('.wdc-pick-media').off('click').on('click', function (e) {
          e.preventDefault();
          var $row = $(this).closest('.wdc-admin-row, form');
          var frame = wp.media({
            title: 'Select or Upload Wakirike Photo',
            button: { text: 'Use This Photo' },
            multiple: false
          });
          frame.on('select', function () {
            var att = frame.state().get('selection').first().toJSON();
            if (att) {
              var pickedUrl = (att.sizes && att.sizes.large && att.sizes.large.url)
                ? att.sizes.large.url
                : (att.sizes && att.sizes.medium_large && att.sizes.medium_large.url ? att.sizes.medium_large.url : att.url);
              if (pickedUrl) {
                $row.find('[data-url-input]').val(pickedUrl);
                $row.find('[data-preview]').attr('src', pickedUrl);
              }
            }
          });
          frame.open();
        });

        $(scope).find('.wdc-remove-row').off('click').on('click', function () {
          $(this).closest('[data-slide-row]').remove();
        });

        $(scope).find('.wdc-move-up').off('click').on('click', function () {
          var $row = $(this).closest('[data-slide-row]');
          var $prev = $row.prev('[data-slide-row]');
          if ($prev.length) { $row.insertBefore($prev); }
        });

        $(scope).find('.wdc-move-down').off('click').on('click', function () {
          var $row = $(this).closest('[data-slide-row]');
          var $next = $row.next('[data-slide-row]');
          if ($next.length) { $row.insertAfter($next); }
        });
      }

      bindPickers(document);

      if ($.fn.sortable) {
        $('#wdc-bio-rows, #wdc-community-bio-rows, #wdc-digital-bio-rows, #wdc-hero-rows').sortable({
          items: '[data-slide-row]',
          handle: '.wdc-drag-handle',
          axis: 'y',
          cursor: 'grabbing'
        });
      }

      $('#wdc-add-hero-slide').on('click', function () {
        var html = '<div class="wdc-admin-row" data-slide-row>' +
          '<img class="wdc-admin-thumb" src="" alt="" data-preview>' +
          '<div>' +
            '<label style="display:block; font-weight:600; margin-bottom:4px;">Slide Caption ("Now showing: ...")</label>' +
            '<input type="text" name="hero_title[]" value="" class="regular-text" style="width:100%; margin-bottom:8px;" placeholder="Enter slide caption">' +
            '<input type="url" name="hero_img[]" value="" class="regular-text" style="width:100%;" placeholder="Click Choose Photo ->" data-url-input>' +
          '</div>' +
          '<div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">' +
            '<span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>' +
            '<div class="wdc-move-group">' +
              '<button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>' +
              '<button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>' +
            '</div>' +
            '<button type="button" class="button wdc-pick-media">Choose Photo</button>' +
            '<button type="button" class="button button-link-delete wdc-remove-row">Remove</button>' +
          '</div>' +
        '</div>';
        var $el = $(html);
        $('#wdc-hero-rows').append($el);
        bindPickers($el);
      });

      $('#wdc-add-bio').on('click', function () {
        var html = '<div class="wdc-admin-row" data-slide-row>' +
          '<img class="wdc-admin-thumb" style="height:115px; object-position:top;" src="" alt="" data-preview>' +
          '<div>' +
            '<div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:6px;">' +
              '<input type="text" name="bio_name[]" value="" placeholder="Full Name">' +
              '<input type="text" name="bio_role[]" value="" placeholder="Title / Role">' +
            '</div>' +
            '<input type="url" name="bio_photo[]" value="" style="width:100%; margin-bottom:6px;" placeholder="Click Choose Photo ->" data-url-input>' +
            '<textarea name="bio_text[]" rows="3" style="width:100%;" placeholder="Write biography here..."></textarea>' +
          '</div>' +
          '<div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">' +
            '<span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>' +
            '<div class="wdc-move-group">' +
              '<button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>' +
              '<button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>' +
            '</div>' +
            '<button type="button" class="button wdc-pick-media">Choose Photo</button>' +
            '<button type="button" class="button button-link-delete wdc-remove-row">Remove</button>' +
          '</div>' +
        '</div>';
        var $el = $(html);
        $('#wdc-bio-rows').append($el);
        bindPickers($el);
      });

      $('#wdc-add-community-bio').on('click', function () {
        var html = '<div class="wdc-admin-row" data-slide-row>' +
          '<img class="wdc-admin-thumb" style="height:115px; object-position:top;" src="" alt="" data-preview>' +
          '<div>' +
            '<div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:6px;">' +
              '<input type="text" name="cbio_name[]" value="" placeholder="Full Name">' +
              '<input type="text" name="cbio_role[]" value="" placeholder="Title / Community / Diaspora Chapter">' +
            '</div>' +
            '<input type="url" name="cbio_photo[]" value="" style="width:100%; margin-bottom:6px;" placeholder="Click Choose Photo ->" data-url-input>' +
            '<textarea name="cbio_text[]" rows="3" style="width:100%;" placeholder="Write biography here..."></textarea>' +
          '</div>' +
          '<div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">' +
            '<span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>' +
            '<div class="wdc-move-group">' +
              '<button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>' +
              '<button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>' +
            '</div>' +
            '<button type="button" class="button wdc-pick-media">Choose Photo</button>' +
            '<button type="button" class="button button-link-delete wdc-remove-row">Remove</button>' +
          '</div>' +
        '</div>';
        var $el = $(html);
        $('#wdc-community-bio-rows').append($el);
        bindPickers($el);
      });

      $('#wdc-add-digital-bio').on('click', function () {
        var html = '<div class="wdc-admin-row" data-slide-row>' +
          '<img class="wdc-admin-thumb" style="height:115px; object-position:top;" src="" alt="" data-preview>' +
          '<div>' +
            '<div style="display:grid; grid-template-columns:1fr 1fr; gap:8px; margin-bottom:6px;">' +
              '<input type="text" name="dbio_name[]" value="" placeholder="Full Name">' +
              '<input type="text" name="dbio_role[]" value="" placeholder="Title / Role">' +
            '</div>' +
            '<input type="url" name="dbio_photo[]" value="" style="width:100%; margin-bottom:6px;" placeholder="Click Choose Photo ->" data-url-input>' +
            '<textarea name="dbio_text[]" rows="3" style="width:100%;" placeholder="Write biography here..."></textarea>' +
          '</div>' +
          '<div style="display:flex; flex-direction:column; gap:6px; min-width:110px;">' +
            '<span class="wdc-drag-handle" title="Drag to reorder">&#9776; Drag</span>' +
            '<div class="wdc-move-group">' +
              '<button type="button" class="button wdc-move-up" title="Move Up">&uarr;</button>' +
              '<button type="button" class="button wdc-move-down" title="Move Down">&darr;</button>' +
            '</div>' +
            '<button type="button" class="button wdc-pick-media">Choose Photo</button>' +
            '<button type="button" class="button button-link-delete wdc-remove-row">Remove</button>' +
          '</div>' +
        '</div>';
        var $el = $(html);
        $('#wdc-digital-bio-rows').append($el);
        bindPickers($el);
      });
    })(jQuery);
    </script>
    <?php
}
