<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
class ARQVWW_Frontend {


    public function __construct(Type $var = null) {

        // Quick view AJAX.
        add_action( 'wp_ajax_arqvww_get_quick_view_contents', array( $this, 'arqvww_get_quick_view_contents' ) );
        add_action( 'wp_ajax_nopriv_arqvww_get_quick_view_contents', array( $this, 'arqvww_get_quick_view_contents' ) );
        
        add_action( 'wp_ajax_arqvww_get_variation_image_by_id', array( $this, 'arqvww_get_variation_image_by_id' ) );
        add_action( 'wp_ajax_nopriv_arqvww_get_variation_image_by_id', array( $this, 'arqvww_get_variation_image_by_id' ) );
        
    }

    
   public function arqvww_get_variation_image_by_id(){

    // Nonce check
    if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field(wp_unslash($_POST['nonce'])), 'arqvww_nonce' ) ) {
        wp_die( esc_html__( 'Security check failed. Please try again.', 'ar-quick-view' ) );
    }

    if(isset($_POST['variation_image_id']) && !empty($_POST['variation_image_id'])){
        $variation_image_id = sanitize_text_field( wp_unslash( $_POST['variation_image_id'] ) );
        $image_size = 'ar_quick_view_image_size';
        $image_src = wp_get_attachment_image_src( $variation_image_id, $image_size );
        $thumb_image_src = wp_get_attachment_image_src( $variation_image_id, 'thumbnail' );

        wp_send_json_success( array('preview' =>$image_src[0], 'thumb' => $thumb_image_src[0]) );

        wp_die();

    }

   }
    


    public function arqvww_add_quick_view_btn( $product_id = 0, $label = '', $return = false ) {

        global $product;

        if ( ! $product_id && $product instanceof WC_Product ) {
            $product_id = $product->get_id();
        }

        $plugins_options = get_option( 'arqvww_options', [] );
        $plugins_settings = isset($plugins_options['settings']) && !empty($plugins_options['settings']) ? $plugins_options['settings'] : '';

        $icon = '';
        
        if(isset($plugins_settings['show_icon'])){
            $icon = '<span class="arqvww-icon dashicons dashicons-visibility"></span>'; 
        }

        if(isset($plugins_settings['show_label'])){
            $label_text = isset($plugins_settings['label_text']) && !empty($plugins_settings['label_text']) ? $plugins_settings['label_text'] : '';
            $label = '<span class="label">' . $label_text . '</span>';
        }

        $button = '';
        if ( $product_id ) {

            $button = '<div class="arqvww-quick-view-button-wrapper"><a href="#" class="arqvww-quick-view-button button" data-product_id="' . esc_attr( $product_id ) . '">';
            $button .= $icon;
            $button .= $label;
            $button .= '</a></div>';

            $button = apply_filters( 'arqvww_get_quick_view_btn_html', $button, $label, $product );
        }

        if ( $return ) {
            return $button;
        }

        echo wp_kses_post($button);  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public function arqvww_add_button_after_add_to_cart_block( $add_to_cart, $product ) {
        ob_start();
        echo '<div class="arqvww-quick-view-block-button-wrapper" style="text-align:center">';
        $this->arqvww_add_quick_view_btn( $product->get_id() );
        echo '</div>';
        $button = ob_get_clean();
        return $add_to_cart . $button;
    }

    public function get_full_description() {
        ob_start();
        ?>
        <div itemprop="description">
            <?php
            
            global $wp_embed;
            $content = apply_filters( 'arqvww_product_description', get_the_content() );

            echo wp_kses_post($content);
            ?>
        </div>
        <?php
        echo ob_get_clean();  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public function get_quick_view_gallery($product_id) {
        // Get the product object
        $product = wc_get_product($product_id);
    
        if (!$product) {
            return; // Exit if the product doesn't exist
        }
    
        $image_size = 'ar_quick_view_image_size';
        

        // Get the thumbnail ID
        $thumbnail_id = $product->get_image_id();


        $preview_image_src = wp_get_attachment_image_src($thumbnail_id, $image_size);
        $preview_image_url = $preview_image_src[0];
        $preview_image_width = $preview_image_src[1];
        $preview_image_height = $preview_image_src[2];

        //$preview_image_height = wp_get_attachment_image_url($thumbnail_id, $image_size);

        $thumb_image_url = wp_get_attachment_image_url($thumbnail_id, 'thumbnail');
    
        // Get the gallery image IDs
        $gallery_ids = $product->get_gallery_image_ids();
        
        // Combine thumbnail and gallery images
        $image_ids = array_merge([$thumbnail_id], $gallery_ids);

      
    
        do_action( 'arqvww_product_image' );

        // Generate HTML for Swiper.js slider
        ob_start();
        
        ?>
        <div class="arqvww-sliders-wrapper">
                <div class="swiper-container arqvww-main-slider" data-default_image="<?php echo esc_url( $preview_image_url )?>">
                    <div class="swiper-wrapper">
                        <?php foreach ($image_ids as $image_id): ?>
                            <div class="swiper-slide">
                                <img src="<?php echo esc_url(wp_get_attachment_image_url($image_id, $image_size)); ?>" alt="gallery-image">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Navigation buttons -->
                    <div class="swiper-button-next thumb-next swiper-button"></div>
                    <div class="swiper-button-prev thumb-prev swiper-button"></div>
                </div>
            <?php 
                if(count($image_ids) > 1){
                    ?>
                    <div class="swiper-container arqvww-thumb-slider" data-default_image="<?php echo esc_url( $thumb_image_url )?>">
                        <div class="swiper-wrapper">
                            <?php foreach ($image_ids as $image_id): ?>
                                <div class="swiper-slide">
                                    <img src="<?php echo esc_url(wp_get_attachment_image_url($image_id, 'thumbnail')); ?>" alt="">
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <!-- Navigation buttons -->
                        <div class="swiper-button-next thumb-next swiper-button"></div>
                        <div class="swiper-button-prev thumb-prev swiper-button"></div>
                    </div>
                    <?php
                }
            ?>
        </div>
        
        
       <?php
        return ob_get_clean();
    }
    

    public function arqvww_get_quick_view_contents() {
    

        // Nonce check
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field(wp_unslash($_POST['nonce'])), 'arqvww_nonce' ) ) {
            wp_die( esc_html__( 'Security check failed. Please try again.', 'ar-quick-view' ) );
        }

        if ( ! isset( $_REQUEST['product_id'] ) ) {
            die();
        }

        

        $product_id = intval( $_REQUEST['product_id'] );

        // Set the main wp query for the product.
        wp( 'p=' . $product_id . '&post_type=product' );
        
        ob_start();
        wc_get_template( 'arqvww-quick-view-content.php', array(), '', ARQVWW_DIR_PATH . 'templates/' );
        $html = ob_get_contents();  // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
        ob_end_clean();

        wp_send_json_success( array(
            'html' => $html,
        ));

        die();
        
    }

}

new ARQVWW_Frontend();