<?php
if ( ! defined( 'ABSPATH' ) ) exit;
$trust = (array) ti_opt( 'trust' );
?>
<?php if ( $trust ) : ?>
<div class="trust"><div class="wrap">
	<?php foreach ( $trust as $t ) : ?>
		<div class="tr"><span class="ib"><?php echo ti_icon( $t['icon'] ?? 'check' ); ?></span><div><b><?php echo esc_html( $t['title'] ?? '' ); ?></b><small><?php echo esc_html( $t['text'] ?? '' ); ?></small></div></div>
	<?php endforeach; ?>
</div></div>
<?php endif; ?>

<footer><div class="wrap">
	<div class="ftop">
		<div>
			<div class="logo"><?php ti_logo(); ?></div>
			<p><?php echo esc_html( ti_opt( 'footer_about' ) ); ?></p>
			<?php if ( ti_opt( 'footer_badges' ) ) echo '<div class="badges-html">' . wp_kses_post( ti_opt( 'footer_badges' ) ) . '</div>'; ?>
		</div>
		<?php
		ti_footer_menu( 'footer_1', 'خرید از ما', array(
			'همهٔ محصولات' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
			'تخفیف‌ها'      => add_query_arg( array( 'post_type' => 'product', 'ti_sale' => 1 ), home_url( '/' ) ),
			'سبد خرید'      => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#',
		) );
		ti_footer_menu( 'footer_2', 'خدمات مشتریان', array(
			'حساب کاربری'   => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : '#',
			'پیگیری سفارش'  => function_exists( 'wc_get_page_permalink' ) ? wc_get_account_endpoint_url( 'orders' ) : '#',
			'تماس تلفنی'    => ti_phone_link() ?: '#',
		) );
		?>
		<div>
			<h4>ارتباط با ما</h4>
			<?php if ( ti_opt( 'newsletter_shortcode' ) ) echo do_shortcode( ti_opt( 'newsletter_shortcode' ) ); ?>
			<ul class="ti-flist">
				<?php if ( ti_opt( 'phone' ) ) : ?><li><a href="<?php echo esc_attr( ti_phone_link() ); ?>"><?php echo ti_icon( 'phone' ); ?> <?php echo esc_html( ti_opt( 'phone' ) ); ?></a></li><?php endif; ?>
				<?php if ( ti_opt( 'email' ) ) : ?><li><a href="mailto:<?php echo esc_attr( ti_opt( 'email' ) ); ?>"><?php echo esc_html( ti_opt( 'email' ) ); ?></a></li><?php endif; ?>
				<?php if ( ti_opt( 'address' ) ) : ?><li><?php echo nl2br( esc_html( ti_opt( 'address' ) ) ); ?></li><?php endif; ?>
				<?php foreach ( array( 'social_instagram' => 'اینستاگرام', 'social_telegram' => 'تلگرام', 'social_whatsapp' => 'واتس‌اپ' ) as $k => $l ) if ( ti_opt( $k ) ) : ?>
					<li><a href="<?php echo esc_url( ti_opt( $k ) ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $l ); ?></a></li>
				<?php endif; ?>
			</ul>
		</div>
	</div>
	<div class="fbot"><span><?php echo esc_html( ti_opt( 'footer_copy' ) ); ?></span><span><?php echo esc_html( ti_opt( 'footer_note' ) ); ?></span></div>
</div></footer>

<aside class="drawer" id="drawer" aria-label="سبد خرید">
	<header><h3 id="dtitle">سبد خرید</h3><button class="x" data-close aria-label="بستن"><?php echo ti_icon( 'close' ); ?></button></header>
	<div class="dbody" id="dbody"><?php if ( function_exists( 'WC' ) && WC()->cart ) echo ti_cart_items_html(); // phpcs:ignore ?></div>
	<div class="dfoot" id="dfoot">
		<div class="note"><?php echo ti_icon( 'truck' ); ?><?php echo esc_html( ti_opt( 'topbar_a' ) ); ?></div>
		<div class="sum t"><span>جمع کل</span><span id="dsum"><?php echo function_exists( 'WC' ) && WC()->cart ? wp_kses_post( wc_price( WC()->cart->get_total( 'edit' ) ) ) : ''; ?></span></div>
		<a class="btn btn-primary btn-block" href="<?php echo esc_url( function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : '#' ); ?>">ادامه و ثبت سفارش</a>
		<a class="btn btn-ghost btn-block" href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#' ); ?>">مشاهدهٔ سبد خرید</a>
		<?php if ( ti_proforma_url() ) : ?><a class="btn btn-ghost btn-block" href="<?php echo esc_url( ti_proforma_url() ); ?>"><?php echo ti_icon( 'doc' ); ?><?php echo esc_html( ti_opt( 'proforma_label' ) ); ?></a><?php endif; ?>
	</div>
</aside>
<div class="toast" id="toast" role="status"></div>

<nav class="mnav">
	<a class="<?php echo is_front_page() ? 'on' : ''; ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo ti_icon( 'home' ); ?>خانه</a>
	<button data-open-menu><?php echo ti_icon( 'grid' ); ?>دسته‌ها</button>
	<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>" class="<?php echo ( function_exists( 'is_shop' ) && is_shop() ) ? 'on' : ''; ?>"><?php echo ti_icon( 'search' ); ?>فروشگاه</a>
	<button data-open-cart><?php echo ti_icon( 'cart' ); ?>سبد<span class="badge" data-cc><?php echo ti_cart_count() ? esc_html( ti_num( ti_cart_count() ) ) : ''; ?></span></button>
	<a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() ); ?>"><?php echo ti_icon( 'user' ); ?>حساب</a>
</nav>
<?php wp_footer(); ?>
</body>
</html>
