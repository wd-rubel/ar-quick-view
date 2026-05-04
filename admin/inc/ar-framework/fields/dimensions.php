<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly
$height = 0;
$width = 0;

if(isset($value['height'])){
    $height = $value['height'];
}
if(isset($value['width'])){
    $width = $value['width'];
}
if(isset($value['placeholder'])){
    $placeholder = $value['placeholder'];
}

printf(
    '<div class="settings-item">
        <label>%s</label>
        <div class="sub-section">
            <div class="settings-items">
                <div class="settings-item">
                    <label>Height</label>
                    <input type="text" name="%s[height]" value="%s" placeholder="0" />
                    <span>%s</span>
                </div>
                <div class="settings-item">
                    <label>Width</label>
                    <input type="text" name="%s[width]" value="%s" placeholder="0" />
                    <span>%s</span>
                </div>
            </div>
            <p class="desc">%s</p>
        </div>
        
    </div>',
    esc_html( $label ),
    esc_attr( $name ),
    esc_attr( $height ),
    esc_html( $ex_text ),
    esc_attr( $name ),
    esc_attr( $width ),
    esc_html( $ex_text ),
    esc_html( $desc )
);
