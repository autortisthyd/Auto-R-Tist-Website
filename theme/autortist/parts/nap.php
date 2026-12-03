<ul class="nap-list">
	<li><?php echo at_icon( 'pin' ); // phpcs:ignore ?><span><strong><?php echo esc_html( AT_SITE['name'] ); ?></strong><br><?php echo esc_html( at_address_text() ); ?></span></li>
	<li><?php echo at_icon( 'phone' ); // phpcs:ignore ?><a href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo esc_html( AT_SITE['phone'] ); ?></a></li>
	<li><?php echo at_icon( 'mail' ); // phpcs:ignore ?><a href="mailto:<?php echo esc_attr( AT_SITE['email'] ); ?>"><?php echo esc_html( AT_SITE['email'] ); ?></a></li>
	<?php if ( AT_SITE['hoursText'] ) : ?>
		<li><span class="label">Hours</span><span><?php echo esc_html( AT_SITE['hoursText'] ); ?></span></li>
	<?php endif; ?>
</ul>
