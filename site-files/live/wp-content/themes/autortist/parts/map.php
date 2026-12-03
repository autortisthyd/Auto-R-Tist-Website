<div class="map">
	<iframe src="<?php echo esc_url( 'https://www.google.com/maps?output=embed&q=' . rawurlencode( AT_SITE['name'] . ', ' . at_address_text() ) ); ?>" width="600" height="380" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="<?php at_a( 'Autortist (Auto-R-tist) location on Google Maps' ); ?>"></iframe>
	<a class="btn btn-secondary" href="<?php echo esc_url( at_directions_url() ); ?>" target="_blank" rel="noopener"><?php echo at_icon( 'pin' ); // phpcs:ignore ?><span>Get Directions</span></a>
</div>
