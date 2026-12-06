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
 * Direct CSS `color` control with Elementor global palette support.
 *
 * @param string $selector Target selector.
 * @param string $default  Hex fallback.
 * @return array
 */
function cew_gui_color_args( $selector, $default ) {
    return [
        'type'      => \Elementor\Controls_Manager::COLOR,
        'default'   => $default,
        'global'    => [ 'active' => true ],
        'selectors' => [
            $selector => 'color: {{VALUE}};',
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

/**
 * Register Elementor GUI text style controls (heading + color + typography).
 * Use on every user-facing text target so the Style panel can edit it live.
 *
 * @param \Elementor\Widget_Base $widget    Widget instance ($this).
 * @param string                 $id_prefix Unique control id prefix.
 * @param string                 $label     Persian section heading.
 * @param string                 $selector  CSS selector under {{WRAPPER}}.
 * @param string|null            $default_color Optional CEW_COLOR_* default.
 */
function cew_register_gui_text_style( $widget, $id_prefix, $label, $selector, $default_color = null ) {
    $widget->add_control(
        $id_prefix . '_heading',
        [
            'label'     => $label,
            'type'      => \Elementor\Controls_Manager::HEADING,
            'separator' => 'before',
        ]
    );

    if ( null !== $default_color ) {
        $widget->add_control(
            $id_prefix . '_color',
            array_merge(
                [ 'label' => 'رنگ' ],
                cew_gui_color_args( $selector, $default_color )
            )
        );
    }

    $widget->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
            'name'     => $id_prefix . '_typography',
            'selector' => $selector,
        ]
    );
}

/**
 * Register Elementor GUI spacing (responsive padding) for a selector.
 *
 * @param \Elementor\Widget_Base $widget    Widget instance.
 * @param string                 $id_prefix Control id prefix.
 * @param string                 $selector  CSS selector.
 * @param string                 $label     Persian label.
 */
function cew_register_gui_padding( $widget, $id_prefix, $selector, $label = 'فاصله داخلی' ) {
    $widget->add_responsive_control(
        $id_prefix . '_padding',
        [
            'label'      => $label,
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', 'em', 'rem', '%' ],
            'selectors'  => [
                $selector => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
}

/**
 * Register Elementor GUI border-radius control.
 *
 * @param \Elementor\Widget_Base $widget    Widget instance.
 * @param string                 $id_prefix Control id prefix.
 * @param string                 $selector  CSS selector.
 * @param string                 $label     Persian label.
 */
function cew_register_gui_radius( $widget, $id_prefix, $selector, $label = 'گردی گوشه' ) {
    $widget->add_responsive_control(
        $id_prefix . '_radius',
        [
            'label'      => $label,
            'type'       => \Elementor\Controls_Manager::DIMENSIONS,
            'size_units' => [ 'px', '%', 'em', 'rem' ],
            'selectors'  => [
                $selector => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
            ],
        ]
    );
}
