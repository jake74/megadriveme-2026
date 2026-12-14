<?php
/**
 * Field helpers for the Mega Drive, Mega CD and 32X game pages.
 *
 * The three field groups grew up separately, so some fields have different
 * names per platform (note / notes, 6btn / btn6, multi_tap / multi-tap …) and
 * Mega CD and 32X still hold older screenshot1–6 and youtube fields alongside
 * the newer repeaters. These helpers read the current name first and fall
 * back to the older ones, so existing content shows without migrating it.
 *
 * @package dekiru
 */

/**
 * Platform settings for each game post type.
 *
 * @param string $platform Post type.
 * @return array
 */
function mdme_game_platform( $platform ) {
	$platforms = array(
		'mega-drive' => array(
			'label'   => 'Mega Drive',
			'library' => 'Mega Drive library',
		),
		'mega-cd'    => array(
			'label'   => 'Mega CD',
			'library' => 'Mega CD library',
		),
		'32x'        => array(
			'label'   => 'Super 32X',
			'library' => 'Super 32X library',
		),
		'hardware'   => array(
			'label'   => 'Hardware',
			'library' => 'All hardware',
		),
	);

	return $platforms[ $platform ] ?? $platforms['mega-drive'];
}

/**
 * Returns the first non-empty value from a list of field names.
 *
 * @param string|array $names   Field name, or names in order of preference.
 * @param int|false    $post_id Post ID, defaults to the current post.
 * @return mixed Field value, or '' when none is set.
 */
function mdme_game_field( $names, $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	foreach ( (array) $names as $name ) {
		$value = get_field( $name, $post_id );

		// some older Mega CD values were saved as the string "null"
		if ( ! empty( $value ) && 'null' !== $value ) {
			return $value;
		}
	}

	return '';
}

/**
 * Genre code (for the icon class) and label.
 *
 * Mega Drive stores a code ("act"), 32X stores the whole label
 * ("ACT – Action") and Mega CD is free text, so all three are reduced
 * to the same three-letter code.
 *
 * @param int|false $post_id Post ID, defaults to the current post.
 * @return array|null array( 'code' => 'act', 'label' => 'Action' ), or null.
 */
function mdme_game_genre( $post_id = false ) {
	$raw = trim( wp_strip_all_tags( (string) mdme_game_field( 'genre', $post_id ) ) );

	if ( '' === $raw ) {
		return null;
	}

	$labels = array(
		'act' => 'Action',
		'adv' => 'Adventure',
		'edu' => 'Education',
		'pzl' => 'Puzzle',
		'rcg' => 'Racing',
		'rpg' => 'Role Playing Game',
		'stg' => "Shoot 'em up",
		'spt' => 'Sport',
		'slg' => 'Strategy',
		'tbl' => 'Recreational',
	);

	$code = strtolower( substr( preg_replace( '/[^a-z]/i', '', $raw ), 0, 3 ) );

	// 32X's choices use SHT for shoot 'em ups; the icon is STG.
	if ( 'sht' === $code ) {
		$code = 'stg';
	}

	if ( ! isset( $labels[ $code ] ) ) {
		return array(
			'code'  => '',
			'label' => $raw,
		);
	}

	return array(
		'code'  => $code,
		'label' => $labels[ $code ],
	);
}

/**
 * Screenshot attachment IDs: the screenshots repeater, else screenshot1–6.
 *
 * @param int|false $post_id Post ID, defaults to the current post.
 * @return int[]
 */
function mdme_game_screenshot_ids( $post_id = false ) {
	$ids = array();

	$rows = mdme_game_field( 'screenshots', $post_id );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$image = $row['screenshot'] ?? null;

			if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
				$ids[] = (int) $image['ID'];
			} elseif ( is_numeric( $image ) ) {
				$ids[] = (int) $image;
			}
		}
	}

	if ( $ids ) {
		return $ids;
	}

	for ( $i = 1; $i <= 6; $i++ ) {
		$image = mdme_game_field( 'screenshot' . $i, $post_id );

		if ( is_array( $image ) && ! empty( $image['ID'] ) ) {
			$ids[] = (int) $image['ID'];
		} elseif ( is_numeric( $image ) ) {
			$ids[] = (int) $image;
		}
	}

	return $ids;
}

/**
 * Video embed HTML: the videos repeater, else the older youtube field.
 *
 * The youtube field may hold a full URL or just a video ID.
 *
 * @param int|false $post_id Post ID, defaults to the current post.
 * @return string[]
 */
