<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Shared Elementor control options for CEW palette colors.
 * Enables the Global color picker so widgets stay on the site palette.
 *
 * @param string $css_var   Custom property name, e.g. --cew-footer-accent
 * @param string $selector  Elementor selector, e.g. {{WRAPPER}} .cew-footer
 * @param string $default   Hex fallback from CEW_COLOR_*
 * @return array
 */
function cew_palette_color_args( $css_var, $selector, $default = CEW_COLOR_ACCENT ) {
    return [
        'type'      => \Elementor\Controls_Manager::COLOR,
        'default'   => $default,
        'global'    => [ 'active' => true ],
        'selectors' => [
            $selector => $css_var . ': {{VALUE}};',
        ],
    ];
}

/**
 * Enable Elementor dynamic tags on a control config array.
 *
 * @param array $args Control args.
 * @return array
 */
function cew_with_dynamic( array $args ) {
    $args['dynamic'] = [ 'active' => true ];
    return $args;
}
