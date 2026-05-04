<?php
/**
 * Plugin Name: AR Quick View
 * Description: Make attractive your site menus with modern icons or svg by using AR Quick View.
 * Author:      ARsyntax
 * Author URI:  https://arsyntax.com
 * Version:     1.0.1
 * Requires at least: 6.0
 * Requires PHP: 7.2
 * License:     GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ar-quick-view
 * Domain Path: /languages
*/
    if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

    if(!class_exists('ARQVWW_PRO')) {

        define( 'ARQVWW_VERSION', '1.0.0' );
        define( 'ARQVWW_PL_ROOT', __FILE__ );
        define( 'ARQVWW_PLUGIN_BASE', plugin_basename( ARQVWW_PL_ROOT ) );
        define( 'ARQVWW_DIR_PATH', plugin_dir_path( ARQVWW_PL_ROOT ) );
        define( 'ARQVWW_DIR_URL', plugin_dir_url( ARQVWW_PL_ROOT ) );
        

        include 'admin/inc/ar-framework/settings.php';
        include 'admin/inc/scripts.php';
        include 'public/init.php';
        include 'class.ar-quick-view.php';

        function arqvww_plugin_activate() {

          

            $plugin_options = get_option( 'arqvww_options' );
            $default_options = array(
                'settings' => array(
                    'show_icon' => 'yes',
                    'show_label' => 'yes',
                    'label_text' => 'Quick View',
                    'slider_nav' => 'yes',
                    'enable_thumb_slider' => 'yes',
                    'thumb_slides_per_view' => 4,
                    'thumb_slider_autoplay' => 'yes',
                    'thumb_slider_nav' => 'yes',
                    'thumb_slider_style' => 1,
                )
            );

            if($plugin_options == false){
               add_option( 'arqvww_options', $default_options );
            }

          
            /* activation code here */
        }
        register_activation_hook( __FILE__, 'arqvww_plugin_activate' );

        ARQVWW::instance();
    }   

    

 
    
 