<?php
/**
 * Plugin Name: Custom Elementor Widgets (RTL)
 * Description: ویجت‌های اختصاصی المنتور با پشتیبانی کامل از RTL و فونت وزیرمتن
 * Version: 1.6.0
 * Text Domain: custom-ew
 */

if ( ! defined( 'ABSPATH' ) ) exit;

define( 'CEW_VERSION', '1.6.0' );
define( 'CEW_PATH', plugin_dir_path( __FILE__ ) );
define( 'CEW_URL', plugin_dir_url( __FILE__ ) );

/** Unified palette (keep CSS :root + Elementor globals in sync). */
define( 'CEW_COLOR_NAVY', '#002244' );
define( 'CEW_COLOR_INK', '#0a1628' );
define( 'CEW_COLOR_ACCENT', '#fb4f14' );
define( 'CEW_COLOR_SURFACE', '#f7f4ef' );
define( 'CEW_COLOR_SOFT', '#f9f9f9' );
define( 'CEW_COLOR_MUTED', '#4b5563' );
define( 'CEW_COLOR_LINE', '#e5e7eb' );
define( 'CEW_COLOR_WHITE', '#ffffff' );

/** Almas industrial shop palette (bento / catalog widgets). */
define( 'CEW_COLOR_ALMAS_ORANGE', '#F0721B' );
define( 'CEW_COLOR_ALMAS_BLUE', '#2255A4' );
define( 'CEW_COLOR_ALMAS_NAVY', '#121E2E' );
define( 'CEW_COLOR_ALMAS_BG', '#F4F6F9' );
define( 'CEW_COLOR_ALMAS_BORDER', '#E2E8F0' );

require_once CEW_PATH . 'includes/helpers.php';

/**
 * Register assets so Elementor can load them in editor + preview via get_style_depends / get_script_depends.
 */
function cew_register_assets() {
    wp_register_style(
        'vazirmatn-font',
        'https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css',
        [],
        '33.003'
    );

    wp_register_style(
        'cew-widgets-style',
        CEW_URL . 'assets/css/widgets.css',
        [ 'vazirmatn-font' ],
        CEW_VERSION
    );

    wp_register_script(
        'cew-widgets-script',
        CEW_URL . 'assets/js/widgets.js',
        [],
        CEW_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'cew_register_assets', 5 );
add_action( 'elementor/editor/before_enqueue_scripts', 'cew_register_assets', 5 );
add_action( 'elementor/preview/enqueue_styles', 'cew_register_assets', 5 );

/**
 * Always enqueue in frontend + Elementor preview iframe + editor chrome.
 */
function cew_enqueue_assets() {
    cew_register_assets();
    wp_enqueue_style( 'vazirmatn-font' );
    wp_enqueue_style( 'cew-widgets-style' );
    wp_enqueue_script( 'cew-widgets-script' );
}
add_action( 'wp_enqueue_scripts', 'cew_enqueue_assets' );
add_action( 'elementor/preview/enqueue_styles', 'cew_enqueue_assets' );
add_action( 'elementor/preview/enqueue_scripts', 'cew_enqueue_assets' );
add_action( 'elementor/frontend/after_enqueue_styles', 'cew_enqueue_assets' );
add_action( 'elementor/frontend/after_enqueue_scripts', 'cew_enqueue_assets' );
add_action( 'elementor/editor/after_enqueue_styles', 'cew_enqueue_assets' );
add_action( 'elementor/editor/after_enqueue_scripts', 'cew_enqueue_assets' );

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
    require_once CEW_PATH . 'widgets/hero-card.php';
    require_once CEW_PATH . 'widgets/home-hero.php';
    require_once CEW_PATH . 'widgets/navbar.php';
    require_once CEW_PATH . 'widgets/footer.php';
    require_once CEW_PATH . 'widgets/bento-hero-widget.php';
    require_once CEW_PATH . 'widgets/brand-marquee-widget.php';
    require_once CEW_PATH . 'widgets/category-cards-widget.php';
    require_once CEW_PATH . 'widgets/product-slider-widget.php';
    require_once CEW_PATH . 'widgets/trust-strip-widget.php';
    require_once CEW_PATH . 'widgets/faq-widget.php';
    require_once CEW_PATH . 'widgets/testimonials-widget.php';
    require_once CEW_PATH . 'widgets/cta-banner-widget.php';

    $widgets_manager->register( new \CEW_Hero_Card_Widget() );
    $widgets_manager->register( new \CEW_Home_Hero_Widget() );
    $widgets_manager->register( new \CEW_Navbar_Widget() );
    $widgets_manager->register( new \CEW_Footer_Widget() );
    $widgets_manager->register( new \CEW_Bento_Hero_Widget() );
    $widgets_manager->register( new \CEW_Brand_Marquee_Widget() );
    $widgets_manager->register( new \CEW_Category_Cards_Widget() );
    $widgets_manager->register( new \CEW_Product_Slider_Widget() );
    $widgets_manager->register( new \CEW_Trust_Strip_Widget() );
    $widgets_manager->register( new \CEW_Faq_Widget() );
    $widgets_manager->register( new \CEW_Testimonials_Widget() );
    $widgets_manager->register( new \CEW_Cta_Banner_Widget() );
}
add_action( 'elementor/widgets/register', 'cew_register_widgets' );