function mdme_game_videos( $post_id = false ) {
	$videos = array();

	$rows = mdme_game_field( 'videos', $post_id );
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			if ( ! empty( $row['video'] ) ) {
				$videos[] = $row['video'];
			}
		}
	}

	if ( $videos ) {
		return $videos;
	}

	$youtube = trim( wp_strip_all_tags( (string) mdme_game_field( 'youtube', $post_id ) ) );

	if ( '' !== $youtube ) {
		$url = preg_match( '#^https?://#i', $youtube ) ? $youtube : 'https://www.youtube.com/watch?v=' . rawurlencode( $youtube );
		$embed = wp_oembed_get( $url );

		if ( $embed ) {
			$videos[] = $embed;
		}
	}

	return $videos;
}

/**
 * YouTube video ID and title from a video's oEmbed HTML or URL.
 *
 * @param string $video oEmbed HTML (an iframe) or a YouTube URL.
 * @return array array( 'id' => …, 'title' => … ), or an empty array if it isn't YouTube.
 */
function mdme_youtube_video( $video ) {
	if ( ! preg_match( '#(?:youtube(?:-nocookie)?\.com/(?:embed/|watch\?v=|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})#', (string) $video, $m ) ) {
		return array();
	}
	$title = preg_match( '/title="([^"]*)"/', (string) $video, $t ) ? html_entity_decode( $t[1], ENT_QUOTES, 'UTF-8' ) : '';
	return array( 'id' => $m[1], 'title' => $title );
}

/**
 * The game's verdict, taken from its category.
 *
 * Only the review categories count; anything else (Blog, New Arrivals…)
 * is ignored. A game with no verdict category shows "Not yet reviewed".
 *
 * @param int|false $post_id Post ID, defaults to the current post.
 * @return array array( 'name' => …, 'slug' => …, 'url' => … )
 */
function mdme_game_verdict( $post_id = false ) {
	$verdicts = array( 'must_have', 'worth_a_play', 'fans_of_genre', 'language_barrier', 'do_not_touch', 'not_yet_reviewed' );

	foreach ( get_the_category( $post_id ? $post_id : null ) as $category ) {
		if ( in_array( $category->slug, $verdicts, true ) ) {
			return array(
				'name' => $category->name,
				'slug' => $category->slug,
				'url'  => get_category_link( $category ),
			);
		}
	}

	$fallback = get_category_by_slug( 'not_yet_reviewed' );

	return array(
		'name' => $fallback ? $fallback->name : 'Not yet reviewed',
		'slug' => 'not_yet_reviewed',
		'url'  => $fallback ? get_category_link( $fallback ) : '',
	);
}

/**
 * Formats a yen price as "¥5,800", leaving values that already carry a symbol.
 *
 * @param string $price Raw price field.
 * @return string
 */
function mdme_game_price( $price ) {
	$price = trim( wp_strip_all_tags( (string) $price ) );

	if ( '' === $price || false !== strpos( $price, '¥' ) || false !== strpos( $price, '円' ) ) {
		return $price;
	}

	return '¥' . $price;
}

/**
 * Where the overview was taken from: the "Overview Source" field (name `source`).
 *
 * Mega Drive stores a URL; Mega CD and 32X use a text field that normally holds
 * a URL too, but may hold a plain name. Returns ['url' => '', 'label' => ''],
 * plus 'article', 'licence' and 'licence_url' for Wikipedia, or an empty array
 * when there's no source.
 */
function mdme_game_source( $post_id = false ) {
	$source = trim( (string) mdme_game_field( 'source', $post_id ) );
	if ( '' === $source ) {
		return array();
	}

	if ( ! preg_match( '#^https?://#i', $source ) ) {
		return array( 'url' => '', 'label' => $source );
	}

	$host = strtolower( (string) wp_parse_url( $source, PHP_URL_HOST ) );
	if ( '' === $host ) {
		return array();
	}

	// old entries were saved as http://
	$url = preg_replace( '#^http://([a-z]+\.)?wikipedia\.org#i', 'https://$1wikipedia.org', $source );

	if ( false !== strpos( $host, 'wikipedia.org' ) ) {
		// Wikipedia text is CC BY-SA 4.0: credit the article and name the licence
		$path    = (string) wp_parse_url( $url, PHP_URL_PATH );
		$article = str_replace( '_', ' ', rawurldecode( preg_replace( '#^.*/wiki/#', '', $path ) ) );

		return array(
			'url'         => $url,
			'label'       => 'Wikipedia',
			'article'     => $article,
			'licence'     => 'CC BY-SA 4.0',
			'licence_url' => 'https://creativecommons.org/licenses/by-sa/4.0/',
		);
	}

	return array( 'url' => $url, 'label' => preg_replace( '/^www\./', '', $host ) );
}
