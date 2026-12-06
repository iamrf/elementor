<?php
/**
 * Plugin Name: Custom Elementor Widgets (RTL)
 * Description: ویجت‌های اختصاصی المنتور با پشتیبانی کامل از RTL و فونت وزیرمتن
 * Version: 1.1.0
 * Text Domain: custom-ew
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// لود کردن فونت وزیرمتن و استایل اختصاصی ویجت‌ها
function cew_enqueue_styles() {
    wp_enqueue_style(
        'vazirmatn-font',
        'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css',
        [],
        '33.003'
    );

    wp_enqueue_style(
        'cew-widgets-style',
        plugins_url( 'assets/css/widgets.css', __FILE__ ),
        [ 'vazirmatn-font' ],
        '1.1.0'
    );
}
add_action( 'wp_enqueue_scripts', 'cew_enqueue_styles' );
add_action( 'elementor/editor/after_enqueue_styles', 'cew_enqueue_styles' );

// ثبت دسته‌بندی اختصاصی در پنل المنتور
function cew_add_widget_categories( $elements_manager ) {
    $elements_manager->add_category(
        'custom-rtl-widgets',
        [
            'title' => 'ویجت‌های اختصاصی',
            'icon'  => 'fa fa-plug',
        ]
    );
}
add_action( 'elementor/elements/categories_registered', 'cew_add_widget_categories' );

// ثبت ویجت‌ها
function cew_register_widgets( $widgets_manager ) {
    require_once( __DIR__ . '/widgets/hero-card.php' );
    require_once( __DIR__ . '/widgets/home-hero.php' );

    $widgets_manager->register( new \CEW_Hero_Card_Widget() );
    $widgets_manager->register( new \CEW_Home_Hero_Widget() );
}
add_action( 'elementor/widgets/register', 'cew_register_widgets' );
