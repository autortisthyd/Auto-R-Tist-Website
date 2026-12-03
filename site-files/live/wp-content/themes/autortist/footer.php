</main>
<footer class="site-footer">
	<div class="wrap foot-top">
		<div class="foot-brand">
			<?php list( $lu, $lw, $lh ) = at_media( 'logo_footer', 'assets/img/logo-full-cream.webp', 1176, 694 ); ?><img class="foot-logo" src="<?php echo esc_url( $lu ); ?>" width="<?php echo (int) $lw; ?>" height="<?php echo (int) $lh; ?>" loading="lazy" alt="<?php at_a( 'Autortist (Auto-R-tist). Detailing is art. We perfect it.' ); ?>">
			<p>Autortist (Auto-R-tist), the <a href="<?php echo esc_url( at_url( 'home' ) ); ?>">best car detailing studio in Hyderabad</a>, in Kollur near Gachibowli: PPF, sun film, ceramic and graphene coating, detailing, rat mesh, alloy painting and caliper painting.</p>
		</div>
		<div class="foot-actions">
			<div class="btn-row">
				<a class="btn btn-primary" href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo at_icon( 'phone' ); // phpcs:ignore ?><span>Call <?php echo esc_html( AT_SITE['phone'] ); ?></span></a>
				<?php at_whatsapp_button( 'btn btn-outline-light' ); ?>
			</div>
			<ul class="social">
				<?php
				$labels = array( 'instagram' => array( 'insta', 'Instagram' ), 'facebook' => array( 'fb', 'Facebook' ), 'x' => array( 'x', 'X (Twitter)' ), 'youtube' => array( 'yt', 'YouTube' ) );
				foreach ( AT_SITE['social'] as $k => $url ) {
					if ( $url ) {
						echo '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="Autortist (Auto-R-tist) on ' . esc_attr( $labels[ $k ][1] ) . '">' . at_icon( $labels[ $k ][0] ) . '</a></li>'; // phpcs:ignore
					}
				}
				?>
			</ul>
		</div>
	</div>
	<div class="wrap footer-grid">
		<nav aria-label="<?php at_a( 'Footer' ); ?>">
			<div class="foot-h"><?php at_e( 'Menu' ); ?></div>
			<ul class="foot-links">
				<li><a href="<?php echo esc_url( at_url( 'home' ) ); ?>">Home</a></li>
				<li><a href="<?php echo esc_url( at_url( 'services' ) ); ?>">Our Services</a></li>
				<li><a href="<?php echo esc_url( at_url( 'about' ) ); ?>">About Us</a></li>
				<li><a href="<?php echo esc_url( at_url( 'contact' ) ); ?>">Contact Us</a></li>
				<li><a href="<?php echo esc_url( at_url( 'gallery' ) ); ?>">Gallery</a></li>
				<?php if ( AT_PAGES['testimonials'] ) : ?>
					<li><a href="<?php echo esc_url( at_url( 'testimonials' ) ); ?>">Videos &amp; Reviews</a></li>
				<?php endif; ?>
				<?php if ( get_option( 'page_for_posts' ) && 'publish' === get_post_status( get_option( 'page_for_posts' ) ) ) : ?>
					<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>">Blogs</a></li>
				<?php endif; ?>
				<li><a href="<?php echo esc_url( at_url( 'privacy' ) ); ?>">Privacy Policy</a></li>
				<li><a href="<?php echo esc_url( at_url( 'terms' ) ); ?>">Terms and Conditions</a></li>
			</ul>
		</nav>
		<nav aria-label="<?php at_a( 'Services' ); ?>">
			<div class="foot-h"><?php at_e( 'Services' ); ?></div>
			<ul class="foot-links">
				<?php foreach ( AT_SERVICES as $sk => $s ) : ?>
					<li><a href="<?php echo esc_url( at_url( $sk ) ); ?>"><?php echo esc_html( $s['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<div>
			<div class="foot-h"><?php at_e( 'Visit or call' ); ?></div>
			<address class="nap">
				<strong><?php echo esc_html( AT_SITE['name'] ); ?></strong>
				<span><?php echo esc_html( at_address_text() ); ?></span>
				<a href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo esc_html( AT_SITE['phone'] ); ?></a>
				<a href="mailto:<?php echo esc_attr( AT_SITE['email'] ); ?>"><?php echo esc_html( AT_SITE['email'] ); ?></a>
				<a class="more" href="<?php echo esc_url( at_directions_url() ); ?>" target="_blank" rel="noopener">Get directions <?php echo at_icon( 'arrow' ); // phpcs:ignore ?></a>
			</address>
		</div>
		<div>
			<div class="foot-h"><?php at_e( 'Near the studio' ); ?></div>
			<ul class="areas">
				<?php
				// Each area links to its section on the Areas page (ids in templates/areas.php); anchor text says what we do there.
				$sec = array( 'Kollur' => 'kollur', 'Tellapur' => 'tellapur', 'Nallagandla' => 'tellapur', 'Gachibowli' => 'gachibowli', 'Financial District' => 'gachibowli', 'Kokapet' => 'kokapet', 'Narsingi' => 'kokapet', 'Manikonda' => 'kokapet', 'Patancheru' => 'west', 'Lingampally' => 'west', 'HITEC City' => 'west' );
				foreach ( array_merge( array( 'Kollur' ), AT_NEAR, AT_SITE['areasServed'] ) as $a ) :
					?>
					<li><?php if ( AT_PAGES['areas'] ) : ?><a href="<?php echo esc_url( at_url( 'areas' ) . ( isset( $sec[ $a ] ) ? '#' . $sec[ $a ] : '' ) ); ?>">Car detailing in <?php echo esc_html( $a ); ?></a><?php else : echo esc_html( $a ); endif; ?></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( AT_PAGES['areas'] ) : ?><a class="more" href="<?php echo esc_url( at_url( 'areas' ) ); ?>"><?php at_e( 'All areas we serve' ); ?> <?php echo at_icon( 'arrow' ); // phpcs:ignore ?></a><?php endif; ?>
		</div>
	</div>
	<div class="wrap foot-bottom">
		<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Autortist (Auto-R-tist), Kollur, Hyderabad.</p>
		<p><a href="<?php echo esc_url( at_url( 'privacy' ) ); ?>">Privacy Policy</a> · <a href="<?php echo esc_url( at_url( 'terms' ) ); ?>">Terms and Conditions</a></p>
	</div>
</footer>
<a class="wa-float" href="<?php echo esc_url( at_wa_link() ); ?>" target="_blank" rel="noopener" data-track="whatsapp" aria-label="<?php at_a( 'WhatsApp us' ); ?>"><?php echo at_icon( 'whatsapp' ); // phpcs:ignore ?></a>
<?php wp_footer(); ?>
</body>
</html>
