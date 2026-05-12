<?php

function csz_sepekov_assets() {
    wp_enqueue_style(
        'csz-sepekov-style',
        get_stylesheet_uri(),
        [],
        '1.0'
    );
}

add_action('wp_enqueue_scripts', 'csz_sepekov_assets');

function csz_sepekov_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    

    register_nav_menus([
        'primary' => 'Hlavní menu',
    ]);
}

add_action('after_setup_theme', 'csz_sepekov_setup');



wp_enqueue_script(
    'csz-main-js',
    get_template_directory_uri() . '/assets/js/main.js',
    [],
    '1.0',
    true
);

function csz_register_akce_post_type() {
    register_post_type('akce', [
        'labels' => [
            'name' => 'Akce',
            'singular_name' => 'Akce',
            'add_new_item' => 'Přidat novou akci',
            'edit_item' => 'Upravit akci',
        ],
        'public' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
        'has_archive' => true,
        'rewrite' => [
            'slug' => 'akce',
        ],
        'show_in_rest' => true,
    ]);
}
add_action('init', 'csz_register_akce_post_type');