<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
$checked = $value == 'yes' ? 'checked' : '';

printf(
    '<div class="settings-item">
        <label>%s</label>
        <input type="%s" name="%s" value="%s" placeholder="%s" %s/>
        <span>%s</span>
    </div>',
    esc_html( $label ),
    esc_html( $type ),
    esc_attr( $name ),
    esc_attr( $value ),
    esc_attr( $placeholder ),
    esc_attr( $checked ),
    esc_html( $ex_text )
);