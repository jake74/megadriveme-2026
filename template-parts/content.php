<?php
/**
 * Template part for a single news post (single.php)
 *
 * Title and date, featured image, then the text on the 8-column content
 * width. Review verdict categories are left out of the meta line.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dekiru
 */

$verdict_slugs = array( 'must_have', 'worth_a_play', 'fans_of_genre', 'language_barrier', 'do_not_touch', 'not_yet_reviewed', 'uncategorized' );
$categories = array_filter(
  get_the_category(),
  static function ( $category ) use ( $verdict_slugs ) {
    return ! in_array( $category->slug, $verdict_slugs, true );
  }
);
$tags = get_the_tags();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'article' ); ?>>
  <header class="article-header">
    <p class="article-meta">
      <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
      <?php foreach ( $categories as $category ) : ?>
        <span class="article-meta-sep">·</span>
        <a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a>
      <?php endforeach; ?>
    </p>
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

  <footer class="article-footer">
    <?php if ( $tags ) : ?>
      <ul class="article-tags">
        <?php foreach ( $tags as $tag ) : ?>
          <li><a href="<?php echo esc_url( get_tag_link( $tag ) ); ?>"><?php echo esc_html( $tag->name ); ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <?php
      the_post_navigation( array(
        'prev_text' => '<span class="nav-label">' . esc_html__( 'Previous', 'dekiru' ) . '</span> <span class="nav-title">%title</span>',
        'next_text' => '<span class="nav-label">' . esc_html__( 'Next', 'dekiru' ) . '</span> <span class="nav-title">%title</span>',
      ) );
    ?>
  </footer>
</article>
