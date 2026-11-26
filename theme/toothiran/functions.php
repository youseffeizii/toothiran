<?php
/**
 * Toothiran Store theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

define( 'TI_VERSION', '1.0.0' );

require_once get_template_directory() . '/inc/defaults.php';
require_once get_template_directory() . '/inc/options.php';
require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/woo.php';
require_once get_template_directory() . '/inc/performance.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'toothiran', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 200, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_image_size( 'ti-card', 640, 640, false );
	register_nav_menus( array(
		'primary'  => 'منوی اصلی (کنار دکمهٔ دسته‌بندی)',
		'footer_1' => 'فوتر – ستون ۱',
		'footer_2' => 'فوتر – ستون ۲',
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'toothiran', $uri . '/assets/css/theme.css', array(), TI_VERSION );
	wp_add_inline_style( 'toothiran', sprintf(
		':root{--forest:%1$s;--ink:%1$s;--emerald:%2$s;--emerald-d:%2$s;--brass:%3$s}',
		esc_attr( ti_opt( 'color_primary' ) ?: '#12392f' ),
		esc_attr( ti_opt( 'color_accent' ) ?: '#1d7a62' ),
		esc_attr( ti_opt( 'color_brass' ) ?: '#b8823a' )
	) );
	wp_enqueue_script( 'toothiran', $uri . '/assets/js/theme.js', array(), TI_VERSION, true );
	wp_localize_script( 'toothiran', 'TI', array(
		'ajax'      => class_exists( 'WC_AJAX' ) ? WC_AJAX::get_endpoint( '%%endpoint%%' ) : home_url( '/?wc-ajax=%%endpoint%%' ),
		'shop'      => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
		'cart'      => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		'checkout'  => function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '',
		'fa'        => (bool) ti_opt( 'persian_digits' ),
		'dealsEnd'  => ti_opt( 'deals_end' ),
		'i18n'      => array(
			'added'   => '✓ به سبد خرید اضافه شد',
			'viewCart'=> 'مشاهدهٔ سبد',
			'cmpMax'  => 'حداکثر ۳ کالا را می‌توانید مقایسه کنید',
			'cmpMin'  => 'برای مقایسه حداقل ۲ کالا انتخاب کنید',
			'error'   => 'خطا در انجام عملیات؛ دوباره تلاش کنید.',
		),
	) );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) wp_enqueue_script( 'comment-reply' );
} );

/* Preload the heavy body weight only */
add_action( 'wp_head', function () {
	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>', esc_url( get_template_directory_uri() . '/assets/fonts/Vazirmatn-FD-Regular.woff2' ) );
}, 1 );

/* The theme is Persian/RTL only: force RTL even if the site language is not fa_IR */
add_filter( 'language_attributes', function () { return 'lang="fa-IR" dir="rtl"'; } );
add_filter( 'excerpt_length', function () { return 28; } );
add_filter( 'excerpt_more', function () { return '…'; } );
add_filter( 'body_class', function ( $c ) { $c[] = 'ti'; return $c; } );

/**
 * Elementor Pro: by default it replaces the theme's header.php/footer.php with its Theme Builder templates
 * whenever the active theme does not register those locations. This theme draws its own header, footer,
 * cart drawer and mobile bar, so declare every core location as "handled by the theme" and never call
 * elementor_theme_do_location() — Elementor's header/footer/single/archive templates will then not take over.
 */
add_action( 'elementor/theme/register_locations', function ( $manager ) {
	if ( method_exists( $manager, 'register_all_core_location' ) ) {
		$manager->register_all_core_location();
	} elseif ( method_exists( $manager, 'register_core_location' ) ) {
		foreach ( array( 'header', 'footer', 'single', 'archive' ) as $loc ) $manager->register_core_location( $loc );
	}
}, 10 );

/**
 * Make the theme's home page win over page templates forced by builders (Elementor Canvas, etc.).
 * Can be turned off in Toothiran → Theme settings → Banners.
 */
add_filter( 'template_include', function ( $tpl ) {
	if ( is_front_page() && ti_opt( 'force_home' ) ) {
		$own = get_template_directory() . '/front-page.php';
		if ( file_exists( $own ) ) return $own;
	}
	return $tpl;
}, PHP_INT_MAX );
