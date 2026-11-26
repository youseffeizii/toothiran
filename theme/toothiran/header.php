<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$shop_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$acc_url   = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$mega_ids  = (array) ti_opt( 'mega_terms' );
$mega      = $mega_ids ? ti_terms_by_ids( $mega_ids ) : ti_top_terms( max( 1, (int) ti_opt( 'mega_count', 10 ) ) );
$cart_n    = ti_cart_count();
$search_q  = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$cats_sel  = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'orderby' => 'count', 'order' => 'DESC', 'number' => 40 ) );
?><!doctype html>
<html lang="fa-IR" dir="rtl">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php ti_sprite(); ?>

<div class="topbar"><div class="wrap">
	<div class="row">
		<?php if ( ti_opt( 'phone' ) ) : ?><span><?php echo ti_icon( 'phone' ); ?>مشاورهٔ رایگان: <b><a href="<?php echo esc_attr( ti_phone_link() ); ?>"><?php echo esc_html( ti_opt( 'phone' ) ); ?></a></b></span><?php endif; ?>
		<?php if ( ti_opt( 'hours' ) ) : ?><span><?php echo ti_icon( 'clock' ); ?><?php echo esc_html( ti_opt( 'hours' ) ); ?></span><?php endif; ?>
	</div>
	<div class="row">
		<?php if ( ti_opt( 'topbar_a' ) ) : ?><span><?php echo ti_icon( 'truck' ); ?><?php echo esc_html( ti_opt( 'topbar_a' ) ); ?></span><?php endif; ?>
		<?php if ( ti_opt( 'topbar_b' ) ) : ?><span><?php echo ti_icon( 'shield' ); ?><?php echo esc_html( ti_opt( 'topbar_b' ) ); ?></span><?php endif; ?>
	</div>
</div></div>

