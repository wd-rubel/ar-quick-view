<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

printf(
    '<div class="settings-item">
        <label>%s</label>
        <input type="text" name="%s" value="%s" placeholder="%s" class="wp-color-picker"/>
        <span>%s</span>
    </div>',
    esc_html( $label ),
    esc_attr( $name ),
    esc_attr( $value ),
    esc_attr( $placeholder ),
    esc_html( $ex_text )
);