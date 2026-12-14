<?php
/**
 * Template part for plain pages (page.php)
 *
 * Same article layout as news posts, without the date and navigation.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dekiru
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'article' ); ?>>
  <header class="article-header">
    <?php the_title( '<h1 class="article-title">', '</h1>' ); ?>
  </header>

  <?php if ( has_post_thumbnail() ) : ?>
    <figure class="article-image">
      <?php the_post_thumbnail( 'large' ); ?>
    </figure>
  <?php endif; ?>

  <div class="article-content">
    <?php
      the_content();

      wp_link_pages( array(
        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'dekiru' ),
        'after'  => '</div>',
      ) );
    ?>
  </div>
</article>
