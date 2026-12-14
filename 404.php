<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * Matches the search page: heading with a grey 404, search form, then a
 * random shelf of covers per platform (same REST-loaded cards as the home
 * page, js/home-random.js) and the showcase banner alongside.
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package dekiru
 */

get_header();

$shelves = array(
  'mega-drive' => 'Mega Drive',
  'mega-cd'    => 'Mega CD',
  '32x'        => 'Super 32X',
);
?>

<main id="main" class="site-main">
  <div class="cabinet-content error-404">

    <div class="error-404-header">
      <h1 class="section-title"><?php esc_html_e( 'Page not found', 'dekiru' ); ?> <span class="error-404-code">404</span></h1>
      <p><?php esc_html_e( 'That page isn’t in the collection. Try a search, or pick something off the shelves below.', 'dekiru' ); ?></p>
      <div class="error-404-search">
        <?php get_search_form(); ?>
      </div>
    </div>

    <?php foreach ( $shelves as $type => $label ) : ?>
      <section class="error-404-shelf">
        <div class="section-header">
          <h2 class="section-title"><?php echo esc_html( $label ); ?></h2>
          <a href="<?php echo esc_url( get_post_type_archive_link( $type ) ); ?>" class="view-all"><span>All&nbsp;</span><?php echo esc_html( $label ); ?></a>
        </div>
        <div class="display-grid format-mega-drive js-random-games" data-post-type="<?php echo esc_attr( $type ); ?>" data-posts-per-page="4" data-empty-message="<?php echo esc_attr( sprintf( 'No %s games found.', $label ) ); ?>">
          <p class="loading-message"><?php esc_html_e( 'Loading...', 'dekiru' ); ?></p>
        </div>
      </section>
    <?php endforeach; ?>

  </div>
</main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
