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
        <?php else : ?>
          <p class="awaiting">Awaiting overview.</p>
        <?php endif; ?>
      </section>

      <section class="author-comment">
        <h2 class="sub-title">Comment</h2>
        <?php if ( $comment ) : ?>
          <?php echo wp_kses_post( $comment ); ?>
        <?php else : ?>
          <p class="awaiting">Awaiting author comments.</p>
        <?php endif; ?>
      </section>

      <?php if ( $notes ) : ?>
        <section class="author-notes">
          <h2 class="sub-title">Notes</h2>
          <?php echo wp_kses_post( $notes ); ?>
        </section>
      <?php endif; ?>

      <section class="verdict">
        <h2 class="sub-title">Verdict</h2>
        <?php if ( $verdict['url'] ) : ?>
          <a class="verdict-badge <?php echo esc_attr( $verdict['slug'] ); ?>" href="<?php echo esc_url( $verdict['url'] ); ?>"><?php echo esc_html( $verdict['name'] ); ?></a>
        <?php else : ?>
          <span class="verdict-badge <?php echo esc_attr( $verdict['slug'] ); ?>"><?php echo esc_html( $verdict['name'] ); ?></span>
        <?php endif; ?>
      </section>

    </div>

    <div class="game-media">
      <?php if ( $videos ) : ?>
        <section class="entry-video">
          <h2 class="sub-title">Video</h2>
          <?php foreach ( $videos as $video ) : ?>
            <div class="video-embed"><?php echo $video; // oEmbed HTML from WordPress ?></div>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>

      <?php if ( $screenshot_ids ) : ?>
        <section class="entry-screenshots">
          <h2 class="sub-title">Screenshots</h2>
          <?php
            // Lightbox: native popovers + a CSS scroll-snap carousel, no JavaScript.
            // Each thumbnail opens its own popover (slides start at that screenshot);
            // the browser handles Esc, click-outside and focus.
            $shot_count = count( $screenshot_ids );
            $shot_id = static function ( $i ) use ( $shot_count ) {
              return 'shot-' . get_the_ID() . '-' . ( ( $i + $shot_count ) % $shot_count );
            };
          ?>
          <ul class="game-gallery">
            <?php foreach ( $screenshot_ids as $i => $screenshot_id ) : ?>
              <li>
                <button type="button" class="game-gallery-thumb" popovertarget="<?php echo esc_attr( $shot_id( $i ) ); ?>">
                  <?php echo wp_get_attachment_image( $screenshot_id, 'screenshot', false, array( 'loading' => 'lazy' ) ); ?>
                  <span class="screen-reader-text">View screenshot <?php echo esc_html( ( $i + 1 ) . ' of ' . $shot_count ); ?></span>
                </button>
              </li>
            <?php endforeach; ?>
          </ul>

          <?php foreach ( $screenshot_ids as $i => $screenshot_id ) : ?>
            <div class="lightbox" id="<?php echo esc_attr( $shot_id( $i ) ); ?>" popover aria-label="Screenshots">
              <?php // a scroll-snap carousel that starts at this screenshot; swipe, scroll or use the arrow keys ?>
              <ul class="lightbox-track" tabindex="0" autofocus>
                <?php for ( $k = 0; $k < $shot_count; $k++ ) :
                  $j = ( $i + $k ) % $shot_count;
                ?>
                  <li class="lightbox-slide">
                    <?php echo wp_get_attachment_image( $screenshot_ids[ $j ], 'full', false, array( 'loading' => 'lazy', 'class' => 'lightbox-image' ) ); ?>
                    <?php if ( $shot_count > 1 ) : ?>
                      <span class="lightbox-count"><?php echo esc_html( ( $j + 1 ) . ' / ' . $shot_count ); ?></span>
                    <?php endif; ?>
                  </li>
                <?php endfor; ?>
              </ul>
              <button type="button" class="lightbox-close" popovertarget="<?php echo esc_attr( $shot_id( $i ) ); ?>" popovertargetaction="hide"><span class="screen-reader-text">Close</span></button>
            </div>
          <?php endforeach; ?>
        </section>
      <?php endif; ?>
    </div>
  </div>

</main>
