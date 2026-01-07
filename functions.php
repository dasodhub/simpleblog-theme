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

function simpleblog_widgets_init() {
    register_sidebar(array(
        'name' => 'Main Sidebar',
        'id' => 'main-sidebar',
        'before_widget' => '<div class="widget">',
        'after_widget' => '</div>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ));
}


function simpleblog_customize_register($wp_customize) {
    // Section 
    $wp_customize->add_section('simpleblog_colors', array(
        'title' => 'Theme Colors',
        'priority' => 30,
    ));

    // Setting 
    $wp_customize->add_setting('simpleblog_primary_color', array(
        'default' => '#333333',
    ));

    //Control
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'simpleblog_primary_color',
            array(
                'label' => 'Primary Color',
                'section' => 'simpleblog_colors',
            )
        )
    );

    // Footer 
    $wp_customize->add_setting('simpleblog_footer_text', array(
        'default' => 'All rights reserved',
    ));

    $wp_customize->add_control('simpleblog_footer_text', array(
        'label' => 'Footer Text',
        'section' => 'simpleblog_colors',
        'type' => 'text'
    ));
}

add_action('after_setup_theme', 'simpleblog_theme_setup');
add_action('wp_enqueue_scripts', 'simpleblog_enqueue_styles');
add_action('widgets_init', 'simpleblog_widgets_init');
add_action('customize_register', 'simpleblog_customize_register');
