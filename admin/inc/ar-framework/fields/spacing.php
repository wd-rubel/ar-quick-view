<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

$left = '';
$right = '';
$top = '';
$bottom = '';

if(isset($value['left'])){
    $left = $value['left'];
}
if(isset($value['right'])){
    $right = $value['right'];
}
if(isset($value['top'])){
    $top = $value['top'];
}
if(isset($value['bottom'])){
    $bottom = $value['bottom'];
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
                    <label>Top</label>
                    <input type="text" name="%s[top]" value="%s" placeholder="0" />
                    <span>%s</span>
                </div>
                <div class="settings-item">
                    <label>Left</label>
                    <input type="text" name="%s[left]" value="%s" placeholder="0" />
                    <span>%s</span>
                </div>
                <div class="settings-item">
                    <label>Bottom</label>
                    <input type="text" name="%s[bottom]" value="%s" placeholder="0" />
                    <span>%s</span>
                </div>
                <div class="settings-item">
                    <label>Right</label>
                    <input type="text" name="%s[right]" value="%s" placeholder="0" />
                    <span>%s</span>
                </div>
            </div>
            <p class="desc">%s</p>
        </div>
        
    </div>',
    esc_html( $label ),

    esc_attr( $name ),
    esc_attr( $top ),
    esc_html( $ex_text ),

    esc_attr( $name ),
    esc_attr( $left ),
    esc_html( $ex_text ),

    esc_attr( $name ),
    esc_attr( $bottom ),
    esc_html( $ex_text ),

    esc_attr( $name ),
    esc_attr( $right ),
    esc_html( $ex_text ),

    esc_html( $desc )
);