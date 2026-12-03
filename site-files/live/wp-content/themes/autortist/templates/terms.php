<?php
/*
 * Terms and Conditions (page 1944, draft). Drafted from a standard outline for
 * a car detailing studio, with no prices, deposits or durations the client has
 * not confirmed. The client should have it reviewed before publishing.
 * Not legal advice.
 */
get_header();
at_breadcrumbs();
?>
<article class="section prose">
	<div class="wrap narrow">
		<h1><?php at_e( 'Terms and Conditions' ); ?></h1>
		<p class="answer"><?php at_e( 'These terms apply when you book a service with Autortist (Auto-R-tist), Osman Nagar, Kollur, Hyderabad. By booking with us, or leaving your car with us, you agree to them.' ); ?></p>

		<h2><?php at_e( 'Quotes' ); ?></h2>
		<p><?php at_e( 'Quotes are based on your car model, its condition and the service you ask for. We confirm the final price after we inspect the car. If we find something that changes the work, such as deep scratches, earlier repaint or damaged trim, we tell you and agree any change with you before we do it.' ); ?></p>

		<h2><?php at_e( 'Bookings and payment' ); ?></h2>
		<ul>
			<li><?php at_e( 'A booking is confirmed once we agree the service, the price and the date with you.' ); ?></li>
			<li><?php at_e( 'We tell you at booking if an advance payment is needed and how much.' ); ?></li>
			<li><?php at_e( 'The balance is paid when the work is finished, before the car is handed back.' ); ?></li>
		</ul>

		<h2><?php at_e( 'Rescheduling and cancellation' ); ?></h2>
		<p><?php at_e( 'If you need to change or cancel a booking, please tell us as early as you can by phone or WhatsApp. If an advance has been paid, we agree with you whether it moves to a new date or is refunded.' ); ?></p>

		<h2><?php at_e( 'Before the work starts' ); ?></h2>
		<ul>
			<li><?php at_e( 'We inspect the car with you and note existing scratches, chips, dents, faded or repainted panels and any other damage.' ); ?></li>
			<li><?php at_e( 'Please remove valuables and personal belongings. We are not responsible for items left in the car.' ); ?></li>
			<li><?php at_e( 'Tell us about any earlier repaint, wraps, film or coating, and any warning lights or mechanical issues.' ); ?></li>
		</ul>

		<h2><?php at_e( 'What detailing can and cannot do' ); ?></h2>
		<p><?php at_e( 'Paint correction removes swirls and light scratches in the clear coat, but scratches that have gone through it may only be reduced. Film and coatings protect the surface as it is, so marks under them stay visible. Results depend on the age and condition of the paint, glass and interior, and we explain what to expect before we start.' ); ?></p>

		<h2><?php at_e( 'Sun film' ); ?></h2>
		<p><?php at_e( 'We recommend films that keep within the visible-light limits for car glass in India and show you the rating before fitting. If you ask for a darker film than the limits allow, you are responsible for its use on the road.' ); ?></p>

		<h2><?php at_e( 'Warranty' ); ?></h2>
		<ul>
			<li><?php at_e( 'Paint protection film, sun film and coatings carry the warranty of the brand and product you choose. We give you the terms for your product with your quote and at handover.' ); ?></li>
			<li><?php at_e( 'A warranty usually does not cover accident damage, misuse, harsh chemicals, automatic brush washes, repairs or repaints by others, or not following the aftercare instructions.' ); ?></li>
			<li><?php at_e( 'To make a warranty claim, contact us with your car details and photos of the problem.' ); ?></li>
		</ul>

		<h2><?php at_e( 'Aftercare' ); ?></h2>
		<p><?php at_e( 'Some products need time to settle or cure. Please follow the aftercare we give you at handover, such as not washing the car or rolling the windows down for a set time.' ); ?></p>

		<h2><?php at_e( 'Collection' ); ?></h2>
		<p><?php at_e( 'We let you know when your car is ready. Please collect it on the agreed day. If a car is not collected after we have tried to reach you, we may need to agree a charge for keeping it.' ); ?></p>

		<h2><?php at_e( 'Photos of your car' ); ?></h2>
		<p><?php at_e( 'We may photograph or film your car while we work, to record its condition and to show our work on our website and social media. We never show your number plate or personal details. Tell us if you would rather we did not share photos of your car.' ); ?></p>

		<h2><?php at_e( 'Our responsibility' ); ?></h2>
		<p><?php at_e( 'We take care with every car in our studio. If something goes wrong because of our work, tell us before you leave or as soon as you notice it, and we will inspect it and put it right where we are responsible. We are not responsible for existing damage noted at inspection, or for faults unrelated to our work.' ); ?></p>

		<h2><?php at_e( 'Law' ); ?></h2>
		<p><?php at_e( 'These terms are governed by the laws of India, and any dispute is subject to the courts of Hyderabad, Telangana.' ); ?></p>

		<h2><?php at_e( 'Contact' ); ?></h2>
		<p>Questions about these terms: email <a href="mailto:<?php echo esc_attr( AT_SITE['email'] ); ?>"><?php echo esc_html( AT_SITE['email'] ); ?></a>, call <a href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo esc_html( AT_SITE['phone'] ); ?></a> or visit <?php echo esc_html( AT_SITE['name'] . ', ' . at_address_text() ); ?>. See also our <a href="<?php echo esc_url( at_url( 'privacy' ) ); ?>">Privacy Policy</a>.</p>
	</div>
</article>
<?php
get_footer();
