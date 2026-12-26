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
            $notice = 'Hero background slides updated! (Remember to Purge LiteSpeed Cache if enabled.)';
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
            $notice = 'Flagship Community Program photos and details updated!';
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

    $hero_slides   = wdc_get_hero_slides();
    $programs      = wdc_get_programs();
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
        .wdc-admin-row { display:grid; grid-template-columns:140px 1fr auto; gap:16px; align-items:center; padding:12px 0; border-bottom:1px solid #f0f0f1; }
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
          <p style="margin-top:14px;">
            <button type="button" class="button" id="wdc-add-hero-slide">+ Add Another Hero Slide</button>
            <button type="submit" class="button button-primary" style="margin-left:8px;">Save Hero Slides</button>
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
            if (att && att.url) {
              $row.find('[data-url-input]').val(att.url);
              $row.find('[data-preview]').attr('src', att.url);
            }
          });
          frame.open();
        });

        $(scope).find('.wdc-remove-row').off('click').on('click', function () {
          $(this).closest('[data-slide-row]').remove();
        });
      }

      bindPickers(document);

      $('#wdc-add-hero-slide').on('click', function () {
        var html = '<div class="wdc-admin-row" data-slide-row>' +
          '<img class="wdc-admin-thumb" src="" alt="" data-preview>' +
          '<div>' +
            '<label style="display:block; font-weight:600; margin-bottom:4px;">Slide Caption ("Now showing: ...")</label>' +
            '<input type="text" name="hero_title[]" value="" class="regular-text" style="width:100%; margin-bottom:8px;" placeholder="Enter slide caption">' +
            '<input type="url" name="hero_img[]" value="" class="regular-text" style="width:100%;" placeholder="Click Choose Photo ->" data-url-input>' +
          '</div>' +
          '<div style="display:flex; flex-direction:column; gap:6px;">' +
            '<button type="button" class="button wdc-pick-media">Choose Photo</button>' +
            '<button type="button" class="button button-link-delete wdc-remove-row">Remove</button>' +
          '</div>' +
        '</div>';
        var $el = $(html);
        $('#wdc-hero-rows').append($el);
        bindPickers($el);
      });
    })(jQuery);
    </script>
    <?php
}
