<?php
/**
 * Shop / category / tag / product-search archive with server-side filters.
 */
defined( 'ABSPATH' ) || exit;
get_header();

global $wp_query;
$cur     = is_tax( 'product_cat' ) ? get_queried_object() : null;
$is_wish = ! empty( $_GET['ti_ids'] );
$title   = $is_wish ? 'علاقه‌مندی‌های من' : ( is_search() ? 'نتایج جستجو برای «' . get_search_query() . '»' : ( $cur ? $cur->name : ( is_tax() ? single_term_title( '', false ) : 'همهٔ محصولات' ) ) );
$total   = (int) $wp_query->found_posts;
$orderby = isset( $_GET['orderby'] ) ? sanitize_key( wp_unslash( $_GET['orderby'] ) ) : '';
$f_min   = isset( $_GET['ti_min'] ) ? sanitize_text_field( wp_unslash( $_GET['ti_min'] ) ) : '';
$f_max   = isset( $_GET['ti_max'] ) ? sanitize_text_field( wp_unslash( $_GET['ti_max'] ) ) : '';
$active  = array();
if ( is_search() ) $active['s'] = 'جستجو: ' . get_search_query();
if ( $f_min || $f_max ) $active['ti_min,ti_max'] = 'قیمت ' . ( $f_min ? ti_num( $f_min ) : '۰' ) . ' تا ' . ( $f_max ? ti_num( $f_max ) : '∞' );
foreach ( array( 'ti_stock' => 'فقط موجود', 'ti_sale' => 'تخفیف‌دار', 'ti_rate' => 'امتیاز ۴.۵+' ) as $k => $l ) if ( ! empty( $_GET[ $k ] ) ) $active[ $k ] = $l;
if ( $is_wish ) $active['ti_ids'] = 'علاقه‌مندی‌ها';

