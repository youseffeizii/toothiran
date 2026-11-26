<?php
/**
 * WooCommerce integration: product card, cart drawer (AJAX), live search, compare, shop filters.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/* ------------------------------------------------------------ price + card */

function ti_has_price( $product ) {
	if ( $product->is_type( 'variable' ) ) return (float) $product->get_variation_price( 'min' ) > 0;
	return (float) $product->get_price() > 0;
}

function ti_discount_pct( $product ) {
	if ( ! $product->is_on_sale() || $product->is_type( 'variable' ) ) return 0;
	$reg = (float) $product->get_regular_price(); $sale = (float) $product->get_price();
	return ( $reg > 0 && $sale > 0 && $sale < $reg ) ? (int) round( ( 1 - $sale / $reg ) * 100 ) : 0;
}

/** Card-style price block (compact). */
function ti_price_html( $product, $big = false ) {
	if ( ! ti_has_price( $product ) ) return '<div class="price"><b class="q">استعلام قیمت</b></div>';
	$cur = esc_html( ti_currency() );
	if ( $product->is_type( 'variable' ) ) {
		return '<div class="price"><b><small style="margin:0 0 0 4px">از</small>' . ti_money( $product->get_variation_price( 'min' ) ) . '<small>' . $cur . '</small></b></div>';
	}
	$old = ti_discount_pct( $product ) ? '<s>' . ti_money( $product->get_regular_price() ) . '</s>' : '';
	return '<div class="price">' . $old . '<b>' . ti_money( $product->get_price() ) . '<small>' . $cur . '</small></b></div>';
}

function ti_stock_state( $product ) {
	if ( ! $product->is_in_stock() ) return array( 'out', 'ناموجود' );
	if ( $product->is_on_backorder() ) return array( 'order', 'سفارشی' );
	if ( $product->managing_stock() && $product->get_stock_quantity() !== null && $product->get_stock_quantity() <= 3 ) return array( 'low', 'تنها چند عدد باقی مانده' );
	return array( 'in', ti_opt( 'pdp_instock' ) ?: 'موجود' );
}

function ti_product_image( $product, $size = 'ti-card', $attr = array() ) {
	$id = $product->get_image_id();
	if ( $id ) return wp_get_attachment_image( $id, $size, false, $attr + array( 'loading' => 'lazy' ) );
	return '<img src="' . esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ) . '" alt="" loading="lazy">';
}

function ti_product_card( $product ) {
	if ( is_numeric( $product ) ) $product = wc_get_product( $product );
	if ( ! $product ) return '';
	$id    = $product->get_id();
	$disc  = ti_discount_pct( $product );
	$cats  = get_the_terms( $id, 'product_cat' );
	$cat   = ( $cats && ! is_wp_error( $cats ) ) ? reset( $cats )->name : '';
	list( $sk, $st ) = ti_stock_state( $product );
	$tag   = $disc ? '<span class="tag">' . ti_num( $disc ) . '٪ تخفیف</span>' : ( 'out' === $sk ? '<span class="tag" style="background:#6b7a76">ناموجود</span>' : '' );
	$rate  = $product->get_review_count() ? '<span class="rate">' . ti_icon( 'star' ) . ti_num( number_format( (float) $product->get_average_rating(), 1 ) ) . ' <span>(' . ti_num( $product->get_review_count() ) . ')</span></span>' : '<span></span>';
	if ( 'out' === $sk || ! ti_has_price( $product ) ) {
		$btn = '<a class="add ghost" href="' . esc_url( get_permalink( $id ) ) . '" aria-label="مشاهده">' . ti_icon( ti_has_price( $product ) ? 'eye' : 'doc' ) . '<span class="tx">' . ( ti_has_price( $product ) ? 'مشاهده' : 'پیش‌فاکتور' ) . '</span></a>';
	} elseif ( $product->is_type( 'simple' ) && $product->is_purchasable() ) {
		$btn = '<button class="add" data-add="' . $id . '" aria-label="افزودن به سبد">' . ti_icon( 'plus' ) . '<span class="tx">افزودن</span></button>';
	} else {
		$btn = '<a class="add" href="' . esc_url( get_permalink( $id ) ) . '" aria-label="انتخاب گزینه‌ها">' . ti_icon( 'chev' ) . '<span class="tx">انتخاب</span></a>';
	}
	ob_start(); ?>
	<article class="card" data-id="<?php echo $id; ?>">
		<a class="ph" href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo $tag; ?><?php echo ti_product_image( $product ); ?></a>
		<div class="cact"><button data-wish="<?php echo $id; ?>" aria-label="علاقه‌مندی"><?php echo ti_icon( 'heart' ); ?></button><button class="cm" data-cmp="<?php echo $id; ?>" aria-label="مقایسه"><?php echo ti_icon( 'compare' ); ?></button></div>
		<div class="body">
			<div class="brand"><span><?php echo esc_html( $cat ); ?></span><?php echo $rate; ?></div>
			<h3><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
			<span class="stock <?php echo esc_attr( $sk ); ?>"><?php echo esc_html( $st ); ?></span>
			<div class="buy"><?php echo ti_price_html( $product ); ?><?php echo $btn; ?></div>
		</div>
	</article>
	<?php
	return ob_get_clean();
}

