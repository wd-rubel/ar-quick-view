<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

if ( ! class_exists( 'ARQVWW_Admin_Settings' ) ) {
    function sanitize_arqvww_options($input) {
        return map_deep( $input, 'sanitize_text_field' );
    }

    class ARQVWW_Admin_Settings {

        private $arqvww_options;

        public function __construct() {   
            add_action( 'admin_menu', [ $this, 'arqvww_register' ] );
            add_action( 'admin_init', [ $this, 'arqvww_settings' ] );   
        }   
        
        
        // Register menu page
        public function arqvww_register() {
           
            add_menu_page(
                __( 'AR Quick View', 'ar-quick-view' ), 
                __( 'AR Quick View', 'ar-quick-view' ), 
                'manage_options', 
                'arqvww-global-settings', 
                [ $this, 'arqvww_plugin_page' ], 
                plugins_url( 'assets/img/plugin-icon.svg', __FILE__ ),
                100
            );
        }

        // Register settings
        public function arqvww_settings() {

            $settins_sanitize_args = array(
                'type' => 'array',
                'sanitize_callback' => 'sanitize_arqvww_options',
                'default' => null,
            );

            register_setting( 
                'arqvww_options_group', 
                'arqvww_options' ,
                $settins_sanitize_args
            );

            add_settings_section(
                'arqvww_setting_section', 
                '', 
                [ $this, 'arqvww_settings_section' ], 
                'arqvww-menu-settings'
            );

            add_settings_field(
                'arqvww_width', 
                __( 'Width', 'ar-quick-view' ), 
                ' ', 
                'arqvww-menu-settings', 
                'arqvww_setting_section'
            );
        }
        
        // Define settings fields
        public function arqvww_get_settings_fields() {
            return [
                'settings' => [
                    [
                        'id'    => 'section_start',
                        'name'  => 'section_start',
                        'type'  => 'section-start',
                        'label' => __( 'Quick View Button Settings', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'show_icon',
                        'name'  => 'show_icon',
                        'type'  => 'checkbox',
                        'label' => __( 'Show Qick View Icon', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'show_label',
                        'name'  => 'show_label',
                        'type'  => 'checkbox',
                        'label' => __( 'Show Qick View Label', 'ar-quick-view' ),
                        
                    ],
                    [
                        'id'    => 'section_end',
                        'name'  => 'section_end',
                        'type'  => 'section-end',
                    ],
                    [
                        'id'    => 'label_text',
                        'name'  => 'label_text',
                        'type'  => 'text',
                        'label' => __( 'Quick View Label', 'ar-quick-view' ),
                        'placeholder' => 'Quick View',
                    ],
                    
                ],
                'slider_settings' => [
                    [
                        'id'    => 'section_start',
                        'name'  => 'section_start',
                        'type'  => 'section-start',
                        'label' => __( 'Preview Slider Settings', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'preview_image_size',
                        'name'  => 'preview_image_size',
                        'type'  => 'dimensions',
                        'label' => __( 'Image Size', 'ar-quick-view' ),
                        'desc' => __( 'Enter number  with unit. ex: 200px. Regenerate image size after change sizes.', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'slider_nav',
                        'name'  => 'slider_nav',
                        'type'  => 'checkbox',
                        'label' => __( 'Navigation', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'section_end',
                        'name'  => 'section_end',
                        'type'  => 'section-end',
                    ],
                    [
                        'id'    => 'section_start',
                        'name'  => 'section_start',
                        'type'  => 'section-start',
                        'label' => __( 'Thumbnail Slider Settings', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'enable_thumb_slider',
                        'name'  => 'enable_thumb_slider',
                        'type'  => 'checkbox',
                        'label' => __( 'Enable Thumbnail Slider', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'thumb_slides_per_view',
                        'name'  => 'thumb_slides_per_view',
                        'type'  => 'number',
                        'label' => __( 'Slides Per View', 'ar-quick-view' ),
                      
                    ],
                    [
                        'id'    => 'thumb_slider_autoplay',
                        'name'  => 'thumb_slider_autoplay',
                        'type'  => 'checkbox',
                        'label' => __( 'Autoplay', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'thumb_slider_nav',
                        'name'  => 'thumb_slider_nav',
                        'type'  => 'checkbox',
                        'label' => __( 'Navigation', 'ar-quick-view' ),
                        
                    ],
                    [
                        'id'    => 'thumb_slider_style',
                        'name'  => 'thumb_slider_style',
                        'type'  => 'select',
                        'label' => __( 'Style', 'ar-quick-view' ),
                        'options' => [
                            '1' => 'Style One',
                        ]
                    ],
                    [
                        'id'    => 'section_end',
                        'name'  => 'section_end',
                        'type'  => 'section-end',
                    ],
                    
                ],
                'styles' => [
                    [
                        'id'    => 'section_start',
                        'name'  => 'section_start',
                        'type'  => 'section-start',
                        'label' => __( 'Modal', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'modal_size',
                        'name'  => 'modal_size',
                        'type'  => 'dimensions',
                        'label' => __( 'Modal Contenets Size', 'ar-quick-view' ),
                        'desc' => __( 'Enter number  with unit. ex: 20px', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-modal-body div#arqvww-quick-view-content .product' => ['height', 'width']
                        ]
                       
                    ],
                    [
                        'id'    => 'modal_size_with_thumbs',
                        'name'  => 'modal_size_with_thumbs',
                        'type'  => 'dimensions',
                        'label' => __( 'Modal Contenets Size With Thumbs Slider', 'ar-quick-view' ),
                        'desc' => __( 'Enter number  with unit. ex: 20px', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-modal-body div#arqvww-quick-view-content .product.has-arqvww-thumb-slider' => ['height', 'width']
                        ]
                       
                    ],
                    [
                        'id'    => 'gallery_area_size',
                        'name'  => 'gallery_area_size',
                        'type'  => 'dimensions',
                        'label' => __( 'Gallery Area Size', 'ar-quick-view' ),
                        'desc' => __( 'Enter number  with unit. ex: 300px', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-modal-body div#arqvww-quick-view-content .product .gallery-area' => ['height', 'width']
                        ]
                       
                    ],
                    [
                        'id'    => 'modal_bg',
                        'name'  => 'modal_bg',
                        'type'  => 'wpcolor',
                        'label' => __( 'Background', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-modal-body' => 'background-color'
                        ]
                    ],
                    [
                        'id'    => 'modal_overlay',
                        'name'  => 'modal_overlay',
                        'type'  => 'wpcolor',
                        'label' => __( 'Overlay', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-quick-view-overlay' => 'background'
                        ]
                    ],
                    [
                        'id'    => 'close_icon_color',
                        'name'  => 'close_icon_color',
                        'type'  => 'wpcolor',
                        'label' => __( 'Close Icon Color', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-modal-body a.arqvww-quick-view-close' => 'color'
                        ]
                    ],
                    [
                        'id'    => 'close_icon_bg',
                        'name'  => 'close_icon_bg',
                        'type'  => 'wpcolor',
                        'label' => __( 'Close Icon Background', 'ar-quick-view' ),
                        'selector' => [
                            'div#arqvww-quick-view-modal .arqvww-modal-body a.arqvww-quick-view-close' => 'background'
                        ]
                    ],
                    [
                        'id'    => 'section_end',
                        'name'  => 'section_end',
                        'type'  => 'section-end',
                    ],
                    [
                        'id'    => 'section_start',
                        'name'  => 'section_start',
                        'type'  => 'section-start',
                        'label' => __( 'Quick View Button', 'ar-quick-view' ),
                    ],
                    [
                        'id'    => 'button_color',
                        'name'  => 'button_color',
                        'type'  => 'wpcolor',
                        'label' => __( 'Color', 'ar-quick-view' ),
                        'selector' => [
                            '.arqvww-quick-view-button-wrapper .arqvww-quick-view-button' => 'color'
                        ]
                    ],
                    [
                        'id'    => 'button_font_size',
                        'name'  => 'button_font_size',
                        'type'  => 'text',
                        'label' => __( 'Size', 'ar-quick-view' ),
                        'placeholder' => '14px',
                        'ex_text' => __( 'for ex: 14px', 'ar-quick-view' ),
                        'selector' => [
                            '.arqvww-quick-view-button-wrapper .arqvww-quick-view-button' => 'font-size'
                        ]
                    ],
                    [
                        'id'    => 'button_margin',
                        'name'  => 'button_margin',
                        'type'  => 'spacing',
                        'label' => __( 'Margin', 'ar-quick-view' ),
                        'placeholder' => '0 5px 0 5px',
                        'desc' => __( 'Enter number  with unit. ex: 20px', 'ar-quick-view' ),
                        'selector' => [
                            '.arqvww-quick-view-button-wrapper' => 'margin'
                        ]
                    ],
                    [
                        'id'    => 'button_padding',
                        'name'  => 'button_padding',
                        'type'  => 'spacing',
                        'label' => __( 'Padding', 'ar-quick-view' ),
                        'placeholder' => '0 5px 0 5px',
                        'desc' => __( 'Enter number  with unit. ex: 20px', 'ar-quick-view' ),
                        'selector' => [
                            '.arqvww-quick-view-button-wrapper .arqvww-quick-view-button' => 'padding'
                        ]
                    ],

                    [
                        'id'    => 'section_end',
                        'name'  => 'section_end',
                        'type'  => 'section-end',
                    ],
                ]
            ];
        }

        // Render the plugin page
        public function arqvww_plugin_page() {

            $arqvww_settings_fields = $this->arqvww_get_settings_fields();
            $arqvww_settings_settings_fields = $arqvww_settings_fields['settings'];
            $arqvww_slider_settings_fields = $arqvww_settings_fields['slider_settings'];
            $arqvww_style_fields = $arqvww_settings_fields['styles'];
            
            ?>
            <h1><?php esc_html_e( 'AR Quick View Settings', 'ar-quick-view' ); ?></h1>
            <?php settings_errors(); ?>
            <div class="arqvww-settings-tabs-container">
                <form method="POST" action="#" name="arqvww_options">

                    <?php wp_nonce_field( 'arqvww_save_settings_action', 'arqvww_settings_nonce' ); ?>

                    <div class="tabs arqvww-settings-tabs">
                        <ul id="tabs-nav">
                            
                            <li class="active"><a href="#tab_menu_general_settings"><?php esc_html_e( 'General options', 'ar-quick-view' ); ?></a></li>
                            <li><a href="#tab_menu_slider_settings"><?php esc_html_e( 'Slider options', 'ar-quick-view' ); ?></a></li>
                            <li><a href="#tab_menu_styles"><?php esc_html_e( 'Design', 'ar-quick-view' ); ?></a></li>
                        </ul>
                        <div class="tab-contents-wrapper">
                            
                            <div id="tab_menu_general_settings" class="tab-content">
                                <?php 
                                    
                                    
                                    $this->stylearqvww_render_settings_fields($arqvww_settings_settings_fields, 'settings');
                                ?>
                            </div>
                            <div id="tab_menu_slider_settings" class="tab-content" style="display: none;">
                                <?php 
                                    
                                    
                                    $this->stylearqvww_render_settings_fields($arqvww_slider_settings_fields, 'settings');
                                ?>
                            </div>
                            <div id="tab_menu_styles" class="tab-content" style="display: none;">
                                <?php 
                                    
                                    $this->stylearqvww_render_settings_fields($arqvww_style_fields, 'styles');
                                ?>
                            </div>
                        </div>
                    </div>
                    <?php 
                    submit_button(); 

                    $form_data = [];

                    if(isset($_POST['arqvww_options']) && !empty($_POST['arqvww_options'])){

                        // Nonce check
                        if ( ! isset( $_POST['arqvww_settings_nonce'] ) || ! wp_verify_nonce( sanitize_text_field(wp_unslash($_POST['arqvww_settings_nonce'])), 'arqvww_save_settings_action' ) ) {
                            wp_die( esc_html__( 'Security check failed. Please try again.', 'ar-quick-view' ) );
                        }

                        $form_data = map_deep(wp_unslash($_POST['arqvww_options']), 'sanitize_text_field');
                        update_option( 'arqvww_options', $form_data );
                    }

                   

                    ?>
                </form>
            </div>
            <?php
        }

     

        public function arqvww_settings_section() {}

        public function stylearqvww_render_settings_fields($settings_fields = [], $section_key = 'settings') {
            
            $saved_data = get_option('arqvww_options')[$section_key] ?? [];

            // Nonce check
            if ( isset($_POST['arqvww_options']) ) {

                if (
                    ! isset($_POST['arqvww_settings_nonce']) ||
                    ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['arqvww_settings_nonce'] ) ), 'arqvww_save_settings_action' )
                ) {
                    wp_die( esc_html__( 'Security check failed. Please try again.', 'ar-quick-view' ) );
                }
            
                // Update saved data with posted form data
                if ( count($_POST['arqvww_options']) > 0 ) {
                    $saved_data = map_deep( wp_unslash($_POST['arqvww_options']), 'sanitize_text_field' );
                    $saved_data = $saved_data[$section_key] ?? [];
                }
            }

            // Loop through the settings fields
            foreach ($settings_fields as $field) {
                // Extract field properties with defaults
                $field_name = $field['name'] ?? '';
                $default_value = isset($field['default']) ? $field['default'] : '';

                $value = isset($saved_data[$field_name]) && !empty($saved_data[$field_name]) ? $saved_data[$field_name] : '';

                if( empty($value) && !empty($default_value)){
                    $value = $default_value;
                }

                $name = sprintf('arqvww_options[%s][%s]', $section_key, $field_name);

                // Prepare additional attributes
                $placeholder = $field['placeholder'] ?? '';
                $label = $field['label'] ?? '';
                $type = $field['type'] ?? '';
                $desc = $field['desc'] ?? '';
                $ex_text = $field['ex_text'] ?? '';

                // Include the appropriate field type template
                include 'fields/' . $type . '.php';
            }
        }


    }



    new ARQVWW_Admin_Settings();
}
