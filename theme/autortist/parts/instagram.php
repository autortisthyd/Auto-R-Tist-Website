<?php
/**
 * "Our work on Instagram" (home and gallery). Instagram's own embeds hit a
 * login wall for this account, so the theme draws its own reel cards: each
 * link in AT_INSTA_POSTS whose cover image exists at
 * assets/img/reels/<shortcode>.webp (a 9:16 screenshot of the reel) becomes a
 * card that opens the reel on Instagram. Reels added in WP Admin may have no
 * cover: they get a play tile. No reels at all = a follow panel.
 */
$reels = array();
foreach ( (array) get_option( 'at_reels', array() ) as $r ) { // added in WP Admin > Autortist > Instagram reels
	$reels[] = array( $r[0], $r[1] ? wp_get_attachment_image_url( (int) $r[1], 'large' ) : '' ); // no cover = play tile
}
foreach ( AT_INSTA_POSTS as $u ) {
	if ( preg_match( '#/(?:reel|p)/([A-Za-z0-9_-]+)#', $u, $m ) && file_exists( get_theme_file_path( "assets/img/reels/{$m[1]}.webp" ) ) ) {
		$reels[] = array( $u, get_theme_file_uri( "assets/img/reels/{$m[1]}.webp" ) );
	}
}
$ig = AT_SITE['social']['instagram'];
?>
<section class="section" aria-labelledby="reels-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="reels-h"><?php at_e( 'Our work on <em>Instagram</em>' ); ?></h2>
			<p><?php at_e( 'Fresh jobs from the studio: PPF installs, coatings, sun film and detailing.' ); ?></p>
		</div>
		<?php if ( $reels ) : ?>
			<ul class="reel-cards">
				<?php foreach ( $reels as $r ) : ?>
					<li><a href="<?php echo esc_url( $r[0] ); ?>" target="_blank" rel="noopener" aria-label="<?php at_a( 'Watch this reel on Instagram' ); ?>">
						<?php if ( $r[1] ) : ?>
							<img src="<?php echo esc_url( $r[1] ); ?>" width="540" height="960" loading="lazy" decoding="async" alt="<?php at_a( 'Autortist Instagram reel cover' ); ?>">
						<?php else : ?>
							<span class="reel-ph"><?php echo at_icon( 'insta' ); // phpcs:ignore ?><span><?php at_e( 'Watch this reel on Instagram' ); ?></span></span>
						<?php endif; ?>
						<span class="reel-play"><?php echo at_icon( 'play' ); // phpcs:ignore ?></span>
					</a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<a class="ig-panel" href="<?php echo esc_url( $ig ); ?>" target="_blank" rel="noopener">
			<span class="ig-icon"><?php echo at_icon( 'insta' ); // phpcs:ignore ?></span>
			<span class="ig-text"><strong>@auto_r_tist</strong><span>Reels of every PPF, coating and sun-film job, straight from the studio floor.</span></span>
			<span class="btn btn-primary">Follow on Instagram</span>
		</a>
	</div>
</section>