/** Convert amounts rendered by wc_price() (cart, checkout, account) to Persian digits too. */
add_filter( 'wc_price', function ( $html ) { return ti_opt( 'persian_digits' ) ? ti_num( $html ) : $html; }, 99 );

/* ----------------------------------------------------------- product query */

/** Real products only, in a given mode. Used by the home page. */
function ti_query_products( $mode, $count, $term_id = 0 ) {
	$args = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => (int) $count, 'ignore_sticky_posts' => true, 'no_found_rows' => true,
		'meta_query' => array( array( 'key' => '_price', 'value' => 0, 'compare' => '>', 'type' => 'NUMERIC' ) ),
	);
	if ( 'sale' === $mode ) {
		$ids = wc_get_product_ids_on_sale();
		$args['post__in'] = $ids ? $ids : array( 0 );
		$args['orderby']  = 'date';
	} elseif ( 'best' === $mode ) {
		$args['meta_key'] = 'total_sales';
		$args['orderby']  = array( 'meta_value_num' => 'DESC', 'date' => 'DESC' );
	} else {
		$args['orderby'] = 'date';
	}
	if ( $term_id ) $args['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => (int) $term_id ) );
	$q = new WP_Query( $args );
	return $q->posts;
}

add_filter( 'loop_shop_per_page', function () { return max( 4, (int) ti_opt( 'shop_per_page', 24 ) ); } );
add_filter( 'loop_shop_columns', function () { return 3; } );

/** Filters from the sidebar (GET) + wishlist ids. */
add_action( 'woocommerce_product_query', function ( $q ) {
	$meta = (array) $q->get( 'meta_query' );
	$min  = isset( $_GET['ti_min'] ) ? (float) preg_replace( '/[^0-9.]/', '', ti_en_digits( wp_unslash( $_GET['ti_min'] ) ) ) : 0;
	$max  = isset( $_GET['ti_max'] ) ? (float) preg_replace( '/[^0-9.]/', '', ti_en_digits( wp_unslash( $_GET['ti_max'] ) ) ) : 0;
	if ( $min || $max ) {
		$meta[] = array( 'key' => '_price', 'value' => array( $min, $max ? $max : 9999999999999 ), 'compare' => 'BETWEEN', 'type' => 'NUMERIC' );
	}
	if ( ! empty( $_GET['ti_stock'] ) ) $meta[] = array( 'key' => '_stock_status', 'value' => 'instock' );
	if ( ! empty( $_GET['ti_rate'] ) )  $meta[] = array( 'key' => '_wc_average_rating', 'value' => 4.5, 'compare' => '>=', 'type' => 'DECIMAL(3,2)' );
	$q->set( 'meta_query', $meta );
	if ( ! empty( $_GET['ti_sale'] ) ) {
		$ids = wc_get_product_ids_on_sale();
		$q->set( 'post__in', $ids ? $ids : array( 0 ) );
	}
	if ( ! empty( $_GET['ti_ids'] ) ) {
		$ids = array_filter( array_map( 'absint', explode( ',', wp_unslash( $_GET['ti_ids'] ) ) ) );
		$q->set( 'post__in', $ids ? $ids : array( 0 ) );
	}
} );

