<?php
if ( ! function_exists( 'arqvww_wc_is_using_block_template_in_product_catalogue' ) ) {
    /**
     * Is using the block template in Shop page?
     *
     * @return bool
     * @since 4.3.0
     */
    function arqvww_wc_is_using_block_template_in_product_catalogue(): bool {
        return arqvww_wc_is_using_block_template_in( 'archive-product' );
    }
}

if ( ! function_exists( 'arqvww_wc_is_using_block_template_in' ) ) {
	/**
	 * Is using the block template in a specific template page?
	 * Requires WooCommerce 7.9 or greater and WordPress 5.9 or greater.
	 *
	 * @param string $template_name The template to check.
	 *
	 * @return bool
	 * @since 4.3.0
	 */
	function arqvww_wc_is_using_block_template_in( $template_name ): bool {
		static $use_blocks = array();
		if ( ! isset( $use_blocks[ $template_name ] ) ) {
			// The blockified templates are available by default since WooCommerce 7.9.
			$use_blocks[ $template_name ] = function_exists( 'WC' ) && version_compare( WC()->version, '7.9.0', '>=' );

			/**
			 * WooCommerce 7.9 includes blockified templates for the following templates,
			 * so, if the template retrieved by the query is not found and it's in this list,
			 * we can assume it's blockified.
			 */
			$blokified_templates = array( 'archive-product', 'product-search-results', 'single-product', 'taxonomy-product_attribute', 'taxonomy-product_cat', 'taxonomy-product_tag' );

			$use_blocks[ $template_name ] = $use_blocks[ $template_name ] && function_exists( 'wp_is_block_theme' ) && wp_is_block_theme();

			if ( $use_blocks[ $template_name ] ) {
				$templates = get_block_templates( array( 'slug__in' => array( $template_name ) ) );

				$is_block_template = function ( $content ) use ( $template_name ) {
					switch ( $template_name ) {
						case 'cart':
							return has_block( 'woocommerce/cart', $content );
						case 'checkout':
							return has_block( 'woocommerce/checkout', $content );
						default:
							return ! has_block( 'woocommerce/legacy-template', $content );
					}
				};

				if ( isset( $templates[0] ) ) {
					$content = $templates[0]->content;
					if ( ! $is_block_template( $content ) ) {
						$use_blocks[ $template_name ] = false;
					} elseif ( has_block( 'core/pattern', $content ) ) {
						// Search also in patterns (only one depth).
						$blocks = parse_blocks( $content );
						foreach ( $blocks as $block ) {
							$name = $block['blockName'];
							if ( 'core/pattern' === $name ) {
								$registry = WP_Block_Patterns_Registry::get_instance();
								$slug     = $block['attrs']['slug'] ?? '';

								if ( $registry->is_registered( $slug ) ) {
									$pattern = $registry->get_registered( $slug );
									if ( ! $is_block_template( $pattern['content'] ) ) {
										$use_blocks[ $template_name ] = false;
										break;
									}
								}
							}
						}
					}
				} elseif ( ! in_array( $template_name, $blokified_templates, true ) ) {
					$use_blocks[ $template_name ] = false;
				}
			}
		}

		return $use_blocks[ $template_name ];
	}
}