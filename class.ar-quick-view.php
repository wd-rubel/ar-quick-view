<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

class ARQVWW {
	
    private static $_instance = null;

	/**
	 * Instance
	 *
	 * Ensures only one instance of the class is loaded or can be loaded.
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 * @static
	 *
	 */

	public static function instance() {

		if ( is_null( self::$_instance ) ) {
			self::$_instance = new self();
		}
		return self::$_instance;

	}

	/**
	 * Constructor
	 *
	 * @since 1.0.0
	 *
	 * @access public
	 */
	public function __construct() {
		add_action( 'plugins_loaded', [ $this, 'init' ] );
	}

	
	public function init() {

		// Add Plugin actions
		add_filter( 'plugin_action_links_' . ARQVWW_PLUGIN_BASE, [ $this, 'arqvww_plugin_action_links' ], 10, 4 );

		add_action( 'init', [ $this, 'add_image_size' ] );

	}

	function arqvww_plugin_action_links( $plugin_actions, $plugin_file, $plugin_data, $context ) {

		$new_actions = array();
		$new_actions['arqvww_plugin_actions_setting'] = '<a href="'.admin_url( 'admin.php?page=arqvww-global-settings' ).'">Settings</a>';
		$new_actions['arqvww_plugin_actions_upgrade'] = '<a href="'. esc_url( 'https://arsyntax.com/contact' ) .'" style="color: #39b54a; font-weight: bold;"  target="_blank">Upgrade to Pro</a>';

		return array_merge( $new_actions, $plugin_actions );

	}


	public function add_image_size() {
		// Set image size.
		$arqvww_options = get_option('arqvww_options', []);
		$dimensions = [];

		if( isset($arqvww_options['settings']['preview_image_size']) ){

			$dimensions = $arqvww_options['settings']['preview_image_size'];
			
		}

		$width = $dimensions['dimensions']['width'] ?? 350;
		$height = $dimensions['dimensions']['height'] ?? 350;

		add_image_size( 'ar_quick_view_image_size', $width, $height, true );
	}


}