function ti_en_digits( $s ) {
	return strtr( (string) $s, array( '۰'=>'0','۱'=>'1','۲'=>'2','۳'=>'3','۴'=>'4','۵'=>'5','۶'=>'6','۷'=>'7','۸'=>'8','۹'=>'9','٬'=>'','٫'=>'.',',' => '' ) );
}

/* Clear out WooCommerce wrappers we draw ourselves */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/* ------------------------------------------------------------- cart drawer */

function ti_cart_items_html() {
	$cart = WC()->cart;
	if ( ! $cart || $cart->is_empty() ) {
		return '<div class="empty">' . ti_icon( 'cart' ) . '<h3>سبد خرید شما خالی است</h3><p style="margin:6px 0 18px">محصولات را به سبد اضافه کنید یا از کارشناسان پیش‌فاکتور بگیرید.</p><a class="btn btn-primary" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">مشاهدهٔ محصولات</a></div>';
	}
	$out = '';
	foreach ( $cart->get_cart() as $key => $item ) {
		$p = $item['data'];
		if ( ! $p || ! $p->exists() ) continue;
		$line = $cart->get_product_subtotal( $p, $item['quantity'] );
		$out .= '<div class="ci"><a href="' . esc_url( $p->get_permalink() ) . '">' . ti_product_image( $p, 'thumbnail' ) . '</a><div><h4>' . esc_html( $p->get_name() ) . '</h4>'
			. '<div class="row"><div class="qty"><button data-q="' . esc_attr( $key ) . '" data-d="1" aria-label="افزایش">' . ti_icon( 'plus' ) . '</button><b>' . ti_num( $item['quantity'] ) . '</b><button data-q="' . esc_attr( $key ) . '" data-d="-1" aria-label="کاهش">' . ti_icon( 'minus' ) . '</button></div><span class="p">' . wp_kses_post( $line ) . '</span></div>'
			. '<button class="rm" data-rm="' . esc_attr( $key ) . '">' . ti_icon( 'trash' ) . 'حذف</button></div></div>';
	}
	return $out;
}

function ti_cart_payload( $extra = array() ) {
	$cart = WC()->cart;
	$cart->calculate_totals();
	return $extra + array(
		'ok'    => true,
		'count' => ti_num( $cart->get_cart_contents_count() ),
		'n'     => (int) $cart->get_cart_contents_count(),
		'total' => wp_kses_post( wc_price( $cart->get_total( 'edit' ) ) ),
		'sum'   => html_entity_decode( wp_strip_all_tags( wc_price( $cart->get_total( 'edit' ) ) ) ),
		'items' => ti_cart_items_html(),
	);
}

