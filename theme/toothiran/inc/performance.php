<?php
/**
 * Performance: stop Elementor / old plugin assets and Google Fonts from loading on the theme's own pages,
 * and make product-card images use a real small size instead of the multi-megabyte original.
 * Safe to include more than once (everything is guarded).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! function_exists( 'ti_perf_theme_page' ) ) {

	/** True on pages drawn by this theme (not by the Elementor editor / Elementor-built pages). */
	function ti_perf_theme_page() {
		if ( is_admin() || isset( $_GET['elementor-preview'] ) || isset( $_GET['elementor_library'] ) ) return false;
		if ( is_front_page() ) {
			// the theme draws the home page unless "force_home" was explicitly switched off in the theme settings
			$o = get_option( 'ti_opts' );
			if ( ! ( is_array( $o ) && array_key_exists( 'force_home', $o ) && ! $o['force_home'] ) ) return true;
		}
		if ( is_singular() ) {
			$id = get_queried_object_id();
			if ( $id && 'builder' === get_post_meta( $id, '_elementor_edit_mode', true ) ) return false;
		}
		return true;
	}

	function ti_perf_handle_is_heavy( $h ) {
		return (bool) preg_match( '/^(elementor|e-|widget-|swiper|font-awesome|fontawesome|google-fonts|smartmenus|toothiran-(fonts|compiled|vazirmatn|design|widgets))|-gf-|webpack/i', $h );
	}

	function ti_perf_dequeue_assets() {
		if ( ! ti_perf_theme_page() ) return;
		global $wp_styles, $wp_scripts;
		if ( $wp_styles ) foreach ( (array) $wp_styles->queue as $h ) {
			if ( ti_perf_handle_is_heavy( $h ) ) { wp_dequeue_style( $h ); wp_deregister_style( $h ); }
		}
		if ( $wp_scripts ) foreach ( (array) $wp_scripts->queue as $h ) {
			if ( ti_perf_handle_is_heavy( $h ) ) { wp_dequeue_script( $h ); wp_deregister_script( $h ); }
		}
		// Gutenberg block CSS is only needed on pages that actually contain blocks (cart/checkout/blog posts)
		$needs_blocks = ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) || is_singular( 'post' ) || is_page();
		if ( ! $needs_blocks ) {
			foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'wc-blocks-style', 'classic-theme-styles', 'global-styles' ) as $h ) wp_dequeue_style( $h );
		}
	}
	add_action( 'wp_enqueue_scripts', 'ti_perf_dequeue_assets', 99999 );
	add_action( 'wp_print_styles', 'ti_perf_dequeue_assets', 1 );
	add_action( 'wp_print_scripts', 'ti_perf_dequeue_assets', 1 );
	add_action( 'wp_print_footer_scripts', 'ti_perf_dequeue_assets', 1 );

	// Elementor's own Google Fonts requests (slow or blocked for visitors in Iran)
	add_filter( 'elementor/frontend/print_google_fonts', function ( $print ) { return ti_perf_theme_page() ? false : $print; } );

	/** Cards ask for the "ti-card" size; older uploads don't have it, so use a real intermediate size instead of the full original. */
	add_filter( 'image_downsize', function ( $out, $id, $size ) {
		if ( 'ti-card' !== $size ) return $out;
		foreach ( array( 'ti-card', 'medium_large', 'woocommerce_single', 'medium' ) as $s ) {
			$i = image_get_intermediate_size( $id, $s );
			if ( $i && ! empty( $i['url'] ) ) return array( $i['url'], $i['width'], $i['height'], true );
		}
		return $out;
	}, 5, 3 );

	/** Let the browser pick the smallest candidate: cards are ~280px wide on desktop and half the screen on phones. */
	add_filter( 'wp_get_attachment_image_attributes', function ( $attr, $att, $size ) {
		if ( 'ti-card' === $size ) $attr['sizes'] = '(max-width:760px) 50vw, (max-width:1100px) 33vw, 300px';
		return $attr;
	}, 10, 3 );

	// Don't ship the emoji script/styles and the wp-embed script
	add_action( 'init', function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_generator' );
	} );
	add_action( 'wp_footer', function () { wp_deregister_script( 'wp-embed' ); }, 1 );
}
