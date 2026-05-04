<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

$loader_url = WC()->plugin_url() . '/assets/images/icons/loader.svg';

?>
<div id="arqvww-quick-view-modal" class="arqvww-quick-view arqvww-modal">
	<div class="arqvww-quick-view-overlay">
		<div class="arqvww-ajax-loader">
			<img src="<?php echo esc_url( $loader_url ); ?>" alt="Loading..." />
		</div>
	</div>
	<div id=""class="arqvww-modal-body">
		
		<div id="arqvww-quick-view-content" class="arqvww-quick-view-content woocommerce single-product"></div>
	</div>
</div>
<?php