function ti_ajax_cart() {
	if ( null === WC()->cart ) wc_load_cart();
	$op  = isset( $_REQUEST['op'] ) ? sanitize_key( wp_unslash( $_REQUEST['op'] ) ) : 'get';
	$cart = WC()->cart;
	$msg = '';
	if ( 'add' === $op ) {
		$pid = absint( $_REQUEST['id'] ?? 0 ); $qty = max( 1, absint( $_REQUEST['qty'] ?? 1 ) );
		$p = wc_get_product( $pid );
		if ( ! $p || ! $p->is_purchasable() || ! $p->is_in_stock() ) wp_send_json( array( 'ok' => false, 'msg' => 'این کالا در حال حاضر قابل سفارش نیست.' ) );
		if ( ! $cart->add_to_cart( $pid, $qty ) ) {
			$notices = wc_get_notices( 'error' ); wc_clear_notices();
			wp_send_json( array( 'ok' => false, 'msg' => $notices ? wp_strip_all_tags( $notices[0]['notice'] ) : 'افزودن به سبد ناموفق بود.' ) );
		}
		wc_clear_notices();
	} elseif ( 'set' === $op || 'remove' === $op ) {
		$key = sanitize_text_field( wp_unslash( $_REQUEST['key'] ?? '' ) );
		if ( $key && $cart->get_cart_item( $key ) ) {
			if ( 'remove' === $op ) $cart->remove_cart_item( $key );
			else $cart->set_quantity( $key, max( 0, absint( $_REQUEST['qty'] ?? 0 ) ) );
		}
	}
	wp_send_json( ti_cart_payload() );
}
add_action( 'wc_ajax_ti_cart', 'ti_ajax_cart' );

/* Initial values for the header counters (full-page cached sites refresh via ajax on load) */
function ti_cart_count() { return function_exists( 'WC' ) && WC()->cart ? (int) WC()->cart->get_cart_contents_count() : 0; }

/* ------------------------------------------------------------ live search */

function ti_ajax_search() {
	$q = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	$cat = isset( $_GET['cat'] ) ? sanitize_text_field( wp_unslash( $_GET['cat'] ) ) : '';
	$html = '';
	if ( mb_strlen( $q ) < 2 ) wp_send_json( array( 'html' => '' ) );
	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'name__like' => $q, 'number' => 3, 'hide_empty' => true ) );
	if ( $terms && ! is_wp_error( $terms ) ) {
		$html .= '<h6>دسته‌بندی</h6>';
		foreach ( $terms as $t ) $html .= '<a class="sg-item" href="' . esc_url( ti_term_link( $t ) ) . '">' . ti_icon( ti_term_icon( $t ) ) . '<b>' . esc_html( $t->name ) . '</b></a>';
	}
	$args = array( 'post_type' => 'product', 'post_status' => 'publish', 'posts_per_page' => 6, 's' => $q, 'no_found_rows' => true );
	if ( $cat ) $args['tax_query'] = array( array( 'taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $cat ) );
	$res = new WP_Query( $args );
	$ids = wp_list_pluck( $res->posts, 'ID' );
	if ( count( $ids ) < 6 ) { // also match SKU
		$sku = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 4, 'fields' => 'ids', 'no_found_rows' => true, 'meta_query' => array( array( 'key' => '_sku', 'value' => $q, 'compare' => 'LIKE' ) ) ) );
		$ids = array_unique( array_merge( $ids, $sku->posts ) );
	}
	if ( $ids ) {
		$html .= '<h6>محصولات</h6>';
		foreach ( array_slice( $ids, 0, 6 ) as $id ) {
			$p = wc_get_product( $id ); if ( ! $p ) continue;
			$html .= '<a class="sg-item" href="' . esc_url( get_permalink( $id ) ) . '">' . ti_product_image( $p, 'thumbnail' ) . '<div><b>' . esc_html( $p->get_name() ) . '</b><small>' . esc_html( $p->get_sku() ) . '</small></div><span class="pr">' . ( ti_has_price( $p ) ? ti_money( $p->is_type( 'variable' ) ? $p->get_variation_price( 'min' ) : $p->get_price() ) : 'استعلام' ) . '</span></a>';
		}
		$html .= '<a class="sg-item" href="' . esc_url( add_query_arg( array( 's' => $q, 'post_type' => 'product' ), home_url( '/' ) ) ) . '" style="justify-content:center;color:var(--emerald-d);font-weight:700">مشاهدهٔ همهٔ نتایج برای «' . esc_html( $q ) . '»</a>';
	}
	if ( ! $html ) $html = '<div class="sg-empty">نتیجه‌ای پیدا نشد. می‌توانید از کارشناسان ما <a href="' . esc_url( ti_phone_link() ) . '" style="color:var(--emerald-d);font-weight:700">مشاوره بگیرید</a>.</div>';
	wp_send_json( array( 'html' => $html ) );
}
add_action( 'wc_ajax_ti_search', 'ti_ajax_search' );

