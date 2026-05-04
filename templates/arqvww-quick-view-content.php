<?php
defined( 'ABSPATH' ) || exit; // Exit if accessed directly.

$ARQVWW_Frontend = new ARQVWW_Frontend();

while ( have_posts() ) :
	the_post();

	$product_id = get_the_ID();
	$product = wc_get_product($product_id);

	// Get the gallery image IDs
	$gallery_ids = $product->get_gallery_image_ids();
	$custom_class = count($gallery_ids) > 0 ? ' has-arqvww-thumb-slider' : '';

	?>

	<a href="#" class="arqvww-quick-view-close">
		<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
			<path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
		</svg>
	</a>
	<?php if ( ! post_password_required() ) : ?>
		<div id="product-<?php the_ID(); ?>" <?php post_class( 'product' . $custom_class ); ?>>
			<div class="gallery-area">
				<?php echo wp_kses_post($ARQVWW_Frontend->get_quick_view_gallery(get_the_ID())); ?>
			</div>

			<div class="summary-area summary entry-summary">
				<div class="summary-content">
					<?php do_action( 'arqvww_product_summary' ); ?>
				</div>
			</div>

		</div>
	<?php else :
			echo wp_kses_post(get_the_password_form()); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		endif; ?>

	<?php
endwhile; // end of the loop.