<header class="site"><div style="position:relative">
	<div class="wrap hmain">
		<button class="hbtn burger" data-open-menu aria-label="منو"><?php echo ti_icon( 'menu' ); ?></button>
		<div class="logo"><?php ti_logo(); ?></div>
		<div class="sbox">
			<form class="sform" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" id="sform">
				<input type="hidden" name="post_type" value="product">
				<select name="product_cat" aria-label="دسته">
					<option value="">همهٔ دسته‌ها</option>
					<?php if ( $cats_sel && ! is_wp_error( $cats_sel ) ) foreach ( $cats_sel as $t ) : if ( 'uncategorized' === $t->slug ) continue; ?>
						<option value="<?php echo esc_attr( $t->slug ); ?>" <?php selected( isset( $_GET['product_cat'] ) ? sanitize_text_field( wp_unslash( $_GET['product_cat'] ) ) : '', $t->slug ); ?>><?php echo esc_html( $t->name ); ?></option>
					<?php endforeach; ?>
				</select>
				<input name="s" id="sq" autocomplete="off" value="<?php echo esc_attr( $search_q ); ?>" placeholder="جستجوی محصول، برند یا کد کالا؛ مثلاً کامپوزیت، باندینگ، Bisco">
				<button aria-label="جستجو"><?php echo ti_icon( 'search' ); ?></button>
			</form>
			<div class="suggest" id="sg">
				<h6>دسته‌بندی‌های پرمحصول</h6>
				<?php foreach ( ti_top_terms( 6 ) as $t ) : ?>
					<a class="sg-item" href="<?php echo esc_url( ti_term_link( $t ) ); ?>"><?php echo ti_icon( ti_term_icon( $t ) ); ?><b><?php echo esc_html( $t->name ); ?></b><small style="margin-inline-start:auto"><?php echo ti_num( $t->count ); ?> کالا</small></a>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="hact">
			<a class="hbtn acc" href="<?php echo esc_url( $acc_url ); ?>" aria-label="حساب کاربری"><?php echo ti_icon( 'user' ); ?><span class="t"><?php echo is_user_logged_in() ? 'حساب من' : 'ورود / ثبت‌نام'; ?><small>حساب کاربری</small></span></a>
			<a class="hbtn wl" href="<?php echo esc_url( $shop_url ); ?>" data-wishlist-link aria-label="علاقه‌مندی‌ها"><?php echo ti_icon( 'heart' ); ?><span class="badge" data-wc></span></a>
			<button class="hbtn cart" data-open-cart aria-label="سبد خرید"><?php echo ti_icon( 'cart' ); ?><span class="t">سبد خرید<small data-ct><?php echo $cart_n ? esc_html( html_entity_decode( wp_strip_all_tags( wc_price( WC()->cart->get_total( 'edit' ) ) ) ) ) : 'خالی'; ?></small></span><span class="badge" data-cc><?php echo $cart_n ? esc_html( ti_num( $cart_n ) ) : ''; ?></span></button>
		</div>
	</div>
	<nav class="hnav"><div class="wrap">
		<button class="catbtn" id="catbtn" aria-expanded="false"><?php echo ti_icon( 'menu' ); ?>دسته‌بندی محصولات<?php echo ti_icon( 'down' ); ?></button>
		<?php ti_render_nav_links(); ?>
		<span class="sp"></span>
		<?php if ( ti_opt( 'phone' ) ) : ?><a class="l tel" href="<?php echo esc_attr( ti_phone_link() ); ?>"><?php echo ti_icon( 'phone' ); ?><?php echo esc_html( ti_opt( 'phone' ) ); ?></a><?php endif; ?>
	</div></nav>
	<div class="mega" id="mega"><div class="wrap">
		<div class="mega-l" id="megal">
			<?php foreach ( $mega as $i => $t ) : ?>
				<button data-mc="<?php echo (int) $t->term_id; ?>" class="<?php echo $i ? '' : 'on'; ?>"><?php echo ti_icon( ti_term_icon( $t ) ); ?><?php echo esc_html( $t->name ); ?><?php echo ti_icon( 'chev', 'ch' ); ?></button>
			<?php endforeach; ?>
			<a class="mega-all" href="<?php echo esc_url( $shop_url ); ?>">مشاهدهٔ همهٔ دسته‌ها ←</a>
		</div>
		<?php foreach ( $mega as $i => $t ) :
			$kids = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $t->term_id, 'hide_empty' => true, 'number' => 14, 'orderby' => 'count', 'order' => 'DESC' ) );
			$img  = ti_term_fallback_image( $t ); ?>
			<div class="mp <?php echo $i ? '' : 'on'; ?>" data-p="<?php echo (int) $t->term_id; ?>">
				<div class="mega-c">
					<h4><?php echo esc_html( $t->name ); ?></h4>
					<?php if ( $kids && ! is_wp_error( $kids ) ) : ?><ul><?php foreach ( $kids as $k ) : ?><li><a href="<?php echo esc_url( ti_term_link( $k ) ); ?>"><?php echo esc_html( $k->name ); ?></a></li><?php endforeach; ?></ul><?php endif; ?>
					<a class="link-arrow" style="margin-top:16px" href="<?php echo esc_url( ti_term_link( $t ) ); ?>">مشاهدهٔ همهٔ <?php echo ti_num( $t->count ); ?> کالا <?php echo ti_icon( 'arrow' ); ?></a>
				</div>
				<div class="mega-r"><a class="promo" href="<?php echo esc_url( ti_term_link( $t ) ); ?>"><?php if ( $img ) : ?><img src="<?php echo esc_url( $img ); ?>" alt=""><?php endif; ?><div><b><?php echo esc_html( $t->name ); ?></b><small><?php echo ti_num( $t->count ); ?> کالا</small></div></a></div>
			</div>
		<?php endforeach; ?>
	</div></div>
</div></header>
<div class="scrim" id="scrim"></div>

<aside class="drawer" id="mmenu" aria-label="دسته‌بندی‌ها">
	<header><h3>دسته‌بندی محصولات</h3><button class="x" data-close aria-label="بستن"><?php echo ti_icon( 'close' ); ?></button></header>
	<div class="dbody">
		<?php if ( $cats_sel && ! is_wp_error( $cats_sel ) ) foreach ( $cats_sel as $t ) : if ( 'uncategorized' === $t->slug ) continue; ?>
			<a class="mm-item" href="<?php echo esc_url( ti_term_link( $t ) ); ?>"><?php echo ti_icon( ti_term_icon( $t ) ); ?><?php echo esc_html( $t->name ); ?><span><?php echo ti_num( $t->count ); ?></span></a>
		<?php endforeach; ?>
		<a class="mm-item" style="color:var(--red);font-weight:800" href="<?php echo esc_url( add_query_arg( array( 'post_type' => 'product', 'ti_sale' => 1 ), home_url( '/' ) ) ); ?>">تخفیف‌های ویژه</a>
	</div>
</aside>
