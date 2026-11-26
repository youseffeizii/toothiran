<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/** SVG icon via the sprite printed in the footer/header. */
function ti_icon( $name, $class = '' ) {
	return '<svg class="ico ' . esc_attr( $class ) . '" aria-hidden="true"><use href="#i-' . esc_attr( $name ) . '"/></svg>';
}

function ti_sprite() {
	$f = get_template_directory() . '/inc/sprite.svg';
	if ( file_exists( $f ) ) echo file_get_contents( $f ); // phpcs:ignore
}

function ti_img( $url, $fallback = '' ) {
	return $url ? esc_url( $url ) : esc_url( $fallback );
}

/** Pick an icon from a category name (admin can override per-category). */
function ti_guess_icon( $name ) {
	$map = array(
		'steril|اتوکلاو|ضدعفونی|ضد عفونی|استریل|دستکش|ماسک|یکبار' => 'steril',
		'اندو|اپکس|فایل|گوتا|سیلر|روتاری|کانال' => 'endo',
		'توربین|هندپیس|آنگل|الماس|دیسک|پرداخت|پولیش' => 'turbine',
		'رادیو|فیلم|RVG|سنسور' => 'xray',
		'ایمپلنت|جراحی|سرسوزن|هموسپون|خون بند|خونبند' => 'implant',
		'لابراتوار|قالب|پروتز|آکریل|گچ|آلژینات|موم' => 'lab',
		'یونیت|صندلی|دستگاه|موتور|جرمگیر' => 'chair',
	);
	foreach ( $map as $re => $icon ) {
		if ( preg_match( '/' . $re . '/ui', $name ) ) return $icon;
	}
	return 'tooth';
}

function ti_term_icon( $term ) {
	$i = get_term_meta( $term->term_id, 'ti_icon', true );
	return $i ?: ti_guess_icon( $term->name );
}

/** Per-category icon field in the product-category editor. */
add_action( 'product_cat_add_form_fields', function () {
	echo '<div class="form-field"><label>آیکون قالب</label><select name="ti_icon"><option value="">خودکار</option>';
	foreach ( ti_icon_choices() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $l ) . '</option>';
	echo '</select></div>';
} );
add_action( 'product_cat_edit_form_fields', function ( $term ) {
	$cur = get_term_meta( $term->term_id, 'ti_icon', true );
	echo '<tr class="form-field"><th><label>آیکون قالب</label></th><td><select name="ti_icon"><option value="">خودکار</option>';
	foreach ( ti_icon_choices() as $k => $l ) echo '<option value="' . esc_attr( $k ) . '" ' . selected( $cur, $k, false ) . '>' . esc_html( $l ) . '</option>';
	echo '</select><p class="description">آیکونی که در میانبر دسته‌ها و منوی بزرگ نمایش داده می‌شود (اگر دسته تصویر نداشته باشد).</p></td></tr>';
} );
add_action( 'created_product_cat', 'ti_save_term_icon' );
add_action( 'edited_product_cat', 'ti_save_term_icon' );
function ti_save_term_icon( $id ) {
	if ( isset( $_POST['ti_icon'] ) ) update_term_meta( $id, 'ti_icon', sanitize_key( wp_unslash( $_POST['ti_icon'] ) ) );
}

function ti_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	printf( '<a class="logo" href="%s"><img src="%s" alt="%s"></a>', esc_url( home_url( '/' ) ), esc_url( get_template_directory_uri() . '/assets/img/logo.png' ), esc_attr( get_bloginfo( 'name' ) ) );
}

function ti_phone_link() {
	$p = ti_opt( 'phone_link' );
	return $p ? 'tel:' . preg_replace( '/[^0-9+]/', '', $p ) : '';
}

function ti_proforma_url() {
	$u = ti_url( ti_opt( 'proforma_url' ) );
	return $u ?: ti_phone_link();
}

