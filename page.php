<?php
/**
 * The template for displaying all pages
 *
 * Pages with their own template (home, birthdays, MD001 poster…) don't use
 * this file.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dekiru
 */

get_header();
?>

  <main id="main" class="site-main">
    <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/content', 'page' );
      endwhile;
    ?>
  </main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
