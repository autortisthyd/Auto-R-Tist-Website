<?php
/**
 * "What customers say on Google": drawn by the theme from the reviews the
 * Trustindex plugin keeps in sync (at_reviews()). Left: heading, rating,
 * dots; right: one review card at a time over two offset squares. The
 * cards are a native scroll-snap row (swipe works, and without JS
 * every review is still reachable); site.js adds the dots and a slow
 * autoplay. Without synced reviews: a plain link out to Google.
 */
$rv = at_reviews();
$g  = '<svg class="g-mark" viewBox="0 0 48 48" aria-hidden="true" focusable="false"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>';
$star = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="#FBBC04" d="m12 17.3-6.2 3.7 1.6-7L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-5.4 4.7 1.6 7L12 17.3Z"/></svg>';
?>
<section class="section reviews" aria-labelledby="rev-h">
	<div class="wrap">
		<?php if ( $rv && $rv['all'] ) : ?>
			<div class="rev-split">
				<div class="rev-intro">
					<h2 id="rev-h"><?php at_e( 'What customers say on <em>Google</em>' ); ?></h2>
					<p><?php at_e( 'Real reviews from car owners who trust Autortist (Auto-R-tist), the best car detailing studio in Hyderabad, with their PPF, coating, sun film and detailing.' ); ?></p>
					<p class="rev-score"><?php echo $g; // phpcs:ignore ?><strong><?php echo esc_html( number_format( $rv['avg'], 1 ) ); ?></strong><span class="g-stars" role="img" aria-label="<?php echo esc_attr( number_format( $rv['avg'], 1 ) ); ?> out of 5 stars"><?php echo str_repeat( $star, 5 ); // phpcs:ignore ?></span><span><?php echo esc_html( $rv['label'] ); ?> · <?php echo (int) $rv['count']; ?> reviews</span></p>
					<div class="rev-dots" hidden></div>
					<div class="btn-row">
						<a class="btn btn-ink" href="<?php echo esc_url( $rv['read'] ); ?>" target="_blank" rel="noopener"><?php at_e( 'Read on Google' ); ?></a>
						<a class="btn btn-secondary" href="<?php echo esc_url( $rv['write'] ); ?>" target="_blank" rel="noopener"><?php at_e( 'Write a review' ); ?></a>
					</div>
				</div>
				<div class="rev-stage">
					<span class="rev-sq rev-sq-a" aria-hidden="true"></span>
					<span class="rev-sq rev-sq-b" aria-hidden="true"></span>
					<ul class="rev-track" aria-label="<?php at_a( 'Google reviews' ); ?>" tabindex="0">
						<?php foreach ( $rv['all'] as $i => $q ) : ?>
							<li class="rev-card">
								<span class="g-stars" role="img" aria-label="<?php echo (int) $q['rating']; ?> out of 5 stars"><?php echo str_repeat( $star, (int) $q['rating'] ); // phpcs:ignore ?></span>
								<blockquote><p><?php echo esc_html( $q['text'] ); ?></p></blockquote>
								<div class="rev-who">
									<span class="rev-av" aria-hidden="true" style="--h:<?php echo (int) ( crc32( $q['user'] ) % 360 ); ?>"><?php echo esc_html( mb_strtoupper( mb_substr( $q['user'], 0, 1 ) ) ); ?></span>
									<span><strong><?php echo esc_html( $q['user'] ); ?></strong><span>Google review · <?php echo esc_html( $q['when'] ); ?></span></span>
									<?php echo $g; // phpcs:ignore ?>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php else : ?>
			<div class="section-head">
				<h2 id="rev-h"><?php at_e( 'What customers say on <em>Google</em>' ); ?></h2>
			</div>
			<div class="rev-cta">
				<p><?php at_e( 'Our reviews live on Google, written by the car owners we work for. Read them before you book, and leave one after your visit.' ); ?></p>
				<div class="btn-row">
					<a class="btn btn-ink" href="<?php echo esc_url( at_google_url() ); ?>" target="_blank" rel="noopener"><?php at_e( 'Read our Google reviews' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>
