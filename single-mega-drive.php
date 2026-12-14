<?php
/**
 * The template for displaying all Mega Drive single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package dekiru
 */

get_header();

get_template_part( 'template-parts/partial', 'game-single', array( 'platform' => 'mega-drive' ) );

get_footer();
