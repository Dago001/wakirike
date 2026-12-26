<?php
/**
 * Wakirike Adverts & Upcoming Events — Custom Post Type + Meta Box
 *
 * @package Wakirike_Modern
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Adverts & Upcoming Events CPT ("Adverts & Events" in WP Sidebar).
 */
function wdc_register_adverts_cpt(): void {
    register_post_type('wdc_advert', [
        'labels' => [
            'name'          => __('Adverts & Events', 'wakirike-modern'),
            'singular_name' => __('Advert / Event', 'wakirike-modern'),
            'menu_name'     => __('Adverts & Events', 'wakirike-modern'),
            'add_new'       => __('Add New Advert / Event', 'wakirike-modern'),
            'add_new_item'  => __('Add New Advert or Upcoming Event', 'wakirike-modern'),
            'edit_item'     => __('Edit Advert / Event', 'wakirike-modern'),
        ],
        'public'        => false,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_position' => 25,
        'menu_icon'     => 'dashicons-megaphone',
        'supports'      => ['title', 'editor', 'thumbnail'],
    ]);
}
add_action('init', 'wdc_register_adverts_cpt');

/**
 * Auto-create /advertisements/ page once on live or local site.
 */
function wdc_ensure_advertisements_page(): void {
    if (get_option('wdc_advertisements_page_ready') === '1') {
        return;
    }
    if (!get_page_by_path('advertisements', OBJECT, 'page')) {
        wp_insert_post([
            'post_title'  => 'Advertisement',
            'post_name'   => 'advertisements',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ]);
        flush_rewrite_rules();
    }
    update_option('wdc_advertisements_page_ready', '1');
}
add_action('init', 'wdc_ensure_advertisements_page', 20);

/**
 * Advert / Event Details Meta Box.
 */
function wdc_add_advert_meta_box(): void {
    add_meta_box(
        'wdc_advert_details',
        __('Advert / Upcoming Event Details', 'wakirike-modern'),
        'wdc_render_advert_meta_box',
        'wdc_advert',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'wdc_add_advert_meta_box');

function wdc_render_advert_meta_box(WP_Post $post): void {
    wp_nonce_field('wdc_save_advert_meta', 'wdc_advert_meta_nonce');
    $type     = (string) get_post_meta($post->ID, '_wdc_ad_type', true) ?: 'event';
    $date     = (string) get_post_meta($post->ID, '_wdc_ad_date', true);
    $venue    = (string) get_post_meta($post->ID, '_wdc_ad_venue', true);
    $contact  = (string) get_post_meta($post->ID, '_wdc_ad_contact', true);
    $cta_lbl  = (string) get_post_meta($post->ID, '_wdc_ad_cta_label', true);
    $cta_url  = (string) get_post_meta($post->ID, '_wdc_ad_cta_url', true);
    $featured = (string) get_post_meta($post->ID, '_wdc_ad_featured', true);
    ?>
    <p class="description" style="margin-bottom:12px;">Upload the advert flyer or event poster as the <strong>Featured Image</strong> on the right sidebar.</p>
    <table class="form-table" role="presentation">
      <tr>
        <th><label for="wdc_ad_type">Listing Category</label></th>
        <td>
          <select id="wdc_ad_type" name="wdc_ad_type">
            <option value="event" <?php selected($type, 'event'); ?>>Upcoming Event</option>
            <option value="business" <?php selected($type, 'business'); ?>>Business Advert</option>
            <option value="sponsored" <?php selected($type, 'sponsored'); ?>>Sponsored Promotion</option>
            <option value="notice" <?php selected($type, 'notice'); ?>>Community Notice</option>
          </select>
        </td>
      </tr>
      <tr>
        <th><label for="wdc_ad_date">Date / Schedule (optional)</label></th>
        <td><input id="wdc_ad_date" name="wdc_ad_date" type="text" class="regular-text" value="<?php echo esc_attr($date); ?>" placeholder="e.g. Saturday, 26 Dec 2026 • 10:00 AM"></td>
      </tr>
      <tr>
        <th><label for="wdc_ad_venue">Venue / Location (optional)</label></th>
        <td><input id="wdc_ad_venue" name="wdc_ad_venue" type="text" class="regular-text" value="<?php echo esc_attr($venue); ?>" placeholder="e.g. Civic Centre, Port Harcourt / Online"></td>
      </tr>
      <tr>
        <th><label for="wdc_ad_contact">Contact Phone / Email (optional)</label></th>
        <td><input id="wdc_ad_contact" name="wdc_ad_contact" type="text" class="regular-text" value="<?php echo esc_attr($contact); ?>" placeholder="e.g. +234 803 297 9445 or info@wakirike.org"></td>
      </tr>
      <tr>
        <th><label for="wdc_ad_cta_label">Action Button Label (optional)</label></th>
        <td><input id="wdc_ad_cta_label" name="wdc_ad_cta_label" type="text" class="regular-text" value="<?php echo esc_attr($cta_lbl); ?>" placeholder="e.g. Register Now / Visit Website"></td>
      </tr>
      <tr>
        <th><label for="wdc_ad_cta_url">Action Button Link URL (optional)</label></th>
        <td><input id="wdc_ad_cta_url" name="wdc_ad_cta_url" type="url" class="regular-text" value="<?php echo esc_url($cta_url); ?>" placeholder="https://..."></td>
      </tr>
      <tr>
        <th>Pin as Featured</th>
        <td>
          <label>
            <input type="checkbox" name="wdc_ad_featured" value="1" <?php checked($featured, '1'); ?>>
            Highlight this advert/event at the top of the Advertisement page
          </label>
        </td>
      </tr>
    </table>
    <?php
}

function wdc_save_advert_meta(int $post_id): void {
    if (!isset($_POST['wdc_advert_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['wdc_advert_meta_nonce'])), 'wdc_save_advert_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $type = sanitize_key((string) wp_unslash($_POST['wdc_ad_type'] ?? 'event'));
    if (!in_array($type, ['event', 'business', 'sponsored', 'notice'], true)) {
        $type = 'event';
    }
    update_post_meta($post_id, '_wdc_ad_type', $type);
    update_post_meta($post_id, '_wdc_ad_date', sanitize_text_field((string) wp_unslash($_POST['wdc_ad_date'] ?? '')));
    update_post_meta($post_id, '_wdc_ad_venue', sanitize_text_field((string) wp_unslash($_POST['wdc_ad_venue'] ?? '')));
    update_post_meta($post_id, '_wdc_ad_contact', sanitize_text_field((string) wp_unslash($_POST['wdc_ad_contact'] ?? '')));
    update_post_meta($post_id, '_wdc_ad_cta_label', sanitize_text_field((string) wp_unslash($_POST['wdc_ad_cta_label'] ?? '')));
    update_post_meta($post_id, '_wdc_ad_cta_url', esc_url_raw((string) wp_unslash($_POST['wdc_ad_cta_url'] ?? '')));
    update_post_meta($post_id, '_wdc_ad_featured', !empty($_POST['wdc_ad_featured']) ? '1' : '0');

    do_action('litespeed_purge_all');
}
add_action('save_post_wdc_advert', 'wdc_save_advert_meta');
