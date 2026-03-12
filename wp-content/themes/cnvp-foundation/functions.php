<?php
/**
 * Theme bootstrap.
 */

if (! defined('ABSPATH')) {
    exit;
}

function cnvp_theme_setup(): void
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'gallery', 'caption', 'script', 'style']);

    register_nav_menus([
        'primary' => __('Primary Menu', 'cnvp-foundation'),
        'footer'  => __('Footer Menu', 'cnvp-foundation'),
    ]);
}
add_action('after_setup_theme', 'cnvp_theme_setup');

function cnvp_enqueue_assets(): void
{
    wp_enqueue_style('cnvp-style', get_stylesheet_uri(), [], '1.0.0');
    wp_enqueue_script('cnvp-main', get_template_directory_uri() . '/assets/js/main.js', [], '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'cnvp_enqueue_assets');

function cnvp_register_sidebars(): void
{
    register_sidebar([
        'name'          => __('Newsroom Sidebar', 'cnvp-foundation'),
        'id'            => 'newsroom-sidebar',
        'description'   => __('Widgets for newsroom and publication pages.', 'cnvp-foundation'),
        'before_widget' => '<section class="widget card">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ]);
}
add_action('widgets_init', 'cnvp_register_sidebars');

function cnvp_read_more_text(string $link): string
{
    return str_replace('Continue reading', __('Read full story', 'cnvp-foundation'), $link);
}
add_filter('the_content_more_link', 'cnvp_read_more_text');
