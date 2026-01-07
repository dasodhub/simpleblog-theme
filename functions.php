<?php 

function simpleblog_theme_setup() {

    // Enable title tag support
    add_theme_support( 'title-tag' );

    // Enable featured images
    add_theme_support( 'post-thumbnails' );

    //Register navigation menu 
    register_nav_menus(array(
        'main-menu' => 'Main Menu',
    ));
}


function simpleblog_enqueue_styles() {
    wp_enqueue_style(
        'simpleblog-style',
        get_stylesheet_uri()
    );
}

add_action('after_setup_theme', 'simpleblog_theme_setup');
add_action('wp_enqueue_scripts', 'simpleblog_enqueue_styles');
