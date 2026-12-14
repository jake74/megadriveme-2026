<?php
/**
 * The main template file – the news listing (posts page, e.g. /updates/)
 *
 * Same layout as search and the archives: heading with a grey total, then the
 * posts as a list with a small image, date, title and excerpt.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dekiru
 */

get_header();

global $wp_query;
$total = (int) $wp_query->found_posts;
$title = is_home() && get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'News', 'dekiru' );
?>

<main id="main" class="site-main">
  <div class="cabinet-content search-content news-content">

    <div class="search-header">
      <h1 class="section-title">
        <?php echo esc_html( $title ); ?>
        <?php if ( $total ) : ?>
          <span class="search-group-count"><?php echo esc_html( $total ); ?></span>
        <?php endif; ?>
      </h1>
    </div>

    <?php if ( have_posts() ) : ?>

      <ul class="news-list">
        <?php while ( have_posts() ) : the_post(); ?>
          <li class="news-item">
            <a class="news-item-image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
              <?php
                if ( has_post_thumbnail() ) {
                  the_post_thumbnail( 'medium_large', array( 'alt' => '' ) );
                }
              ?>
            </a>
            <div class="news-item-text">
              <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd.m.Y' ) ); ?></time>
              <h2 class="news-item-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
              <div class="news-item-excerpt"><?php the_excerpt(); ?></div>
            </div>
          </li>
        <?php endwhile; ?>
      </ul>

      <?php
        the_posts_navigation( array(
          'prev_text' => esc_html__( 'Older news', 'dekiru' ),
          'next_text' => esc_html__( 'Newer news', 'dekiru' ),
        ) );
      ?>

    <?php else : ?>

      <p class="search-none"><?php esc_html_e( 'No news yet.', 'dekiru' ); ?></p>

    <?php endif; ?>

  </div>
</main>

<?php get_template_part( 'template-parts/showcase', null, array( 'post_type' => '' ) ); ?>

<?php
get_footer();