/** Latest-level categories ordered by product count. */
function ti_top_terms( $limit, $parent = 0 ) {
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => $parent, 'orderby' => 'count', 'order' => 'DESC', 'number' => $limit + 3 ) );
	if ( is_wp_error( $terms ) ) return array();
	$out = array();
	foreach ( $terms as $t ) {
		if ( 'uncategorized' === $t->slug || 'بدون-دسته-بندی' === $t->slug ) continue;
		$out[] = $t;
		if ( count( $out ) >= $limit ) break;
	}
	return $out;
}

function ti_terms_by_ids( $ids ) {
	$ids = array_filter( array_map( 'intval', (array) $ids ) );
	if ( ! $ids ) return array();
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'include' => $ids, 'orderby' => 'include', 'hide_empty' => false ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

function ti_term_image( $term, $size = 'medium' ) {
	$id = get_term_meta( $term->term_id, 'thumbnail_id', true );
	return $id ? wp_get_attachment_image_url( $id, $size ) : '';
}

/** First product image of a category (used in mega-menu promo when the term has no image). */
function ti_term_fallback_image( $term ) {
	$img = ti_term_image( $term, 'large' );
	if ( $img ) return $img;
	$q = get_posts( array( 'post_type' => 'product', 'posts_per_page' => 1, 'fields' => 'ids', 'tax_query' => array( array( 'taxonomy' => 'product_cat', 'terms' => $term->term_id ) ), 'meta_key' => '_thumbnail_id', 'meta_compare' => 'EXISTS' ) );
	return $q ? get_the_post_thumbnail_url( $q[0], 'large' ) : '';
}

function ti_term_link( $t ) {
	$l = get_term_link( $t );
	return is_wp_error( $l ) ? '#' : $l;
}

function ti_money( $n ) {
	return ti_num( number_format( (float) $n, 0, '.', ',' ) );
}

function ti_currency() {
	return function_exists( 'get_woocommerce_currency_symbol' ) ? html_entity_decode( get_woocommerce_currency_symbol() ) : 'تومان';
}

function ti_stars() {
	return ti_icon( 'star' );
}

/** Format queries for urls inside options: "/?x" => home_url("/?x") already handled by ti_url(). */
function ti_sanitize_html_lines( $text ) {
	return array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) );
}

/** Safe fallback menu renderer for the header nav row. */
function ti_render_nav_links() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'walker' => new TI_Link_Walker() ) );
		return;
	}
	foreach ( (array) ti_opt( 'nav_links' ) as $l ) {
		if ( empty( $l['label'] ) ) continue;
		printf( '<a class="l %s" href="%s">%s</a>', ! empty( $l['hot'] ) ? 'hot' : '', esc_url( ti_url( $l['url'] ?? '' ) ), esc_html( $l['label'] ) );
	}
}

class TI_Link_Walker extends Walker_Nav_Menu {
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$hot = in_array( 'menu-hot', (array) $item->classes, true ) ? ' hot' : '';
		$output .= sprintf( '<a class="l%s" href="%s">%s</a>', $hot, esc_url( $item->url ), esc_html( $item->title ) );
	}
	public function end_el( &$output, $item, $depth = 0, $args = null ) {}
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}
}

function ti_footer_menu( $loc, $default_title, $defaults ) {
	$title = $default_title;
	echo '<div>';
	if ( has_nav_menu( $loc ) ) {
		$locs = get_nav_menu_locations();
		$m    = isset( $locs[ $loc ] ) ? wp_get_nav_menu_object( $locs[ $loc ] ) : null;
		echo '<h4>' . esc_html( $m ? $m->name : $title ) . '</h4>';
		wp_nav_menu( array( 'theme_location' => $loc, 'container' => false, 'menu_class' => 'ti-flist', 'depth' => 1 ) );
	} else {
		echo '<h4>' . esc_html( $title ) . '</h4><ul class="ti-flist">';
		foreach ( $defaults as $label => $url ) printf( '<li><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
		echo '</ul>';
	}
	echo '</div>';
}
