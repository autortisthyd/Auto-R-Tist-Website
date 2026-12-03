<?php
/*
 * Privacy policy (CONTENT_SPEC 7). Drafted from a standard outline; the
 * client should have it reviewed. Not legal advice.
 */
get_header();
at_breadcrumbs();
?>
<article class="section prose">
	<div class="wrap narrow">
		<h1><?php at_e( 'Privacy Policy' ); ?></h1>
		<p class="answer"><?php at_e( 'Autortist (Auto-R-tist) collects only the details you choose to send us, uses them to answer your enquiry, and does not sell them.' ); ?></p>

		<h2><?php at_e( 'What we collect' ); ?></h2>
		<p><?php at_e( 'When you use the enquiry form we receive your name, phone number, car model, the service you are interested in and any note you add. When you message or call us, we receive your number and what you send.' ); ?></p>

		<h2><?php at_e( 'Why we collect it' ); ?></h2>
		<p><?php at_e( 'To reply to your enquiry, give you a quote, book your car in and contact you about work on your car.' ); ?></p>

		<h2><?php at_e( 'Where it goes' ); ?></h2>
		<ul>
			<li><?php at_e( '<strong>WhatsApp (Meta):</strong> form enquiries are delivered to our WhatsApp through the BeepMate service, and chats you start with us run on WhatsApp.' ); ?></li>
			<li><?php at_e( '<strong>Our website (hosting):</strong> a copy of each form enquiry is stored in our website\'s admin area.' ); ?></li>
			<li><?php at_e( '<strong>Google:</strong> the map on our pages is provided by Google Maps, and we use Google Search Console and Site Kit to see how people find the site.' ); ?></li>
			<li><?php at_e( '<strong>Instagram:</strong> if you tap a reel, Instagram loads it.' ); ?></li>
		</ul>
		<p><?php at_e( 'Each of these services handles data under its own privacy policy.' ); ?></p>

		<h2><?php at_e( 'Cookies' ); ?></h2>
		<p><?php at_e( 'Our site uses only the cookies needed for it to work and those set by the services above when you use them.' ); ?></p>

		<h2><?php at_e( 'How long we keep it' ); ?></h2>
		<p><?php at_e( 'We keep enquiry details only as long as we need them to deal with your enquiry and any work on your car, and then delete them.' ); ?></p>

		<h2><?php at_e( 'Your rights' ); ?></h2>
		<p><?php at_e( 'You can ask us what we hold about you, ask us to correct it, or ask us to delete it.' ); ?></p>

		<h2><?php at_e( 'Contact' ); ?></h2>
		<p>Email <a href="mailto:<?php echo esc_attr( AT_SITE['email'] ); ?>"><?php echo esc_html( AT_SITE['email'] ); ?></a> or call <a href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo esc_html( AT_SITE['phone'] ); ?></a>. Postal address: <?php echo esc_html( AT_SITE['name'] . ', ' . at_address_text() ); ?>.</p>
	</div>
</article>
<?php
get_footer();