/* ---------------------------------------------------------------- compare */

function ti_ajax_compare() {
	$ids = array_slice( array_filter( array_map( 'absint', explode( ',', wp_unslash( $_GET['ids'] ?? '' ) ) ) ), 0, 3 );
	$ps  = array_filter( array_map( 'wc_get_product', $ids ) );
	if ( count( $ps ) < 2 ) wp_send_json( array( 'html' => '' ) );
	$rows = array();
	foreach ( $ps as $p ) {
		$rows['sku'][ $p->get_id() ] = $p->get_sku() ?: '—';
		list( , $st ) = ti_stock_state( $p );
		$rows['stock'][ $p->get_id() ] = $st;
		foreach ( $p->get_attributes() as $a ) {
			if ( ! is_object( $a ) || ! $a->get_visible() ) continue;
			$label = wc_attribute_label( $a->get_name() );
			$rows[ 'a:' . $label ][ $p->get_id() ] = wp_strip_all_tags( $p->get_attribute( $a->get_name() ) );
		}
	}
	$h = '<div style="overflow:auto"><table class="cmp"><thead><tr><th></th>';
	foreach ( $ps as $p ) $h .= '<th><div class="cimg">' . ti_product_image( $p, 'thumbnail' ) . '</div><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $p->get_name() ) . '</a><div class="cpr">' . ( ti_has_price( $p ) ? ti_money( $p->get_price() ) . ' ' . esc_html( ti_currency() ) : 'استعلام قیمت' ) . '</div></th>';
	$h .= '</tr></thead><tbody>';
	$labels = array( 'sku' => 'کد کالا', 'stock' => 'موجودی' );
	foreach ( $rows as $k => $vals ) {
		$h .= '<tr><td class="ck">' . esc_html( $labels[ $k ] ?? substr( $k, 2 ) ) . '</td>';
		foreach ( $ps as $p ) $h .= '<td>' . esc_html( $vals[ $p->get_id() ] ?? '—' ) . '</td>';
		$h .= '</tr>';
	}
	$h .= '</tbody></table></div>';
	wp_send_json( array( 'html' => $h ) );
}
add_action( 'wc_ajax_ti_compare', 'ti_ajax_compare' );

/* ---------------------------------------------------------- sort + helpers */

function ti_sort_tabs() {
	return array( '' => 'مرتبط‌ترین', 'popularity' => 'پرفروش‌ترین', 'date' => 'جدیدترین', 'price' => 'ارزان‌ترین', 'price-desc' => 'گران‌ترین' );
}

function ti_current_url( $args = array(), $remove = array() ) {
	$base = ( is_shop() || is_tax() || is_search() ) ? ( is_search() ? home_url( '/' ) : ( is_tax() ? get_term_link( get_queried_object() ) : wc_get_page_permalink( 'shop' ) ) ) : wc_get_page_permalink( 'shop' );
	$cur  = array();
	foreach ( $_GET as $k => $v ) { if ( is_scalar( $v ) ) $cur[ sanitize_key( $k ) ] = sanitize_text_field( wp_unslash( $v ) ); }
	foreach ( $remove as $r ) unset( $cur[ $r ] );
	unset( $cur['paged'] );
	return add_query_arg( array_merge( $cur, $args ), $base );
}

/** Persian: product count wording in archives. */
add_filter( 'woocommerce_show_page_title', '__return_false' );

add_filter( 'woocommerce_breadcrumb_defaults', function ( $d ) { $d['home'] = 'خانه'; return $d; } );
