<?php
/**
 * Results grouped by type: games and hardware as cover grids, news and pages
 * as a dated list. Shared by search.php and archive.php.
 *
 * $args: posts (WP_Post[]) – the results, in the order to show them.
 *
 * @package dekiru
 */

$groups = array(
  'mega-drive' => 'Mega Drive',
  'mega-cd'    => 'Mega CD',
  '32x'        => 'Super 32X',
  'hardware'   => 'Hardware',
  'post'       => 'News',
  'page'       => 'Pages',
);

$results = array_fill_keys( array_keys( $groups ), array() );
foreach ( $args['posts'] ?? array() as $result ) {
  if ( isset( $results[ $result->post_type ] ) ) {
    $results[ $result->post_type ][] = $result;
  }
}
$results = array_filter( $results );

global $post;

foreach ( $results as $type => $items ) : ?>
  <section class="search-group search-<?php echo esc_attr( $type ); ?>">
    <?php // on a type's own listing (e.g. /hardware/) the page title already says it ?>
    <?php if ( ! is_post_type_archive( $type ) ) : ?>
    <div class="section-header">
      <h2 class="section-title"><?php echo esc_html( $groups[ $type ] ); ?> <span class="search-group-count"><?php echo esc_html( count( $items ) ); ?></span></h2>
      <?php if ( in_array( $type, array( 'mega-drive', 'mega-cd', '32x', 'hardware' ), true ) && ! is_post_type_archive( $type ) && get_post_type_archive_link( $type ) ) : ?>
        <a href="<?php echo esc_url( get_post_type_archive_link( $type ) ); ?>" class="view-all"><span>All&nbsp;</span><?php echo esc_html( $groups[ $type ] ); ?></a>
      <?php endif; ?>
    </div>
    <?php endif; ?>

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
      <div class="display-grid format-mega-drive<?php echo 'hardware' === $type ? ' format-hardware' : ''; ?>">
        <?php foreach ( $items as $post ) : setup_postdata( $post ); ?>
          <?php get_template_part( 'template-parts/card', 'game-cover' ); ?>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <?php wp_reset_postdata(); ?>
  </section>
<?php endforeach;
