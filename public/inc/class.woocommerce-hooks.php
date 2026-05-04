<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class ARQVWW_Woocommerce_Hooks extends ARQVWW_Frontend {

    public function __construct(Type $var = null) {
        // Add quick view button.
        add_action( 'init', array( $this, 'add_button' ) );
        add_action( 'wp_footer', array( $this, 'arqvww_quick_view' ) );
    }

    public function arqvww_quick_view() {
        wc_get_template( 'arqvww-quick-view.php', array(), '', ARQVWW_DIR_PATH . 'templates/' );
    }

    public function add_button() {

        if ( arqvww_wc_is_using_block_template_in_product_catalogue() ) {
            add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'arqvww_add_button_after_add_to_cart_block' ), 10, 2 );
        } else {
            add_action( 'woocommerce_after_shop_loop_item', array( $this, 'arqvww_add_quick_view_btn' ), 15 );
        }

        $this->arqvww_quick_view_action_template();

    }

    public function arqvww_quick_view_action_template() {

        // Image.
        add_action( 'arqvww_product_image', 'woocommerce_show_product_sale_flash', 10 );
        //add_action( 'arqvww_product_image', array( $this, 'custom_thumb_html' ) );

        // Summary.
        add_action( 'arqvww_product_summary', 'woocommerce_template_single_title', 5 );
        add_action( 'arqvww_product_summary', 'woocommerce_template_single_rating', 10 );
        add_action( 'arqvww_product_summary', 'woocommerce_template_single_price', 15 );
        add_action( 'arqvww_product_summary', 'woocommerce_template_single_excerpt', 20 );
        add_action( 'arqvww_product_summary', 'woocommerce_template_single_add_to_cart', 25 );
        add_action( 'arqvww_product_summary', 'woocommerce_template_single_meta', 30 );

        $description = get_option( 'arqvww-wcqv-product-description', 'short' ) ;

        if ( 'short' === $description ) {
            add_action( 'arqvww_product_summary', 'woocommerce_template_single_excerpt', 20 );
        } else {
            add_action( 'arqvww_product_summary', array( $this, 'get_full_description' ), 20 );
        }
    }


}

new ARQVWW_Woocommerce_Hooks();