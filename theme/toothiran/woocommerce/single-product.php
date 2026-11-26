<?php
/**
 * Single product page — driven entirely by WooCommerce product data.
 */
defined( 'ABSPATH' ) || exit;
get_header();

while ( have_posts() ) : the_post();
	global $product;
	$product = wc_get_product( get_the_ID() );
	if ( ! $product ) continue;
	$id      = $product->get_id();
	$disc    = ti_discount_pct( $product );
	$has_p   = ti_has_price( $product );
	list( $sk, $st ) = ti_stock_state( $product );
	$cats    = get_the_terms( $id, 'product_cat' );
	$cat     = ( $cats && ! is_wp_error( $cats ) ) ? reset( $cats ) : null;
	$main    = $product->get_image_id();
	$gallery = array_filter( array_merge( array( $main ), $product->get_gallery_image_ids() ) );
	$attrs   = array_filter( $product->get_attributes(), function ( $a ) { return is_object( $a ) && $a->get_visible(); } );
	$simple  = $product->is_type( 'simple' );
	$buyable = $has_p && $product->is_purchasable() && $product->is_in_stock();
	$price_n = (float) $product->get_price();
	$perks   = (array) ti_opt( 'pdp_perks' );
	$faq     = (array) ti_opt( 'pdp_faq' );
	$related = array_slice( array_filter( array_map( 'wc_get_product', wc_get_related_products( $id, 4 ) ) ), 0, 4 );
	$reviews = $product->get_review_count();
	?>
