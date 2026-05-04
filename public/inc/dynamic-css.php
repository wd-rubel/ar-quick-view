<?php
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly.

add_action( 'wp_enqueue_scripts', 'arqvww_dynamic_css' );


function arqvww_dynamic_css() {
    // Your array structure
    $ARQVWW_Admin_Settings = new ARQVWW_Admin_Settings();
    $style_properties = $ARQVWW_Admin_Settings->arqvww_get_settings_fields()['styles'];

    // Get saved options
    $saved_data = get_option('arqvww_options')['styles'] ?? [];

    // Initialize CSS string
    $inline_css = '';

    // Loop through the array and build CSS
    foreach ($style_properties as $property) {
        $name = $property['name'] ?? null;
        $type = $property['type'] ?? 'text';

        // Skip if no name
        if (!$name) {
            continue;
        }

        // Get the value from saved data
        $value = $saved_data[$name] ?? '';

        // Skip if no value
        if (!$value) {
            continue;
        }

        // Handle 'spacing' type
        if ($type === 'spacing') {
            $value = sprintf(
                '%s %s %s %s',
                $value['top'] ?? '0',
                $value['right'] ?? '0',
                $value['bottom'] ?? '0',
                $value['left'] ?? '0'
            );
        }

        // Handle 'dimensions' type
        if ($type === 'dimensions') {
            if (isset($property['selector']) && is_array($property['selector'])) {
                foreach ($property['selector'] as $selector => $css_properties) {
                    foreach ($css_properties as $css_property) {
                        if (!empty($value[$css_property])) {
                            $inline_css .= sprintf(
                                '%s { %s: %s; } ',
                                esc_attr($selector),
                                $css_property,
                                $value[$css_property]
                            );
                        }
                    }
                }
            }
            continue;
        }

        // Check if the property has a selector
        if (isset($property['selector']) && is_array($property['selector'])) {
            foreach ($property['selector'] as $selector => $css_property) {
                $inline_css .= sprintf(
                    '%s { %s: %s; } ',
                    esc_attr($selector),
                    $css_property,
                    $value
                );
            }
        }
    }

    // Output inline CSS
    if (!empty($inline_css)) {
        wp_add_inline_style('arqvww-style', $inline_css);
    }
}








