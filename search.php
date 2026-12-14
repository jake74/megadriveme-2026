<?php
/**
 * The template for displaying search results pages
 *
 * Results are grouped by platform (Mega Drive, Mega CD, 32X, Hardware),
 * then news posts and pages, using the same cover cards as the home page.
 * The main query is widened in inc/template-functions.php so all results
 * arrive on one page.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package dekiru
 */

get_header();

$groups = array(
  'mega-drive' => 'Mega Drive',
  'mega-cd'    => 'Mega CD',
  '32x'        => 'Super 32X',
  'hardware'   => 'Hardware',
  'post'       => 'News',
  'page'       => 'Pages',
);

$results = array_fill_keys( array_keys( $groups ), array() );
if ( have_posts() ) {
  while ( have_posts() ) {
    the_post();
    $type = get_post_type();
    if ( isset( $results[ $type ] ) ) {
      $results[ $type ][] = get_post();
    }
  }
  rewind_posts();
}
$results = array_filter( $results );
$total = array_sum( array_map( 'count', $results ) );
?>

<main id="main" class="site-main">
  <div class="cabinet-content search-content">

    <div class="search-header">
      <h1 class="section-title">
        <?php
          /* translators: %s: search query. */
          printf( esc_html__( 'Search: %s', 'dekiru' ), '<span class="search-term">' . esc_html( get_search_query() ) . '</span>' );
        ?>
        <?php if ( $total ) : ?>
          <span class="search-group-count"><?php echo esc_html( $total ); ?></span>
        <?php endif; ?>
      </h1>
    </div>

    <?php if ( $results ) : ?>

      <?php foreach ( $results as $type => $items ) : ?>
        <section class="search-group search-<?php echo esc_attr( $type ); ?>">
          <div class="section-header">
            <h2 class="section-title"><?php echo esc_html( $groups[ $type ] ); ?> <span class="search-group-count"><?php echo esc_html( count( $items ) ); ?></span></h2>
            <?php if ( in_array( $type, array( 'mega-drive', 'mega-cd', '32x', 'hardware' ), true ) && get_post_type_archive_link( $type ) ) : ?>
              <a href="<?php echo esc_url( get_post_type_archive_link( $type ) ); ?>" class="view-all"><span>All&nbsp;</span><?php echo esc_html( $groups[ $type ] ); ?></a>
            <?php endif; ?>
          </div>

          <?php if ( in_array( $type, array( 'post', 'page' ), true ) ) : ?>
            <ul class="search-list">
              <?php foreach ( $items as $post ) : setup_postdata( $post ); ?>
                <li>
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  <?php if ( 'post' === $type ) : ?>
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <div class="display-grid format-mega-drive">
              <?php foreach ( $items as $post ) : setup_postdata( $post ); ?>
                <?php get_template_part( 'template-parts/card', 'game-cover' ); ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php wp_reset_postdata(); ?>
        </section>
      <?php endforeach; ?>

    <?php else : ?>

      <p class="search-none"><?php esc_html_e( 'Nothing matched your search.', 'dekiru' ); ?></p>

    <?php endif; ?>

  </div>
</main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
