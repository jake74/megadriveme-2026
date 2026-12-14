<?php
/**
 * The template for displaying search results pages
 *
 * Results are grouped by platform (Mega Drive, Mega CD, 32X, Hardware),
 * then news posts and pages (template-parts/partial-results.php). The main
 * query is widened in inc/template-functions.php so all results arrive on
 * one page.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package dekiru
 */

get_header();

global $wp_query;
$total = count( $wp_query->posts );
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

    <?php if ( $total ) : ?>
      <?php get_template_part( 'template-parts/partial', 'results', array( 'posts' => $wp_query->posts ) ); ?>
    <?php else : ?>
      <p class="search-none"><?php esc_html_e( 'Nothing matched your search.', 'dekiru' ); ?></p>
    <?php endif; ?>

  </div>
</main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
