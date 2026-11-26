<?php
if ( ! defined( 'ABSPATH' ) ) exit;
get_header();

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$has_wc   = class_exists( 'WooCommerce' );

/** Banner builder */
function ti_banner( $b, $cls, $h = 'h2' ) {
	if ( empty( $b['title'] ) && empty( $b['image'] ) ) return;
	$url = ti_url( $b['url'] ?? '' ) ?: '#';
	echo '<a class="bn ' . esc_attr( $cls ) . ( ! empty( $b['light'] ) ? ' light' : '' ) . '" href="' . esc_url( $url ) . '">';
	if ( ! empty( $b['image'] ) ) echo '<img src="' . esc_url( $b['image'] ) . '" alt="" loading="eager">';
	if ( ! empty( $b['kicker'] ) ) echo '<span class="k">' . esc_html( $b['kicker'] ) . '</span>';
	echo '<' . $h . '>' . esc_html( $b['title'] ?? '' ) . '</' . $h . '>';
	if ( ! empty( $b['text'] ) ) echo '<p>' . esc_html( $b['text'] ) . '</p>';
	if ( ! empty( $b['btn'] ) ) echo '<span class="btn btn-brass">' . esc_html( $b['btn'] ) . '</span>';
	echo '</a>';
}
?>
<main id="main">

<?php if ( ti_opt( 'show_hero' ) || ( $has_wc && ti_opt( 'show_qcats' ) ) ) : ?>
<section class="hero"><div class="wrap">
	<?php if ( ti_opt( 'show_hero' ) ) : ?>
	<div class="hbento">
		<?php ti_banner( ti_opt( 'hero_main' ), 'main', 'h1' ); ?>
		<?php ti_banner( ti_opt( 'hero_side1' ), 'side' ); ?>
		<?php ti_banner( ti_opt( 'hero_side2' ), 'side' ); ?>
	</div>
	<?php endif; ?>

	<?php
	if ( $has_wc && ti_opt( 'show_qcats' ) ) :
		$n     = max( 2, (int) ti_opt( 'qcats_count', 8 ) );
		$terms = 'manual' === ti_opt( 'qcats_mode' ) ? ti_terms_by_ids( ti_opt( 'qcats_terms' ) ) : ti_top_terms( $n );
		if ( $terms ) : ?>
		<div class="qcats">
			<?php foreach ( $terms as $t ) : $img = ti_term_image( $t, 'thumbnail' ); ?>
				<a class="qc" href="<?php echo esc_url( ti_term_link( $t ) ); ?>">
					<span class="ib"><?php echo $img ? '<img src="' . esc_url( $img ) . '" alt="">' : ti_icon( ti_term_icon( $t ) ); ?></span>
					<?php echo esc_html( $t->name ); ?>
					<small><?php echo ti_num( $t->count ); ?> کالا</small>
				</a>
			<?php endforeach; ?>
		</div>
		<?php endif;
	endif; ?>
</div></section>
<?php endif; ?>

<?php
/* ---------------------------------------------------------------- deals */
if ( $has_wc && ti_opt( 'show_deals' ) ) :
	$deals = ti_query_products( 'sale', max( 2, (int) ti_opt( 'deals_count', 8 ) ) );
	if ( $deals ) : ?>
