<?php
/**
 * Wakirike Members Data Bank — Private CPT + Admin Columns + CSV Export
 *
 * @package Wakirike_Modern
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register private Custom Post Type for Membership Applications.
 */
function wdc_register_members_cpt(): void {
    register_post_type('wdc_member', [
        'labels' => [
            'name'          => __('Members Data Bank', 'wakirike-modern'),
            'singular_name' => __('Member Application', 'wakirike-modern'),
            'menu_name'     => __('Members DB', 'wakirike-modern'),
            'all_items'     => __('All Members', 'wakirike-modern'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 28,
        'menu_icon'           => 'dashicons-groups',
        'supports'            => ['title', 'editor'],
        'capability_type'     => 'post',
        'capabilities'        => ['create_posts' => 'do_not_allow'],
        'map_meta_cap'        => true,
    ]);
}
add_action('init', 'wdc_register_members_cpt');

/**
 * Ensure the /become-a-member/ page exists automatically once.
 */
function wdc_ensure_member_page(): void {
    if (get_option('wdc_member_page_ready') === '1') {
        return;
    }
    if (!get_page_by_path('become-a-member', OBJECT, 'page')) {
        wp_insert_post([
            'post_title'  => 'Become a Member',
            'post_name'   => 'become-a-member',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ]);
        flush_rewrite_rules();
    }
    update_option('wdc_member_page_ready', '1');
}
add_action('init', 'wdc_ensure_member_page', 20);

/**
 * Custom admin columns for Members DB list table.
 */
function wdc_member_columns(array $cols): array {
    return [
        'cb'           => $cols['cb'] ?? '<input type="checkbox">',
        'title'        => __('Full Name', 'wakirike-modern'),
        'wdc_m_type'   => __('Membership & Profession', 'wakirike-modern'),
        'wdc_m_chap'   => __('Chapter & Location', 'wakirike-modern'),
        'wdc_m_comm'   => __('Community / Interest', 'wakirike-modern'),
        'wdc_m_contact'=> __('Contact', 'wakirike-modern'),
        'date'         => __('Applied', 'wakirike-modern'),
    ];
}
add_filter('manage_wdc_member_posts_columns', 'wdc_member_columns');

function wdc_member_column_content(string $col, int $post_id): void {
    if ($col === 'wdc_m_type') {
        echo '<strong>' . esc_html((string) get_post_meta($post_id, '_wdc_m_category', true)) . '</strong><br>';
        echo esc_html((string) get_post_meta($post_id, '_wdc_m_profession', true));
    } elseif ($col === 'wdc_m_chap') {
        echo '<strong>' . esc_html((string) get_post_meta($post_id, '_wdc_m_chapter', true)) . '</strong><br>';
        echo '<small>' . esc_html((string) get_post_meta($post_id, '_wdc_m_location', true)) . '</small>';
    } elseif ($col === 'wdc_m_comm') {
        echo esc_html((string) get_post_meta($post_id, '_wdc_m_community', true)) . '<br>';
        echo '<small>' . esc_html((string) get_post_meta($post_id, '_wdc_m_interest', true)) . '</small>';
    } elseif ($col === 'wdc_m_contact') {
        echo esc_html((string) get_post_meta($post_id, '_wdc_m_email', true)) . '<br>';
        echo esc_html((string) get_post_meta($post_id, '_wdc_m_phone', true));
    }
}
add_action('manage_wdc_member_posts_custom_column', 'wdc_member_column_content', 10, 2);

/**
 * Add "Export All to CSV (Excel)" button on Members DB list table.
 */
function wdc_member_export_button(string $which): void {
    global $typenow;
    if ($typenow !== 'wdc_member' || $which !== 'top') {
        return;
    }
    $url = wp_nonce_url(admin_url('admin-post.php?action=wdc_export_members_csv'), 'wdc_export_members');
    echo '<div class="alignleft actions"><a href="' . esc_url($url) . '" class="button button-primary">Export All Members to CSV (Excel)</a></div>';
}
add_action('manage_posts_extra_tablenav', 'wdc_member_export_button');

/**
 * Handle CSV export download for admins.
 */
function wdc_handle_export_members_csv(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    check_admin_referer('wdc_export_members');

    $posts = get_posts([
        'post_type'      => 'wdc_member',
        'posts_per_page' => -1,
        'post_status'    => 'private',
    ]);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=wakirike-members-databank-' . date('Y-m-d') . '.csv');
    $out = fopen('php://output', 'w');
    if ($out === false) {
        exit;
    }

    fputcsv($out, ['Date', 'Full Name', 'Email', 'Phone', 'Gender', 'Community / LGA', 'Preferred Chapter', 'Current City & Country', 'Membership Category', 'Profession / Occupation', 'Area of Interest', 'Statement / Notes']);
    foreach ($posts as $p) {
        $id = $p->ID;
        fputcsv($out, [
            $p->post_date,
            $p->post_title,
            get_post_meta($id, '_wdc_m_email', true),
            get_post_meta($id, '_wdc_m_phone', true),
            get_post_meta($id, '_wdc_m_gender', true),
            get_post_meta($id, '_wdc_m_community', true),
            get_post_meta($id, '_wdc_m_chapter', true),
            get_post_meta($id, '_wdc_m_location', true),
            get_post_meta($id, '_wdc_m_category', true),
            get_post_meta($id, '_wdc_m_profession', true),
            get_post_meta($id, '_wdc_m_interest', true),
            wp_strip_all_tags($p->post_content),
        ]);
    }
    fclose($out);
    exit;
}
add_action('admin_post_wdc_export_members_csv', 'wdc_handle_export_members_csv');
