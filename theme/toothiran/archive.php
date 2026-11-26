<?php
/** Blog index / generic archive. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="main"><div class="wrap ti-page">
	<div class="page-h"><div><h1><?php echo is_home() && ! is_front_page() ? esc_html( single_post_title( '', false ) ) : ( is_archive() ? wp_kses_post( get_the_archive_title() ) : ( is_search() ? 'نتایج جستجو برای «' . esc_html( get_search_query() ) . '»' : 'مجله' ) ); ?></h1></div></div>
	<?php if ( have_posts() ) : ?>
		<div class="jgrid jgrid-3">
		<?php while ( have_posts() ) : the_post(); $cats = get_the_category(); ?>
			<a href="<?php the_permalink(); ?>" class="post">
				<div class="ph"><?php echo has_post_thumbnail() ? get_the_post_thumbnail( null, 'large' ) : '<img src="' . esc_url( get_template_directory_uri() . '/assets/img/p5.jpg' ) . '" alt="">'; ?></div>
				<div class="b"><div class="cat"><?php if ( $cats ) echo '<span>' . esc_html( $cats[0]->name ) . '</span>'; ?><span><?php echo esc_html( get_the_date() ); ?></span></div>
				<h3><?php the_title(); ?></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 28 ) ); ?></p></div>
			</a>
		<?php endwhile; ?>
		</div>
		<?php $l = paginate_links( array( 'type' => 'list', 'prev_text' => '→', 'next_text' => '←' ) ); if ( $l ) echo '<nav class="ti-pager">' . $l . '</nav>'; // phpcs:ignore ?>
	<?php else : ?>
		<div class="nores"><?php echo ti_icon( 'search' ); ?><h3>چیزی پیدا نشد</h3><p style="margin:6px 0 16px;color:var(--muted)">عبارت دیگری را جستجو کنید.</p><a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">بازگشت به خانه</a></div>
	<?php endif; ?>
</div></main>
<?php get_footer();