<section style="padding-block:44px 0"><div class="wrap"><div class="deals">
	<div class="intro">
		<?php if ( ti_opt( 'deals_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( ti_opt( 'deals_eyebrow' ) ); ?></span><?php endif; ?>
		<h2><?php echo esc_html( ti_opt( 'deals_title' ) ); ?></h2>
		<p><?php echo esc_html( ti_opt( 'deals_text' ) ); ?></p>
		<?php if ( ti_opt( 'deals_end' ) ) : ?>
			<div class="timer" id="timer" data-end="<?php echo esc_attr( ti_opt( 'deals_end' ) ); ?>"><div><b data-u="d">۰</b><small>روز</small></div><div><b data-u="h">۰</b><small>ساعت</small></div><div><b data-u="m">۰</b><small>دقیقه</small></div><div><b data-u="s">۰</b><small>ثانیه</small></div></div>
		<?php endif; ?>
		<?php if ( ti_opt( 'deals_btn' ) ) : ?><a class="btn btn-brass btn-sm" href="<?php echo esc_url( add_query_arg( array( 'post_type' => 'product', 'ti_sale' => 1 ), home_url( '/' ) ) ); ?>"><?php echo esc_html( ti_opt( 'deals_btn' ) ); ?></a><?php endif; ?>
	</div>
	<div class="hscroll"><?php foreach ( $deals as $p ) echo ti_product_card( $p->ID ); // phpcs:ignore ?></div>
</div></div></section>
<?php endif; endif; ?>

<?php
/* ----------------------------------------------------------- best sellers */
if ( $has_wc && ti_opt( 'show_best' ) ) :
	$cnt   = max( 4, (int) ti_opt( 'best_count', 8 ) );
	$tabs  = (array) ti_opt( 'best_terms' ) ? ti_terms_by_ids( ti_opt( 'best_terms' ) ) : ti_top_terms( 5 );
	$all   = ti_query_products( 'best', $cnt );
	if ( $all ) : ?>
<section><div class="wrap">
	<div class="sec-head">
		<div><?php if ( ti_opt( 'best_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( ti_opt( 'best_eyebrow' ) ); ?></span><?php endif; ?><h2><?php echo esc_html( ti_opt( 'best_title' ) ); ?></h2></div>
		<div class="tabs" id="tabs">
			<button class="on" data-f="all">همه</button>
			<?php foreach ( $tabs as $t ) echo '<button data-f="' . (int) $t->term_id . '">' . esc_html( $t->name ) . '</button>'; ?>
		</div>
	</div>
	<div class="pgrid" data-panel="all"><?php foreach ( $all as $p ) echo ti_product_card( $p->ID ); // phpcs:ignore ?></div>
	<?php foreach ( $tabs as $t ) : $ps = ti_query_products( 'best', $cnt, $t->term_id ); ?>
		<div class="pgrid" data-panel="<?php echo (int) $t->term_id; ?>" hidden><?php
			if ( $ps ) foreach ( $ps as $p ) echo ti_product_card( $p->ID ); // phpcs:ignore
			else echo '<p style="grid-column:1/-1;text-align:center;color:var(--muted);padding:40px">کالایی در این دسته نیست.</p>'; ?></div>
	<?php endforeach; ?>
	<?php if ( ti_opt( 'best_btn' ) ) : ?><div style="text-align:center;margin-top:30px"><a class="btn btn-ghost" href="<?php echo esc_url( $shop_url ); ?>"><?php echo esc_html( ti_opt( 'best_btn' ) ); ?></a></div><?php endif; ?>
</div></section>
<?php endif; endif; ?>

<?php
/* -------------------------------------------------------------- solutions */
$sols = (array) ti_opt( 'solutions' );
if ( ti_opt( 'show_solutions' ) && $sols ) : ?>
<section class="bg2"><div class="wrap">
	<div class="sec-head"><div><?php if ( ti_opt( 'sol_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( ti_opt( 'sol_eyebrow' ) ); ?></span><?php endif; ?><h2><?php echo esc_html( ti_opt( 'sol_title' ) ); ?></h2></div></div>
	<div class="sol">
		<?php foreach ( $sols as $s ) : ?>
			<a class="so" href="<?php echo esc_url( ti_url( $s['url'] ?? '' ) ?: '#' ); ?>">
				<?php if ( ! empty( $s['num'] ) ) : ?><span class="n"><?php echo esc_html( $s['num'] ); ?></span><?php endif; ?>
				<h3><?php echo esc_html( $s['title'] ?? '' ); ?></h3>
				<p><?php echo esc_html( $s['text'] ?? '' ); ?></p>
				<ul><?php foreach ( ti_sanitize_html_lines( $s['items'] ?? '' ) as $li ) echo '<li>' . ti_icon( 'check' ) . esc_html( $li ) . '</li>'; ?></ul>
				<?php if ( ! empty( $s['link'] ) ) : ?><span class="go"><?php echo esc_html( $s['link'] ); ?></span><?php endif; ?>
			</a>
		<?php endforeach; ?>
	</div>
</div></section>
<?php endif; ?>

<?php
/* ----------------------------------------------------------------- brands */
$brands = (array) ti_opt( 'brands' );
if ( ti_opt( 'show_brands' ) && $brands ) : ?>
<section id="ti-brands" style="padding-block:60px"><div class="wrap">
	<div class="sec-head"><div><?php if ( ti_opt( 'brands_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( ti_opt( 'brands_eyebrow' ) ); ?></span><?php endif; ?><h2><?php echo esc_html( ti_opt( 'brands_title' ) ); ?></h2></div></div>
	<div class="brandgrid">
		<?php foreach ( $brands as $b ) : ?>
			<a class="bgi" href="<?php echo esc_url( ti_url( $b['url'] ?? '' ) ?: '#' ); ?>"><?php echo ! empty( $b['image'] ) ? '<img src="' . esc_url( $b['image'] ) . '" alt="' . esc_attr( $b['name'] ?? '' ) . '">' : esc_html( $b['name'] ?? '' ); ?></a>
		<?php endforeach; ?>
	</div>
</div></section>
<?php endif; ?>

<?php
/* -------------------------------------------------------------------- B2B */
if ( ti_opt( 'show_b2b' ) ) :
	$b2b_url = ti_url( ti_opt( 'b2b_url1' ) ) ?: ti_proforma_url(); ?>
<section id="ti-clinic" style="padding-top:0"><div class="wrap"><div class="b2b">
	<div class="t">
		<?php if ( ti_opt( 'b2b_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( ti_opt( 'b2b_eyebrow' ) ); ?></span><?php endif; ?>
		<h2><?php echo esc_html( ti_opt( 'b2b_title' ) ); ?></h2>
		<p><?php echo esc_html( ti_opt( 'b2b_text' ) ); ?></p>
		<ul><?php foreach ( ti_sanitize_html_lines( ti_opt( 'b2b_items' ) ) as $li ) echo '<li><span class="ib">✓</span>' . esc_html( $li ) . '</li>'; ?></ul>
		<div class="cta">
			<?php if ( ti_opt( 'b2b_btn1' ) ) : ?><a class="btn btn-primary" href="<?php echo esc_url( $b2b_url ?: '#' ); ?>"><?php echo esc_html( ti_opt( 'b2b_btn1' ) ); ?></a><?php endif; ?>
			<?php if ( ti_opt( 'phone' ) ) : ?><a class="btn btn-ghost" href="<?php echo esc_attr( ti_phone_link() ); ?>"><?php echo esc_html( ti_opt( 'phone' ) ); ?></a><?php endif; ?>
		</div>
	</div>
	<?php if ( ti_opt( 'b2b_image' ) ) : ?><div class="img"><img src="<?php echo esc_url( ti_opt( 'b2b_image' ) ); ?>" alt="" loading="lazy"></div><?php endif; ?>
</div></div></section>
<?php endif; ?>

<?php
/* ---------------------------------------------------------------- journal */
if ( ti_opt( 'show_journal' ) ) :
	$qa = array( 'post_type' => 'post', 'posts_per_page' => max( 1, (int) ti_opt( 'journal_count', 3 ) ), 'ignore_sticky_posts' => true, 'no_found_rows' => true );
	if ( ti_opt( 'journal_cat' ) ) $qa['category_name'] = ti_opt( 'journal_cat' );
	$jq = new WP_Query( $qa );
	if ( $jq->have_posts() ) : $first = true; ?>
<section id="ti-journal" class="bg2"><div class="wrap">
	<div class="sec-head">
		<div><?php if ( ti_opt( 'journal_eyebrow' ) ) : ?><span class="eyebrow"><?php echo esc_html( ti_opt( 'journal_eyebrow' ) ); ?></span><?php endif; ?><h2><?php echo esc_html( ti_opt( 'journal_title' ) ); ?></h2></div>
		<?php if ( ti_opt( 'journal_link' ) ) : ?><a class="link-arrow" href="<?php echo esc_url( get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : home_url( '/?post_type=post' ) ); ?>"><?php echo esc_html( ti_opt( 'journal_link' ) ); ?></a><?php endif; ?>
	</div>
	<div class="jgrid">
		<?php while ( $jq->have_posts() ) : $jq->the_post(); $cats = get_the_category(); ?>
			<a href="<?php the_permalink(); ?>" class="post <?php echo $first ? 'lead' : ''; ?>">
				<div class="ph"><?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'large' ) : '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/p5.jpg' ) . '" alt="">'; ?></div>
				<div class="b">
					<div class="cat"><?php if ( $cats ) echo '<span>' . esc_html( $cats[0]->name ) . '</span>'; ?><span><?php echo esc_html( get_the_date() ); ?></span></div>
					<h3><?php the_title(); ?></h3>
					<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p>
				</div>
			</a>
		<?php $first = false; endwhile; wp_reset_postdata(); ?>
	</div>
</div></section>
<?php endif; endif; ?>

</main>
<?php get_footer();
