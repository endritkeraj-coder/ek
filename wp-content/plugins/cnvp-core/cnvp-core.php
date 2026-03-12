<?php
/**
 * Plugin Name: CNVP Core Content Model
 * Description: Registers custom post types, taxonomies, and admin fields for CNVP Foundation.
 * Version: 1.0.0
 */

if (! defined('ABSPATH')) {
    exit;
}

function cnvp_core_register_content_types(): void
{
    $types = [
        'project' => ['Projects', 'Project'],
        'news' => ['News', 'News Item'],
        'publication' => ['Publications', 'Publication'],
        'vacancy' => ['Vacancies', 'Vacancy'],
        'team_member' => ['Team', 'Team Member'],
        'country_page' => ['Countries', 'Country Page'],
    ];

    foreach ($types as $slug => $labels) {
        [$plural, $single] = $labels;

        register_post_type($slug, [
            'labels' => [
                'name' => __($plural, 'cnvp-foundation'),
                'singular_name' => __($single, 'cnvp-foundation'),
            ],
            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-admin-site-alt3',
            'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'revisions'],
            'rewrite' => ['slug' => str_replace('_', '-', $slug)],
        ]);
    }

    register_taxonomy('project_theme', ['project'], [
        'label' => __('Project Themes', 'cnvp-foundation'),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
    ]);

    register_taxonomy('country', ['project', 'news', 'vacancy', 'team_member', 'country_page'], [
        'label' => __('Countries', 'cnvp-foundation'),
        'public' => true,
        'hierarchical' => true,
        'show_in_rest' => true,
    ]);

    register_taxonomy('donor', ['project'], [
        'label' => __('Donors', 'cnvp-foundation'),
        'public' => true,
        'hierarchical' => false,
        'show_in_rest' => true,
    ]);
}
add_action('init', 'cnvp_core_register_content_types');

function cnvp_core_register_meta(): void
{
    register_post_meta('project', 'project_status', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ]);

    register_post_meta('publication', 'publication_file_url', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
        'sanitize_callback' => 'esc_url_raw',
    ]);

    register_post_meta('vacancy', 'vacancy_deadline', [
        'show_in_rest' => true,
        'single' => true,
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
    ]);
}
add_action('init', 'cnvp_core_register_meta');

function cnvp_core_add_admin_columns(array $columns): array
{
    $columns['cnvp_country'] = __('Country', 'cnvp-foundation');
    return $columns;
}
add_filter('manage_project_posts_columns', 'cnvp_core_add_admin_columns');
add_filter('manage_news_posts_columns', 'cnvp_core_add_admin_columns');

function cnvp_core_render_admin_column(string $column, int $post_id): void
{
    if ('cnvp_country' !== $column) {
        return;
    }

    $terms = get_the_terms($post_id, 'country');
    if (! empty($terms) && ! is_wp_error($terms)) {
        echo esc_html(implode(', ', wp_list_pluck($terms, 'name')));
        return;
    }

    esc_html_e('—', 'cnvp-foundation');
}
add_action('manage_project_posts_custom_column', 'cnvp_core_render_admin_column', 10, 2);
add_action('manage_news_posts_custom_column', 'cnvp_core_render_admin_column', 10, 2);
