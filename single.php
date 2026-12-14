<?php
/**
 * The template for displaying single news posts
 *
 * Games and hardware have their own single-<type>.php templates.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package dekiru
 */

get_header();
?>

  <main id="main" class="site-main">
    <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/content', get_post_type() );
      endwhile;
    ?>
  </main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
