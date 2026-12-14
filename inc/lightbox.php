<?php
/**
 * The no-JavaScript lightbox: native popovers plus a CSS scroll-snap carousel.
 *
 * Used for the game screenshots and for [gallery] shortcodes in posts.
 * Each thumbnail is a button that opens its own popover, whose slides start at
 * that image; the browser handles Esc, click-outside and focus.
 * Styles: sass/layout/_lightbox.scss
 *
 * @package dekiru
 */

/**
 * The popover id for image $i of a set (wraps round, so the index can be any integer).
 *
 * @param string $prefix Unique per set on the page.
 * @param int    $i      Image index.
 * @param int    $count  Images in the set.
 * @return string
 */
function mdme_lightbox_id( $prefix, $i, $count ) {
	return $prefix . '-' . ( ( $i % $count + $count ) % $count );
}

/**
 * Popover markup for a set of images: one popover per image.
 *
 * @param int[]  $ids    Attachment IDs, in order.
 * @param string $prefix Unique per set on the page (see mdme_lightbox_id()).
 * @param array  $args   label (aria-label), size (image size), class (extra class on each popover).
 * @return string
 */
function mdme_lightbox( $ids, $prefix, $args = array() ) {
	$args  = wp_parse_args( $args, array(
		'label' => 'Images',
		'size'  => 'full',
		'class' => '',
	) );
	$ids   = array_values( array_map( 'intval', $ids ) );
	$count = count( $ids );
	if ( ! $count ) {
		return '';
	}

	$html = '';
	foreach ( $ids as $i => $unused ) {
		$popover_id = mdme_lightbox_id( $prefix, $i, $count );

		$html .= '<div class="' . esc_attr( trim( 'lightbox ' . $args['class'] ) ) . '" id="' . esc_attr( $popover_id ) . '" popover aria-label="' . esc_attr( $args['label'] ) . '">';
		// a scroll-snap carousel that starts at this image; swipe, scroll or use the arrow keys
		$html .= '<ul class="lightbox-track" tabindex="0" autofocus>';
		for ( $k = 0; $k < $count; $k++ ) {
			$j     = ( $i + $k ) % $count;
			$html .= '<li class="lightbox-slide">';
			$html .= wp_get_attachment_image( $ids[ $j ], $args['size'], false, array( 'loading' => 'lazy', 'class' => 'lightbox-image' ) );
			if ( $count > 1 ) {
				$html .= '<span class="lightbox-count">' . esc_html( ( $j + 1 ) . ' / ' . $count ) . '</span>';
			}
			$html .= '</li>';
		}
		$html .= '</ul>';
		$html .= '<button type="button" class="lightbox-close" popovertarget="' . esc_attr( $popover_id ) . '" popovertargetaction="hide"><span class="screen-reader-text">Close</span></button>';
		$html .= '</div>';
	}

	return $html;
}

/**
 * [gallery] in posts: thumbnails open the lightbox instead of linking to the
 * bare image file (WordPress now redirects attachment pages to the file).
 *
 * Keeps WordPress's gallery classes, so the grid in _article.scss still applies.
 * Galleries set to link nowhere (link="none") are left to WordPress.
 */
function mdme_post_gallery( $output, $attr, $instance ) {
	if ( is_admin() || is_feed() ) {
		return $output;
	}

	$post = get_post();
	$atts = shortcode_atts( array(
		'order'   => 'ASC',
		'orderby' => 'menu_order ID',
		'id'      => $post ? $post->ID : 0,
		'size'    => 'thumbnail',
		'include' => '',
		'exclude' => '',
		'link'    => '',
	), $attr, 'gallery' );

	if ( 'none' === $atts['link'] ) {
		return $output;
	}

	if ( ! empty( $attr['ids'] ) ) {
		$atts['include'] = $attr['ids'];
		if ( empty( $attr['orderby'] ) ) {
			$atts['orderby'] = 'post__in';
		}
	}

	$query = array(
		'post_status'    => 'inherit',
		'post_type'      => 'attachment',
		'post_mime_type' => 'image',
		'order'          => $atts['order'],
		'orderby'        => $atts['orderby'],
		'fields'         => 'ids',
		'posts_per_page' => -1,
	);
	if ( $atts['include'] ) {
		$query['include'] = $atts['include'];
	} else {
		$query['post_parent'] = (int) $atts['id'];
		if ( $atts['exclude'] ) {
			$query['exclude'] = $atts['exclude'];
		}
	}
	$ids = get_posts( $query );
	if ( ! $ids ) {
		return $output;
	}

	$prefix = 'gallery-' . (int) $atts['id'] . '-' . $instance;
	$count  = count( $ids );

	$html = '<div id="' . esc_attr( $prefix ) . '" class="gallery galleryid-' . (int) $atts['id'] . ' gallery-size-' . sanitize_html_class( $atts['size'] ) . '">';
	foreach ( $ids as $i => $id ) {
		$html .= '<figure class="gallery-item"><div class="gallery-icon">';
		$html .= '<button type="button" class="gallery-thumb" popovertarget="' . esc_attr( mdme_lightbox_id( $prefix, $i, $count ) ) . '">';
		$html .= wp_get_attachment_image( $id, $atts['size'], false, array( 'loading' => 'lazy' ) );
		$html .= '<span class="screen-reader-text">' . esc_html( 'View image ' . ( $i + 1 ) . ' of ' . $count ) . '</span>';
		$html .= '</button></div></figure>';
	}
	$html .= '</div>';

	return $html . mdme_lightbox( $ids, $prefix, array(
		'label' => 'Gallery',
		'size'  => 'large',
		'class' => 'lightbox-photos',
	) );
}
add_filter( 'post_gallery', 'mdme_post_gallery', 10, 3 );