<main id="main"><div class="wrap">
	<?php woocommerce_breadcrumb( array( 'delimiter' => '', 'wrap_before' => '<div class="crumbs">', 'wrap_after' => '</div>', 'before' => '', 'after' => '' ) ); ?>

	<div class="pdp">
		<div class="gal">
			<div class="main" id="zoom">
				<?php echo $disc ? '<span class="tag">' . ti_num( $disc ) . '٪ تخفیف</span>' : ''; ?>
				<?php if ( $main ) echo wp_get_attachment_image( $main, 'woocommerce_single', false, array( 'id' => 'mimg' ) ); else echo '<img id="mimg" src="' . esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ) . '" alt="">'; ?>
			</div>
			<?php if ( count( $gallery ) > 1 ) : ?>
				<div class="thumbs"><?php foreach ( $gallery as $i => $gid ) : ?>
					<button type="button" class="<?php echo $i ? '' : 'on'; ?>" data-full="<?php echo esc_url( wp_get_attachment_image_url( $gid, 'woocommerce_single' ) ); ?>" data-srcset="<?php echo esc_attr( wp_get_attachment_image_srcset( $gid, 'woocommerce_single' ) ); ?>"><?php echo wp_get_attachment_image( $gid, 'thumbnail' ); ?></button>
				<?php endforeach; ?></div>
			<?php endif; ?>
		</div>

		<div class="info">
			<?php if ( $cat ) : ?><a class="brand" href="<?php echo esc_url( ti_term_link( $cat ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endif; ?>
			<h1><?php the_title(); ?></h1>
			<div class="meta">
				<?php if ( $reviews ) : ?><span class="rate"><?php echo ti_icon( 'star' ); ?><?php echo ti_num( number_format( (float) $product->get_average_rating(), 1 ) ); ?> <span>(<?php echo ti_num( $reviews ); ?> دیدگاه)</span></span><a href="#reviews">مشاهدهٔ دیدگاه‌ها</a><?php endif; ?>
				<?php if ( $product->get_sku() ) : ?><span>کد کالا: <bdi><?php echo esc_html( $product->get_sku() ); ?></bdi></span><?php endif; ?>
				<button type="button" data-wish="<?php echo $id; ?>" class="mb"><?php echo ti_icon( 'heart' ); ?>علاقه‌مندی</button>
				<button type="button" data-cmp="<?php echo $id; ?>" class="mb"><?php echo ti_icon( 'compare' ); ?>مقایسه</button>
			</div>
			<?php if ( $attrs ) : ?>
				<div class="keyspec"><?php foreach ( array_slice( $attrs, 0, 4 ) as $a ) : ?>
					<div><small><?php echo esc_html( wc_attribute_label( $a->get_name() ) ); ?></small><b><?php echo esc_html( wp_strip_all_tags( $product->get_attribute( $a->get_name() ) ) ); ?></b></div>
				<?php endforeach; ?></div>
			<?php elseif ( $product->get_short_description() ) : ?>
				<div class="shortdesc"><?php echo wp_kses_post( wpautop( $product->get_short_description() ) ); ?></div>
			<?php endif; ?>
			<?php if ( $perks ) : ?><ul class="perks"><?php foreach ( $perks as $p ) : ?><li><span class="ib"><?php echo ti_icon( $p['icon'] ?? 'check' ); ?></span><?php echo esc_html( $p['text'] ?? '' ); ?></li><?php endforeach; ?></ul><?php endif; ?>
		</div>

		<aside class="buybox">
			<?php if ( $has_p ) : ?>
				<?php if ( $disc ) : ?><div class="pr"><span class="off"><?php echo ti_num( $disc ); ?>٪</span><s><?php echo ti_money( $product->get_regular_price() ); ?></s></div><?php endif; ?>
				<div class="now"><?php echo $product->is_type( 'variable' ) ? '<small style="margin:0 0 0 6px">از</small>' : ''; ?><?php echo ti_money( $product->is_type( 'variable' ) ? $product->get_variation_price( 'min' ) : $product->get_price() ); ?><small><?php echo esc_html( ti_currency() ); ?></small></div>
				<?php if ( $disc ) : ?><div class="save"><?php echo ti_money( (float) $product->get_regular_price() - $price_n ); ?> <?php echo esc_html( ti_currency() ); ?> سود شما</div><?php else : ?><div style="height:10px"></div><?php endif; ?>
			<?php else : ?>
				<div class="now" style="font-size:24px">قیمت بر اساس استعلام</div><div class="save">برای دریافت قیمت روز، پیش‌فاکتور بگیرید</div>
			<?php endif; ?>

			<div class="row2"><?php echo ti_icon( 'box' ); ?><div><b class="stock <?php echo esc_attr( $sk ); ?>" style="font-size:13.5px"><?php echo esc_html( $st ); ?></b><?php if ( 'in' === $sk || 'low' === $sk ) : ?><br><small style="color:var(--muted)"><?php echo esc_html( ti_opt( 'pdp_instock_sub' ) ); ?></small><?php endif; ?></div></div>
			<?php if ( ti_opt( 'pdp_ship_title' ) ) : ?><div class="row2"><?php echo ti_icon( 'truck' ); ?><div><b><?php echo esc_html( ti_opt( 'pdp_ship_title' ) ); ?></b><br><small style="color:var(--muted)"><?php echo esc_html( ti_opt( 'pdp_ship_text' ) ); ?></small></div></div><?php endif; ?>

			<?php if ( $buyable && $simple ) : ?>
				<div class="qrow"><div class="qty"><button type="button" id="qm" aria-label="کاهش"><?php echo ti_icon( 'minus' ); ?></button><b id="qn">۱</b><button type="button" id="qp" aria-label="افزایش"><?php echo ti_icon( 'plus' ); ?></button></div><button class="btn btn-primary" id="addbtn" data-pid="<?php echo $id; ?>"><?php echo ti_icon( 'cart' ); ?>افزودن به سبد</button></div>
			<?php elseif ( $buyable ) : ?>
				<div class="wc-form"><?php woocommerce_template_single_add_to_cart(); ?></div>
			<?php endif; ?>

			<div class="alt">
				<?php if ( ti_proforma_url() ) : ?><a class="btn <?php echo $buyable ? 'btn-ghost' : 'btn-primary'; ?> btn-block" href="<?php echo esc_url( ti_proforma_url() ); ?>"><?php echo ti_icon( 'doc' ); ?><?php echo esc_html( ti_opt( 'proforma_label' ) ); ?></a><?php endif; ?>
				<?php if ( ti_phone_link() ) : ?><a class="btn btn-ghost btn-block" href="<?php echo esc_attr( ti_phone_link() ); ?>"><?php echo ti_icon( 'phone' ); ?>مشاورهٔ تلفنی: <?php echo esc_html( ti_opt( 'phone' ) ); ?></a><?php endif; ?>
			</div>
			<?php if ( $has_p && ti_opt( 'pdp_install_text' ) && $price_n >= (float) ti_opt( 'pdp_install_min', 0 ) ) : ?><div class="inst"><?php echo ti_icon( 'bank' ); ?><?php echo esc_html( ti_opt( 'pdp_install_text' ) ); ?></div><?php endif; ?>
		</aside>
	</div>

	<div class="tabs-p" id="tabsp">
		<a href="#specs" class="on">مشخصات</a><a href="#desc">معرفی</a>
		<?php if ( comments_open() ) : ?><a href="#reviews">دیدگاه‌ها (<?php echo ti_num( $reviews ); ?>)</a><?php endif; ?>
		<?php if ( $faq ) : ?><a href="#faq">پرسش و پاسخ</a><?php endif; ?>
	</div>

	<div class="blk" id="specs"><h2>مشخصات</h2>
		<?php
		ob_start(); wc_display_product_attributes( $product ); $tbl = ob_get_clean();
		echo $tbl ? $tbl : '<p style="color:var(--muted)">مشخصات فنی برای این کالا ثبت نشده است. برای اطلاعات بیشتر با کارشناسان تماس بگیرید.</p>'; // phpcs:ignore
		?>
	</div>
	<div class="blk desc" id="desc"><h2>معرفی کالا</h2>
		<?php $d = $product->get_description(); echo $d ? wp_kses_post( apply_filters( 'the_content', $d ) ) : '<p style="color:var(--muted)">' . esc_html( $product->get_name() ) . '؛ تأمین مستقیم توسط توث ایران با ضمانت اصالت کالا.</p>'; ?>
	</div>
	<?php if ( comments_open() ) : ?><div class="blk" id="reviews"><h2>دیدگاه کاربران</h2><?php comments_template(); ?></div><?php endif; ?>
	<?php if ( $faq ) : ?><div class="blk faq" id="faq"><h2>پرسش و پاسخ</h2>
		<?php foreach ( $faq as $i => $f ) : ?><details <?php echo $i ? '' : 'open'; ?>><summary><?php echo esc_html( $f['q'] ?? '' ); ?></summary><p><?php echo esc_html( $f['a'] ?? '' ); ?></p></details><?php endforeach; ?>
	</div><?php endif; ?>

	<?php if ( $related ) : ?><section class="related"><div class="sec-head"><div><span class="eyebrow">شاید بپسندید</span><h2>کالاهای مرتبط</h2></div></div>
		<div class="pgrid"><?php foreach ( $related as $r ) echo ti_product_card( $r ); // phpcs:ignore ?></div></section><?php endif; ?>
</div>

<?php if ( $buyable && $simple ) : ?>
	<div class="sbar"><div class="p"><?php if ( $disc ) echo '<s>' . ti_money( $product->get_regular_price() ) . '</s>'; ?><b><?php echo ti_money( $price_n ); ?> <small style="font-weight:500;font-size:12px"><?php echo esc_html( ti_currency() ); ?></small></b></div><button class="btn btn-primary" data-add="<?php echo $id; ?>">افزودن به سبد</button></div>
<?php elseif ( ti_proforma_url() ) : ?>
	<div class="sbar"><a class="btn btn-primary btn-block" href="<?php echo esc_url( ti_proforma_url() ); ?>"><?php echo esc_html( ti_opt( 'proforma_label' ) ); ?></a></div>
<?php endif; ?>
</main>
<?php
endwhile;
get_footer();
