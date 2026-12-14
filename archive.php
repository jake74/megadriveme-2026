<?php
/**
 * The template for displaying archive pages
 *
 * Categories (including the review verdicts), tags, dates, authors and the
 * Hardware listing. Results are grouped like search (games and hardware as
 * cover grids, news as a dated list); the platform libraries have their own
 * archive-<platform>.php templates.
 *
 * Category and tag archives include the game post types and every archive
 * shows all its results on one page – see inc/template-functions.php.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dekiru
 */

get_header();

global $wp_query;
$total = count( $wp_query->posts );
$description = get_the_archive_description();
?>

<main id="main" class="site-main">
  <div class="cabinet-content search-content archive-content">

    <div class="search-header">
      <h1 class="section-title">
        <?php echo wp_kses_post( get_the_archive_title() ); ?>
        <?php if ( $total ) : ?>
          <span class="search-group-count"><?php echo esc_html( $total ); ?></span>
        <?php endif; ?>
      </h1>
      <?php if ( $description ) : ?>
        <div class="archive-description"><?php echo wp_kses_post( $description ); ?></div>
      <?php endif; ?>
    </div>

    <?php if ( $total ) : ?>
      <?php get_template_part( 'template-parts/partial', 'results', array( 'posts' => $wp_query->posts ) ); ?>
    <?php else : ?>
      <p class="search-none"><?php esc_html_e( 'Nothing here yet.', 'dekiru' ); ?></p>
    <?php endif; ?>

  </div>
</main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