// category list for the sidebar
$parent_id = $cur ? $cur->term_id : 0;
$cats      = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => $parent_id, 'orderby' => 'count', 'order' => 'DESC', 'number' => 80 ) );
if ( $cur && ( is_wp_error( $cats ) || ! $cats ) && $cur->parent ) $cats = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => $cur->parent, 'orderby' => 'count', 'order' => 'DESC' ) );
$form_action = is_search() ? home_url( '/' ) : ( $cur ? get_term_link( $cur ) : wc_get_page_permalink( 'shop' ) );
?>
<main id="main"><div class="wrap">
	<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><?php echo ti_icon( 'chev' ); ?>
		<?php if ( $cur && $cur->parent ) : $par = get_term( $cur->parent, 'product_cat' ); ?><a href="<?php echo esc_url( ti_term_link( $par ) ); ?>"><?php echo esc_html( $par->name ); ?></a><?php echo ti_icon( 'chev' ); ?><?php endif; ?>
		<b><?php echo esc_html( $title ); ?></b></div>
	<div class="page-h"><div><h1><?php echo esc_html( $title ); ?></h1>
		<?php if ( $cur && $cur->description ) echo '<p>' . esc_html( wp_strip_all_tags( $cur->description ) ) . '</p>'; else echo '<p>' . esc_html( ti_opt( 'topbar_b' ) ) . ' · ' . esc_html( ti_opt( 'topbar_a' ) ) . '</p>'; ?></div>
		<button class="fbtn" id="fopen"><?php echo ti_icon( 'filter' ); ?>فیلتر</button></div>

	<div class="shop">
		<aside class="fside" id="fside">
			<div class="fclose"><b>فیلترها</b><button class="x" id="fclose" aria-label="بستن"><?php echo ti_icon( 'close' ); ?></button></div>
			<form method="get" action="<?php echo esc_url( $form_action ); ?>" id="ffilter">
				<?php if ( is_search() ) : ?><input type="hidden" name="s" value="<?php echo esc_attr( get_search_query() ); ?>"><input type="hidden" name="post_type" value="product"><?php endif; ?>
				<?php if ( $orderby ) : ?><input type="hidden" name="orderby" value="<?php echo esc_attr( $orderby ); ?>"><?php endif; ?>
				<?php if ( $is_wish ) : ?><input type="hidden" name="ti_ids" value="<?php echo esc_attr( sanitize_text_field( wp_unslash( $_GET['ti_ids'] ) ) ); ?>"><?php endif; ?>
				<div class="fg"><h4>دسته‌بندی</h4>
					<div class="fcats">
						<?php if ( $cur ) : ?><a class="fl" href="<?php echo esc_url( $cur->parent ? ti_term_link( get_term( $cur->parent, 'product_cat' ) ) : wc_get_page_permalink( 'shop' ) ); ?>">→ بازگشت</a><b class="fl" style="color:var(--forest)"><?php echo esc_html( $cur->name ); ?></b><?php else : ?><a class="fl" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><b>همهٔ محصولات</b></a><?php endif; ?>
						<?php if ( $cats && ! is_wp_error( $cats ) ) foreach ( $cats as $i => $t ) : if ( 'uncategorized' === $t->slug ) continue; ?>
							<a class="fl <?php echo $i >= 12 ? 'more' : ''; ?>" href="<?php echo esc_url( ti_term_link( $t ) ); ?>" <?php echo $i >= 12 ? 'hidden' : ''; ?>><?php echo esc_html( $t->name ); ?><span class="c"><?php echo ti_num( $t->count ); ?></span></a>
						<?php endforeach; ?>
						<?php if ( $cats && count( $cats ) > 12 ) : ?><button type="button" class="fmore">نمایش همهٔ دسته‌ها</button><?php endif; ?>
					</div>
				</div>
				<div class="fg"><h4>محدودهٔ قیمت (<?php echo esc_html( ti_currency() ); ?>)</h4><div class="prange"><div><label>از</label><input name="ti_min" value="<?php echo esc_attr( $f_min ); ?>" inputmode="numeric" placeholder="۰"></div><div><label>تا</label><input name="ti_max" value="<?php echo esc_attr( $f_max ); ?>" inputmode="numeric" placeholder="بدون سقف"></div></div></div>
				<div class="fg"><h4>سایر</h4>
					<label class="fl"><input type="checkbox" name="ti_stock" value="1" <?php checked( ! empty( $_GET['ti_stock'] ) ); ?> data-auto> فقط کالاهای موجود</label>
					<label class="fl"><input type="checkbox" name="ti_sale" value="1" <?php checked( ! empty( $_GET['ti_sale'] ) ); ?> data-auto> فقط تخفیف‌دار</label>
					<label class="fl"><input type="checkbox" name="ti_rate" value="1" <?php checked( ! empty( $_GET['ti_rate'] ) ); ?> data-auto> امتیاز ۴.۵ به بالا</label>
				</div>
				<div class="fapply"><button class="btn btn-primary btn-block" type="submit">نمایش نتایج</button></div>
				<button class="btn btn-ghost btn-sm fsubmit" type="submit" style="margin-top:6px">اعمال فیلتر</button>
			</form>
		</aside>

		<section style="padding:0;min-width:0">
			<div class="ftools"><span class="cnt"><?php echo ti_num( $total ); ?> کالا</span><span class="sp"></span>
				<div class="sort">
					<?php foreach ( ti_sort_tabs() as $k => $l ) printf( '<a class="%s" href="%s">%s</a>', ( $orderby === $k ) ? 'on' : '', esc_url( $k ? ti_current_url( array( 'orderby' => $k ) ) : ti_current_url( array(), array( 'orderby' ) ) ), esc_html( $l ) ); ?>
				</div>
				<div class="vt"><button data-v="grid" class="on" aria-label="شبکه"><?php echo ti_icon( 'grid' ); ?></button><button data-v="list" aria-label="لیست"><?php echo ti_icon( 'list' ); ?></button></div>
			</div>
			<?php if ( $active ) : ?><div class="chips"><?php foreach ( $active as $k => $l ) printf( '<a href="%s">%s%s</a>', esc_url( ti_current_url( array(), explode( ',', $k ) ) ), esc_html( $l ), ti_icon( 'close' ) ); ?><a class="clr" href="<?php echo esc_url( $is_wish ? wc_get_page_permalink( 'shop' ) : ( is_search() ? add_query_arg( array( 's' => get_search_query(), 'post_type' => 'product' ), home_url( '/' ) ) : $form_action ) ); ?>">پاک‌کردن همه</a></div><?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<div class="pgrid" id="grid">
					<?php while ( have_posts() ) : the_post(); echo ti_product_card( get_the_ID() ); endwhile; // phpcs:ignore ?>
				</div>
				<?php
				$links = paginate_links( array( 'type' => 'list', 'prev_text' => '→', 'next_text' => '←', 'mid_size' => 1, 'add_args' => false ) );
				if ( $links ) echo '<nav class="ti-pager" aria-label="صفحه‌بندی">' . $links . '</nav>'; // phpcs:ignore
				?>
			<?php else : ?>
				<div class="nores"><?php echo ti_icon( 'search' ); ?><h3>کالایی با این فیلترها پیدا نشد</h3><p style="color:var(--muted);margin:6px 0 16px">فیلترها را کم کنید یا از کارشناسان کمک بگیرید.</p><a class="btn btn-primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">همهٔ محصولات</a> <?php if ( ti_phone_link() ) : ?><a class="btn btn-ghost" href="<?php echo esc_attr( ti_phone_link() ); ?>">مشاوره: <?php echo esc_html( ti_opt( 'phone' ) ); ?></a><?php endif; ?></div>
			<?php endif; ?>
		</section>
	</div>
</div></main>
<?php get_footer();
