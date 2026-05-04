<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.
if(! is_admin())  add_action('wp_enqueue_scripts', 'arqvww_scripts');

function arqvww_scripts (){


    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_script( 'wc-add-to-cart-variation' );
    }

    wp_enqueue_style( 'dashicons' );

    wp_enqueue_style( 'arqvww-swiper-style', ARQVWW_DIR_URL . 'public/assets/lib/swiper-js/swiper-bundle.min.css', array(), ARQVWW_VERSION );
    wp_enqueue_script( 'arqvww-swiper-js', ARQVWW_DIR_URL . 'public/assets/lib/swiper-js/swiper-bundle.min.js', array('jquery'), ARQVWW_VERSION, TRUE );

    wp_enqueue_style( 'arqvww-style', ARQVWW_DIR_URL . 'public/assets/css/public.css', array(), ARQVWW_VERSION );
    wp_enqueue_script( 'arqvww-public', ARQVWW_DIR_URL . 'public/assets/js/public.js', array('jquery'), ARQVWW_VERSION, TRUE );

    wp_localize_script(
        'arqvww-public', 
        'arqvww_vars',
            [
                'ajaxurl'          => admin_url( 'admin-ajax.php' ),
                'nonce'            => wp_create_nonce('arqvww_nonce'),
                'plugin_dir_url'    => ARQVWW_DIR_URL,
            ]
    );
}



