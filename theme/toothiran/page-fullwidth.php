<?php
/** Template Name: تمام‌عرض (بدون عنوان و حاشیه) */
if ( ! defined( 'ABSPATH' ) ) exit;
get_header(); ?>
<main id="main" class="ti-fullwidth"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></main>
<?php get_footer();
