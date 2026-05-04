<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.
add_action('admin_enqueue_scripts', 'arqvww_admin_scripts');
function arqvww_admin_scripts (){

    wp_enqueue_style( 'wp-color-picker');
    wp_enqueue_script( 'wp-color-picker');

    
    wp_enqueue_style( 'arqvww-admin-style', ARQVWW_DIR_URL . 'admin/assets/css/admin.css', array(), ARQVWW_VERSION );
    wp_enqueue_script( 'arqvww-admin', ARQVWW_DIR_URL . 'admin/assets/js/admin.js', array('jquery'), ARQVWW_VERSION, TRUE );
    
}