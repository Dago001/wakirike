<?php
/**
 * Wakirike Employment Database — Private CPT + Admin Columns + CSV Export
 *
 * @package Wakirike_Modern
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register private Custom Post Type for Employment Database submissions.
 */
function wdc_register_employment_cpt(): void {
    register_post_type('wdc_applicant', [
        'labels' => [
            'name'          => __('Employment Database', 'wakirike-modern'),
            'singular_name' => __('Applicant', 'wakirike-modern'),
            'menu_name'     => __('Employment DB', 'wakirike-modern'),
            'all_items'     => __('All Applicants', 'wakirike-modern'),
        ],
        'public'              => false,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'menu_position'       => 27,
        'menu_icon'           => 'dashicons-id-alt',
        'supports'            => ['title', 'editor'],
        'capability_type'     => 'post',
        'capabilities'        => ['create_posts' => 'do_not_allow'],
        'map_meta_cap'        => true,
    ]);
}
add_action('init', 'wdc_register_employment_cpt');

/**
 * Ensure the /employment-database/ page exists automatically once on live or local site.
 */
function wdc_ensure_employment_page(): void {
    if (get_option('wdc_employment_page_ready') === '1') {
        return;
    }
    if (!get_page_by_path('employment-database', OBJECT, 'page')) {
        wp_insert_post([
            'post_title'  => 'Employment Database',
            'post_name'   => 'employment-database',
            'post_status' => 'publish',
            'post_type'   => 'page',
        ]);
        flush_rewrite_rules();
    }
    update_option('wdc_employment_page_ready', '1');
}
add_action('init', 'wdc_ensure_employment_page', 20);

/**
 * Custom admin columns for Employment DB list table.
 */
function wdc_applicant_columns(array $cols): array {
    return [
        'cb'            => $cols['cb'] ?? '<input type="checkbox">',
        'title'         => __('Full Name', 'wakirike-modern'),
        'wdc_qual'      => __('Qualification & Course', 'wakirike-modern'),
        'wdc_role'      => __('Profession / Skills', 'wakirike-modern'),
        'wdc_location'  => __('Community / Location', 'wakirike-modern'),
        'wdc_contact'   => __('Contact', 'wakirike-modern'),
        'date'          => __('Submitted', 'wakirike-modern'),
    ];
}
add_filter('manage_wdc_applicant_posts_columns', 'wdc_applicant_columns');

function wdc_applicant_column_content(string $col, int $post_id): void {
    if ($col === 'wdc_qual') {
        echo '<strong>' . esc_html((string) get_post_meta($post_id, '_wdc_qualification', true)) . '</strong><br>';
        echo esc_html((string) get_post_meta($post_id, '_wdc_course', true));
    } elseif ($col === 'wdc_role') {
        echo '<strong>' . esc_html((string) get_post_meta($post_id, '_wdc_profession', true)) . '</strong><br>';
        echo esc_html((string) get_post_meta($post_id, '_wdc_experience', true));
    } elseif ($col === 'wdc_location') {
        echo esc_html((string) get_post_meta($post_id, '_wdc_community', true)) . '<br>';
        echo '<small>' . esc_html((string) get_post_meta($post_id, '_wdc_location', true)) . '</small>';
    } elseif ($col === 'wdc_contact') {
        echo esc_html((string) get_post_meta($post_id, '_wdc_email', true)) . '<br>';
        echo esc_html((string) get_post_meta($post_id, '_wdc_phone', true));
    }
}
add_action('manage_wdc_applicant_posts_custom_column', 'wdc_applicant_column_content', 10, 2);

/**
 * Add "Export CSV (Excel)" button to the Employment DB admin list page.
 */
function wdc_applicant_export_button(string $which): void {
    global $typenow;
    if ($typenow !== 'wdc_applicant' || $which !== 'top') {
        return;
    }
    $url = wp_nonce_url(admin_url('admin-post.php?action=wdc_export_applicants_csv'), 'wdc_export_csv');
    echo '<div class="alignleft actions"><a href="' . esc_url($url) . '" class="button button-primary">Export All to CSV (Excel)</a></div>';
}
add_action('manage_posts_extra_tablenav', 'wdc_applicant_export_button');

/**
 * Handle CSV export download for admins.
 */
function wdc_handle_export_applicants_csv(): void {
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized');
    }
    check_admin_referer('wdc_export_csv');

    $posts = get_posts([
        'post_type'      => 'wdc_applicant',
        'posts_per_page' => -1,
        'post_status'    => 'private',
    ]);

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=wakirike-employment-database-' . date('Y-m-d') . '.csv');
    $out = fopen('php://output', 'w');
    if ($out === false) {
        exit;
    }

    fputcsv($out, ['Date', 'Full Name', 'Email', 'Phone', 'Gender', 'Community/LGA', 'Current Location', 'Qualification', 'Field of Study', 'Institution & Year', 'Profession', 'Experience', 'Employment Status', 'Key Skills', 'LinkedIn/Portfolio', 'Summary']);
    foreach ($posts as $p) {
        $id = $p->ID;
        fputcsv($out, [
            $p->post_date,
            $p->post_title,
            get_post_meta($id, '_wdc_email', true),
            get_post_meta($id, '_wdc_phone', true),
            get_post_meta($id, '_wdc_gender', true),
            get_post_meta($id, '_wdc_community', true),
            get_post_meta($id, '_wdc_location', true),
            get_post_meta($id, '_wdc_qualification', true),
            get_post_meta($id, '_wdc_course', true),
            get_post_meta($id, '_wdc_institution', true),
            get_post_meta($id, '_wdc_profession', true),
            get_post_meta($id, '_wdc_experience', true),
            get_post_meta($id, '_wdc_status', true),
            get_post_meta($id, '_wdc_skills', true),
            get_post_meta($id, '_wdc_linkedin', true),
            wp_strip_all_tags($p->post_content),
        ]);
    }
    fclose($out);
    exit;
}
add_action('admin_post_wdc_export_applicants_csv', 'wdc_handle_export_applicants_csv');
