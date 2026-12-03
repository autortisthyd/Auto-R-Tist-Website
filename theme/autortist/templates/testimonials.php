<?php
/*
 * Testimonials = customer videos, two ways (newest first, uploads before links):
 * 1. Uploaded videos: while editing this page, Add Media > upload an MP4
 *    (or set "Uploaded to" = Testimonials). The caption ("Ravi, Kia Seltos,
 *    full-body PPF") is shown under the video.
 * 2. YouTube links: paste them into the page content, one per line, with an
 *    optional caption after the link: https://youtu.be/abc123 | Ravi, Kia Seltos
 *    Shorts, watch, embed, live and youtu.be links all work.
 * Grouped: landscape videos (16:9 cards, 3 across) then reels (9:16 cards,
 * 4 across), the name and service under each card; the player shows
 * portrait uploads and YouTube Shorts at 9:16, the rest at 16:9. Tapping a card pops
 * open the player (site.js), which plays the videos one after another;
 * YouTube loads only then. Without JS a card links to the video. Google
 * reviews follow (parts/reviews.php).
 */
$videos = at_testimonials( get_the_ID() ); // also WP Admin > Autortist > Testimonials
$split = function ( $cap ) { return array_map( 'trim', explode( ',', $cap, 2 ) ); }; // "Ravi, Kia Seltos PPF" -> name + detail
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'What Our Customers Say' ); ?></h1>
		<p class="answer"><?php at_e( 'Car owners from across Hyderabad on their PPF, coating, sun film and detailing at Autortist (Auto-R-tist), in their own words.' ); ?></p>
		<?php if ( ! empty( AT_SITE['social']['youtube'] ) ) : // the studio's channel ?>
			<div class="btn-row"><a class="btn btn-secondary" href="<?php echo esc_url( AT_SITE['social']['youtube'] ); ?>" target="_blank" rel="noopener"><?php echo at_icon( 'yt' ); // phpcs:ignore ?><span><?php at_e( 'Watch more on YouTube' ); ?></span></a></div>
		<?php endif; ?>
	</div>
</section>

<?php
if ( $videos ) :
	// Two clear groups, each with its own card shape: landscape videos, then phone reels.
	$groups = array(
		array( at_t( 'Customer videos' ), at_t( 'Owners walk us round their car after the job.' ), array_filter( $videos, function ( $v ) { return ! $v['tall']; } ) ),
		array( at_t( 'Reels' ), at_t( 'Short clips from the studio and from customers.' ), array_filter( $videos, function ( $v ) { return $v['tall']; } ) ),
	);
	?>
<section class="section tvids" aria-labelledby="tv-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="tv-h"><?php at_e( 'Hear it from our <em>customers</em>' ); ?></h2>
			<p><?php at_e( 'The videos play one after another as you scroll. Tap any video to watch it full screen with sound.' ); ?></p>
		</div>
		<?php foreach ( $groups as $g ) : ?>
			<?php list( $gh, $gp, $list ) = $g; ?>
			<?php if ( ! $list ) { continue; } ?>
			<div class="tv-group">
				<div class="tv-head">
					<h3><?php echo esc_html( $gh ); ?> <span><?php echo count( $list ); ?></span></h3>
					<p><?php echo esc_html( $gp ); ?></p>
				</div>
				<ul class="vgrid<?php echo $list && reset( $list )['tall'] ? ' vgrid-tall' : ' vgrid-wide'; ?>">
					<?php foreach ( $list as $v ) : ?>
						<li>
							<?php
							// A video card opens the player (site.js); without JS it is a link to the video.
							$is_yt = isset( $v['yt'] );
							$parts = $split( $v['cap'] );
							printf(
								'<a class="vcard%s" href="%s"%s data-cap="%s" aria-label="%s"%s>',
								$v['tall'] ? ' tall' : '',
								esc_url( $is_yt ? 'https://www.youtube.com/watch?v=' . $v['yt'] : $v['src'] ),
								$is_yt ? ' data-yt="' . esc_attr( $v['yt'] ) . '"' : ' data-src="' . esc_url( $v['src'] ) . '"',
								esc_attr( $v['cap'] ),
								esc_attr( 'Play video' . ( $v['cap'] ? ': ' . $v['cap'] : '' ) ),
								$is_yt ? ' target="_blank" rel="noopener"' : ''
							);
							if ( $is_yt ) {
								echo '<img src="https://i.ytimg.com/vi/' . esc_attr( $v['yt'] ) . '/hqdefault.jpg" width="480" height="360" loading="lazy" decoding="async" alt="' . esc_attr( $v['cap'] ? $v['cap'] : 'Autortist customer video' ) . '">';
							} else {
								echo '<video src="' . esc_url( $v['src'] ) . '#t=0.1" muted playsinline preload="metadata" tabindex="-1" aria-hidden="true"></video>'; // #t=0.1 = first frame on iOS
							}
							echo '<span class="vcard-play">' . at_icon( 'play' ) . '</span><span class="vcard-time" hidden></span>'; // phpcs:ignore
							echo '</a>';
							if ( $v['cap'] ) {
								// name + car and service, under the video
								echo '<p class="vcard-meta"><strong>' . esc_html( $parts[0] ) . '</strong>' . ( isset( $parts[1] ) && '' !== $parts[1] ? '<span>' . esc_html( $parts[1] ) . '</span>' : '' ) . '</p>';
							}
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endforeach; ?>
	</div>
</section>
	<dialog class="vplayer" aria-label="<?php at_a( 'Customer videos' ); ?>">
		<div class="vp-stage"></div>
		<div class="vp-bar">
			<p class="vp-cap"></p>
			<div class="vp-ctrl">
				<button type="button" class="vp-prev" aria-label="<?php at_a( 'Previous video' ); ?>"><?php echo at_icon( 'arrow' ); // phpcs:ignore ?></button>
				<span class="vp-count" aria-live="polite"></span>
				<button type="button" class="vp-next" aria-label="<?php at_a( 'Next video' ); ?>"><?php echo at_icon( 'arrow' ); // phpcs:ignore ?></button>
				<label class="vp-auto-l"><input type="checkbox" class="vp-auto" checked> Play next automatically</label>
			</div>
			<div class="vp-dots"></div>
		</div>
		<button type="button" class="vp-close" aria-label="<?php at_a( 'Close' ); ?>"><?php at_e( '&times;' ); ?></button>
	</dialog>
<?php endif; ?>
<?php
get_template_part( 'parts/reviews' );
at_cta_band( at_t( 'Want your car to be the next one?' ) );
at_faqs( 'testimonials' );
get_footer();
