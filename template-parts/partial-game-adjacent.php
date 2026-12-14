<?php
/**
 * Previous / next game link with a small cover, for the game page header.
 *
 * $args: post (WP_Post|null|''), direction ('prev'|'next'), platform (post type).
 * With no post (first or last game) it prints an empty slot so the
 * navigation keeps its shape.
 *
 * @package dekiru
 */

$adjacent = $args['post'] ?? null;
$direction = ( $args['direction'] ?? 'next' ) === 'prev' ? 'prev' : 'next';
$platform = $args['platform'] ?? get_post_type();
$label = 'prev' === $direction ? 'Previous' : 'Next';
$cover_size = 'mega-cd' === $platform ? 'mcd_cover_archive' : ( 'hardware' === $platform ? 'hardware_archive' : 'md_cover_archive' );

if ( $adjacent instanceof WP_Post ) :
  $title = get_the_title( $adjacent );
?>
  <a class="game-nav-adjacent <?php echo esc_attr( $direction ); ?>" href="<?php echo esc_url( get_permalink( $adjacent ) ); ?>" rel="<?php echo esc_attr( $direction ); ?>" data-tip="<?php echo esc_attr( $label . ': ' . wp_strip_all_tags( $title ) ); ?>">
    <span class="game-nav-arrow"></span>
    <span class="game-nav-cover">
      <?php
        if ( has_post_thumbnail( $adjacent ) ) {
          echo get_the_post_thumbnail( $adjacent, $cover_size, array( 'alt' => '', 'loading' => 'lazy' ) );
        }
      ?>
    </span>
    <span class="screen-reader-text"><?php echo esc_html( $label . ': ' . wp_strip_all_tags( $title ) ); ?></span>
  </a>
<?php else : ?>
  <span class="game-nav-adjacent <?php echo esc_attr( $direction ); ?> is-empty" aria-hidden="true">
    <span class="game-nav-arrow"></span>
    <span class="game-nav-cover"></span>
  </span>
<?php endif; ?>
