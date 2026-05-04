<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

printf(
    '<div class="settings-item">
        <label>%s</label>
        <input type="%s" name="%s" value="%s" placeholder="%s" />
        <span>%s</span>
    </div>',
    esc_html( $label ),
    esc_html( $type ),
    esc_attr( $name ),
    esc_attr( $value ),
    esc_attr( $placeholder ),
    esc_html( $ex_text )
);