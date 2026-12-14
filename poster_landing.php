<?php
/**
 * Template Name: MD001 poster
 *
 * Landing page for the MD001 A1 poster (MegaDrive.me × Dan Clarke).
 * Rebuilt from the old theme's poster_landing.php – the filename is kept so the
 * existing page keeps its template.
 *
 * Photos come from the page's "Photos" field (MD001 poster field group) as a
 * full-height slideshow in the side panel (same Swiper as the showcase),
 * falling back to the featured image, then the one surviving original photo.
 * The Buy button only shows when "Buy link" is filled in.
 *
 * @package dekiru
 */

get_header();

// photos: field → featured image → the original poster007.jpg
$photo_ids = array();
$rows = function_exists( 'get_field' ) ? get_field( 'photos' ) : array();
if ( is_array( $rows ) ) {
  foreach ( $rows as $row ) {
    if ( ! empty( $row['photo']['ID'] ) ) {
      $photo_ids[] = (int) $row['photo']['ID'];
    }
  }
}
if ( ! $photo_ids && has_post_thumbnail() ) {
  $photo_ids[] = get_post_thumbnail_id();
}
if ( ! $photo_ids ) {
  $uploads = wp_get_upload_dir();
  $original = attachment_url_to_postid( $uploads['baseurl'] . '/2012/09/poster007.jpg' );
  if ( $original ) {
    $photo_ids[] = $original;
  }
}

$buy_link = function_exists( 'get_field' ) ? get_field( 'buy_link' ) : '';

$specs = array(
  'Size'    => 'A1 / 841 × 594mm',
  'Paper'   => 'GF Smith Takeo',
  'Print'   => '3 colour silkscreen by <a href="http://one69a.com/">One69a</a>',
  'Edition' => 'Limited run of 100',
);
?>

<?php if ( $photo_ids ) : ?>
  <div class="showcase aside poster-photos">
    <div class="showcase-content">
      <div class="swiper-wrapper">
        <?php foreach ( $photo_ids as $photo_id ) : ?>
          <div class="swiper-slide">
            <?php echo wp_get_attachment_image( $photo_id, 'full', false, array( 'loading' => 'eager' ) ); ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<main id="main" class="site-main">
  <article class="article poster">
    <header class="article-header">
      <p class="article-meta">MegaDrive.me × Dan Clarke</p>
      <h1 class="article-title">MD001 <span class="poster-title-sub">A1 Poster</span></h1>
    </header>

    <section class="game-details poster-details">
      <dl class="game-specs">
        <?php foreach ( $specs as $label => $value ) : ?>
          <div class="game-spec">
            <dt><?php echo esc_html( $label ); ?></dt>
            <dd><?php echo wp_kses_post( $value ); ?></dd>
          </div>
        <?php endforeach; ?>
      </dl>

      <?php if ( $buy_link ) : ?>
        <a class="poster-buy" href="<?php echo esc_url( $buy_link ); ?>"><?php esc_html_e( 'Buy now', 'dekiru' ); ?></a>
      <?php endif; ?>
    </section>

    <?php if ( get_the_content() ) : ?>
      <div class="article-content">
        <?php the_content(); ?>
      </div>
    <?php endif; ?>

    <footer class="article-footer poster-credits">
      <p>Photography by <a href="http://www.loft-studio.co.uk">Scott Cross</a></p>
    </footer>
  </article>
</main>

<?php
get_footer();
