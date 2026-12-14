<?php
/**
 * Search form.
 *
 * In the site header the field stays collapsed to an icon until the form is
 * hovered or the icon (the field's label) is clicked, then expands to fill
 * its grid cell. The submit button only replaces the icon once something has
 * been typed, so clicking the icon never sends an empty search. No JavaScript.
 *
 * @package dekiru
 */

$dekiru_search_id = wp_unique_id( 'search-field-' );
?>
<form role="search" method="get" class="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <label class="search-toggle" for="<?php echo esc_attr( $dekiru_search_id ); ?>">
    <span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'dekiru' ); ?></span>
  </label>
  <input type="search" class="search-field" id="<?php echo esc_attr( $dekiru_search_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search games', 'dekiru' ); ?>">
  <button type="submit" class="search-submit">
    <span class="screen-reader-text"><?php esc_html_e( 'Search', 'dekiru' ); ?></span>
  </button>
</form>
