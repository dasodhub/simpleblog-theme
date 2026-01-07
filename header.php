<!DOCTYPE html>
<html <?php language_attributes(); ?> >
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <title><?php bloginfo('name'); ?></title>
        <style>
            nav {
                background: <?php echo get_theme_mod('simpleblog_primary_color', '#333333'); ?>;
            }
        </style>
        <?php wp_head(); ?>
    </head>
    <body <?php body_class(); ?> >
        <nav>
            <?php
                wp_nav_menu(array(
                    'theme_location' => 'main-menu'
                ));
            ?>
        </nav>
    