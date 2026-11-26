<?php
/**
 * Plugin Name: ToothIran Elements (المان‌های اختصاصی توث ایران)
 * Description: ویجت‌های اختصاصی المنتور و سیستم طراحی مدرن دندانپزشکی Clinical Precision با لود لوکال فونت وزیرمتن برای سایت توث ایران.
 * Version: 1.0.0
 * Author: ToothIran Engineering
 * Text Domain: toothiran-elements
 */

if (!defined('ABSPATH')) exit;

final class ToothIran_Elements_Plugin {

    const VERSION = '1.0.0';

    private static $_instance = null;

    public static function instance() {
        if (is_null(self::$_instance)) {
            self::$_instance = new self();
        }
        return self::$_instance;
    }

    public function __construct() {
        add_action('plugins_loaded', [$this, 'init']);
    }

    public function init() {
        // Enqueue styles
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('elementor/frontend/after_enqueue_styles', [$this, 'enqueue_frontend_assets']);
        add_action('elementor/editor/after_enqueue_styles', [$this, 'enqueue_frontend_assets']);

        // Register custom category in Elementor
        add_action('elementor/elements/categories_registered', [$this, 'register_categories']);

        // Register widgets in Elementor
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
    }

    public function enqueue_frontend_assets() {
        // 1. Local Vazirmatn Font
        wp_enqueue_style(
            'toothiran-vazirmatn',
            plugins_url('assets/css/fonts.css', __FILE__),
            [],
            self::VERSION
        );

        // 2. Design System Variables
        wp_enqueue_style(
            'toothiran-design-system',
            plugins_url('assets/css/design-system.css', __FILE__),
            ['toothiran-vazirmatn'],
            self::VERSION
        );

        // 3. Widget Styles
        wp_enqueue_style(
            'toothiran-widgets',
            plugins_url('assets/css/widgets.css', __FILE__),
            ['toothiran-design-system'],
            self::VERSION
        );
    }

    public function register_categories($elements_manager) {
        $elements_manager->add_category(
            'toothiran-category',
            [
                'title' => esc_html__('المان‌های اختصاصی توث ایران', 'toothiran-elements'),
                'icon' => 'fa fa-plug',
            ]
        );
    }

    public function register_widgets($widgets_manager) {
        require_once __DIR__ . '/widgets/class-widget-header.php';
        require_once __DIR__ . '/widgets/class-widget-hero.php';
        require_once __DIR__ . '/widgets/class-widget-features.php';
        require_once __DIR__ . '/widgets/class-widget-categories.php';
        require_once __DIR__ . '/widgets/class-widget-products.php';
        require_once __DIR__ . '/widgets/class-widget-promo-banner.php';
        require_once __DIR__ . '/widgets/class-widget-footer.php';

        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Header());
        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Hero());
        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Features());
        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Categories());
        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Products());
        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Promo_Banner());
        $widgets_manager->register(new \ToothIranElements\Widgets\Widget_Footer());
    }
}

ToothIran_Elements_Plugin::instance();
