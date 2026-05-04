<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>
<div class="settings-item">
    <label><?php echo esc_html( $label ); ?></label>
    <select name="<?php echo esc_attr($name); ?>" id="icon_position_select">
        <?php 
            $options = isset($field['options']) && count($field['options']) > 0 ? $field['options'] : '';

            if(!empty($options)){
                foreach ($options as $key => $option) { 
                    ?>
                    <option value="<?php echo esc_attr($key); ?>" <?php selected( $value, $key ); ?>>
                        <?php echo esc_html( $option ); ?>
                    </option>
               <?php }
            }
            
        ?>
    </select>
</div>
<?php 
