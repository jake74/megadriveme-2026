<?php
/**
 * The template for displaying single hardware items
 *
 * A cut-down game page: photo in the cover panel, previous / next through the
 * hardware list, release date and the item's own text as the overview.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package dekiru
 */

get_header();

get_template_part( 'template-parts/partial', 'game-single', array( 'platform' => 'hardware' ) );

get_footer();
