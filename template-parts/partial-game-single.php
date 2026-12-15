<?php
/**
 * Single game page, shared by Mega Drive, Mega CD and 32X.
 *
 * Called from single-<platform>.php with array( 'platform' => '<post type>' ).
 *
 * @package dekiru
 */

$platform = $args['platform'] ?? get_post_type();
$platform_info = mdme_game_platform( $platform );
$is_hardware = 'hardware' === $platform; // hardware items: no game fields, text lives in the post content

$jpn_title = mdme_game_field('japanese_title');
$aka = mdme_game_field('aka');
$catalog_no = mdme_game_field( array( 'catalog_no', 'catalog_no.' ) );
$publisher = mdme_game_field('publisher');
$developer = mdme_game_field('developer');
$memory = mdme_game_field('memory');
$discs = mdme_game_field('number_of_discs');
$price = mdme_game_field('price');

$release_date = get_the_date('d.m.Y');

$players = mdme_game_field('players');
$genre = mdme_game_genre();
$battery = mdme_game_field( array( 'battery', 'back_up_ram' ) );
$btn6 = mdme_game_field( array( '6btn', 'btn6' ) );
$multi_tap = mdme_game_field( array( 'multi_tap', 'multi-tap' ) );
$modem = mdme_game_field('modem');
$mouse = mdme_game_field('mouse');

$euro_title = mdme_game_field('euro');
$usa_title = mdme_game_field('usa');

$overview = mdme_game_field('overview');
$overview_source = $overview ? mdme_game_source() : array();
if ( ! $overview && $is_hardware && get_the_content() ) {
  $overview = apply_filters( 'the_content', get_the_content() );
}
$comment = mdme_game_field('comment');
$notes = mdme_game_field( array( 'note', 'notes' ) );

$videos = mdme_game_videos();
$screenshot_ids = mdme_game_screenshot_ids();

$verdict = mdme_game_verdict();

$prev_post = get_adjacent_post( false, '', true );
$next_post = get_adjacent_post( false, '', false );

// spec rows: label => value (only filled values are shown)
$specs = array(
  'Released'      => $release_date,
  'Publisher'     => $publisher,
  'Developer'     => $developer,
  'Catalogue no.' => $catalog_no,
  'Capacity'      => $memory,
  'Discs'         => $discs,
  'Price'         => $price ? mdme_game_price( $price ) : '',
);
$specs = array_filter( $specs );

// feature icons: class => tooltip
$features = array();
if ( $players ) {
  $features[ 'players ' . $players ] = str_replace( 'players-', '', $players ) . ( 'players-1' === $players ? ' player' : ' players' );
}
if ( $genre ) {
  $features[ 'genre ' . $genre['code'] ] = $genre['label'];
}
if ( $battery ) {
  $features['battery'] = 'Battery back-up';
}
if ( $btn6 ) {
  $features['btn6'] = '6-button pad compatible';
}
if ( $multi_tap ) {
  $features['multitap'] = 'Multi-tap compatible';
}
if ( $modem ) {
  $features['modem'] = 'Modem compatible';
}
if ( $mouse ) {
  $features['mouse'] = 'Mouse compatible';
}

// cover rotation
$rotate = ( wp_rand( 0, 40 ) / 10 ) - 1.5;
?>
<style>
  :root { --rotate: <?php echo esc_attr( $rotate ); ?>deg; }
</style>

<div class="game-detail-cover aside">
  <div class="cover-wrapper">
    <div class="game-case">
      <?php
        $cover = get_the_post_thumbnail(
          null,
          'full',
          array(
            'alt'   => the_title_attribute( array( 'echo' => false ) ),
            'id'    => 'cover-image',
            'class' => 'cover-image',
          )
        );

        // the Mega CD jewel case styles draw the spine on a <picture> wrapper
        if ( $cover && 'mega-cd' === $platform ) {
          $cover = '<picture>' . $cover . '</picture>';
        }

        echo $cover;
      ?>
    </div>
  </div>
</div>

