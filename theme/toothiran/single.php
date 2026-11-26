<?php
/** Blog post. */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="main"><div class="wrap ti-page">
<?php while ( have_posts() ) : the_post(); $cats = get_the_category(); ?>
	<div class="crumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a><?php echo ti_icon( 'chev' ); ?><?php if ( $cats ) : ?><a href="<?php echo esc_url( get_category_link( $cats[0] ) ); ?>"><?php echo esc_html( $cats[0]->name ); ?></a><?php echo ti_icon( 'chev' ); ?><?php endif; ?><b><?php the_title(); ?></b></div>
	<article <?php post_class( 'ti-article ti-single' ); ?>>
		<h1 class="ti-title"><?php the_title(); ?></h1>
		<div class="ti-meta"><?php echo esc_html( get_the_date() ); ?> · <?php the_author(); ?></div>
		<?php if ( has_post_thumbnail() ) echo '<div class="ti-thumb">' . get_the_post_thumbnail( null, 'large' ) . '</div>'; ?>
		<div class="ti-content"><?php the_content(); ?></div>
	</article>
	<?php if ( comments_open() || get_comments_number() ) comments_template(); ?>
<?php endwhile; ?>
</div></main>
<?php get_footer();
