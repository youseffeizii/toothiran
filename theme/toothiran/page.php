<?php
/** Generic page — also hosts the WooCommerce cart, checkout and account pages. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="main"><div class="wrap ti-page">
<?php while ( have_posts() ) : the_post(); ?>
	<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><?php echo ti_icon( 'chev' ); ?><b><?php the_title(); ?></b></div>
	<article <?php post_class( 'ti-article' ); ?>>
		<?php if ( ! get_post_meta( get_the_ID(), '_elementor_edit_mode', true ) ) : ?><h1 class="ti-title"><?php the_title(); ?></h1><?php endif; ?>
		<div class="ti-content"><?php the_content(); ?></div>
	</article>
<?php endwhile; ?>
</div></main>
<?php get_footer();