<main id="primary" class="site-main">

  <div class="single-game">
    <header class="game-header">

      <div class="game-titles">
        <?php if ( $catalog_no ) : ?>
          <p class="game-catalog-no"><span class="screen-reader-text">Catalogue no. </span><?php echo esc_html( wp_strip_all_tags( $catalog_no ) ); ?></p>
        <?php endif; ?>
        <?php the_title( '<h1 class="game-title">', '</h1>' ); ?>
        <?php if ( $jpn_title ) : ?>
          <p class="japanese-title" lang="ja"><?php echo wp_kses_post( $jpn_title ); ?></p>
        <?php endif; ?>
        <?php if ( $aka ) : ?>
          <p class="aka">aka <?php echo wp_kses_post( $aka ); ?></p>
        <?php endif; ?>
      </div>

      <nav class="game-navigation" aria-label="<?php echo esc_attr( $platform_info['label'] ); ?> games">
        <?php
          get_template_part( 'template-parts/partial', 'game-adjacent', array( 'post' => $prev_post, 'direction' => 'prev', 'platform' => $platform ) );
        ?>
        <a class="game-nav-library" href="<?php echo esc_url( get_post_type_archive_link( $platform ) ); ?>" data-tip="<?php echo esc_attr( $platform_info['library'] ); ?>">
          <span class="screen-reader-text"><?php echo esc_html( $platform_info['library'] ); ?></span>
        </a>
        <?php
          get_template_part( 'template-parts/partial', 'game-adjacent', array( 'post' => $next_post, 'direction' => 'next', 'platform' => $platform ) );
        ?>
      </nav>

    </header>

    <div class="game-data-sheet">

      <section class="game-details">
        <h2 class="sub-title">Details</h2>

        <?php if ( $specs ) : ?>
          <dl class="game-specs">
            <?php foreach ( $specs as $label => $value ) : ?>
              <div class="game-spec">
                <dt><?php echo esc_html( $label ); ?></dt>
                <dd><?php echo wp_kses_post( $value ); ?></dd>
              </div>
            <?php endforeach; ?>
          </dl>
        <?php endif; ?>

        <?php if ( $euro_title || $usa_title ) : ?>
          <ul class="regions" aria-label="Also released as">
            <?php if ( $euro_title ) : ?>
              <li class="flag eu"><span class="screen-reader-text">Europe: </span><?php echo wp_kses_post( $euro_title ); ?></li>
            <?php endif; ?>
            <?php if ( $usa_title ) : ?>
              <li class="flag us"><span class="screen-reader-text">USA: </span><?php echo wp_kses_post( $usa_title ); ?></li>
            <?php endif; ?>
          </ul>
        <?php endif; ?>

        <?php if ( $features ) : ?>
          <ul class="icons">
            <?php foreach ( $features as $class => $tip ) : ?>
              <li class="<?php echo esc_attr( $class ); ?>" data-tip="<?php echo esc_attr( $tip ); ?>" tabindex="0"><span class="screen-reader-text"><?php echo esc_html( $tip ); ?></span></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </section>

      <section class="overview">
        <h2 class="sub-title">Overview</h2>
        <?php if ( $overview ) : ?>
          <?php echo wp_kses_post( $overview ); ?>
          <?php if ( $overview_source ) : ?>
            <?php if ( ! empty( $overview_source['licence'] ) ) : ?>
              <p class="overview-source">
                Text from the Wikipedia article
                <a href="<?php echo esc_url( $overview_source['url'] ); ?>" rel="noopener" target="_blank">“<?php echo esc_html( $overview_source['article'] ); ?>”</a>,
                licensed under
                <a href="<?php echo esc_url( $overview_source['licence_url'] ); ?>" rel="license noopener" target="_blank"><?php echo esc_html( $overview_source['licence'] ); ?></a>.
              </p>
            <?php else : ?>
            <p class="overview-source">Source:
              <?php if ( $overview_source['url'] ) : ?>
                <a href="<?php echo esc_url( $overview_source['url'] ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $overview_source['label'] ); ?></a>
              <?php else : ?>
                <?php echo esc_html( $overview_source['label'] ); ?>
              <?php endif; ?>
            </p>
            <?php endif; ?>
          <?php endif; ?>
        <?php else : ?>
          <p class="awaiting">Awaiting overview.</p>
        <?php endif; ?>
      </section>

      <?php if ( $comment || ! $is_hardware ) : ?>
        <section class="author-comment">
          <h2 class="sub-title">Comment</h2>
          <?php if ( $comment ) : ?>
            <?php echo wp_kses_post( $comment ); ?>
          <?php else : ?>
            <p class="awaiting">Awaiting author comments.</p>
          <?php endif; ?>
        </section>
      <?php endif; ?>

      <?php if ( $notes ) : ?>
        <section class="author-notes">
          <h2 class="sub-title">Notes</h2>
          <?php echo wp_kses_post( $notes ); ?>
        </section>
      <?php endif; ?>

      <?php if ( ! $is_hardware || 'not_yet_reviewed' !== $verdict['slug'] ) : ?>
      <section class="verdict">
        <h2 class="sub-title">Verdict</h2>
        <?php if ( $verdict['url'] ) : ?>
          <a class="verdict-badge <?php echo esc_attr( $verdict['slug'] ); ?>" href="<?php echo esc_url( $verdict['url'] ); ?>"><?php echo esc_html( $verdict['name'] ); ?></a>
        <?php else : ?>
          <span class="verdict-badge <?php echo esc_attr( $verdict['slug'] ); ?>"><?php echo esc_html( $verdict['name'] ); ?></span>
        <?php endif; ?>
      </section>
      <?php endif; ?>

    </div>

    <div class="game-media">
      <?php if ( $videos ) : ?>
        <section class="entry-video">
          <h2 class="sub-title">Video</h2>
          <?php foreach ( $videos as $v => $video ) :
            $yt = mdme_youtube_video( $video );
            if ( ! $yt ) : // not YouTube: keep WordPress's own embed ?>
              <div class="video-embed"><?php echo $video; // oEmbed HTML from WordPress ?></div>
              <?php continue;
            endif;
            $video_popover = 'video-' . get_the_ID() . '-' . $v;
            $video_label   = $yt['title'] ? $yt['title'] : get_the_title() . ' video';
          ?>
            <?php // the thumbnail opens a popover; js/scripts.js loads the player into it on open and removes it on close ?>
            <button type="button" class="video-thumb" popovertarget="<?php echo esc_attr( $video_popover ); ?>">
              <img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $yt['id'] . '/hqdefault.jpg' ); ?>" alt="" loading="lazy" width="480" height="360">
              <span class="screen-reader-text">Play video: <?php echo esc_html( $video_label ); ?></span>
            </button>
            <div class="lightbox lightbox-video" id="<?php echo esc_attr( $video_popover ); ?>" popover aria-label="<?php echo esc_attr( $video_label ); ?>" data-youtube="<?php echo esc_attr( $yt['id'] ); ?>" data-title="<?php echo esc_attr( $video_label ); ?>">
              <div class="lightbox-video-frame">
                <a class="lightbox-video-fallback" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $yt['id'] ); ?>">Watch on YouTube</a>
              </div>
              <button type="button" class="lightbox-close" popovertarget="<?php echo esc_attr( $video_popover ); ?>" popovertargetaction="hide"><span class="screen-reader-text">Close</span></button>
            </div>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>

      <?php if ( $screenshot_ids ) : ?>
        <section class="entry-screenshots">
          <h2 class="sub-title">Screenshots</h2>
          <?php
            // Lightbox: native popovers + a CSS scroll-snap carousel, no JavaScript (inc/lightbox.php).
            $shot_count  = count( $screenshot_ids );
            $shot_prefix = 'shot-' . get_the_ID();
          ?>
          <ul class="game-gallery">
            <?php foreach ( $screenshot_ids as $i => $screenshot_id ) : ?>
              <li>
                <button type="button" class="game-gallery-thumb" popovertarget="<?php echo esc_attr( mdme_lightbox_id( $shot_prefix, $i, $shot_count ) ); ?>">
                  <?php echo wp_get_attachment_image( $screenshot_id, 'screenshot', false, array( 'loading' => 'lazy' ) ); ?>
                  <span class="screen-reader-text">View screenshot <?php echo esc_html( ( $i + 1 ) . ' of ' . $shot_count ); ?></span>
                </button>
              </li>
            <?php endforeach; ?>
          </ul>

          <?php echo mdme_lightbox( $screenshot_ids, $shot_prefix, array( 'label' => 'Screenshots' ) ); // phpcs:ignore -- built from escaped parts ?>
        </section>
      <?php endif; ?>
    </div>
  </div>

</main>
