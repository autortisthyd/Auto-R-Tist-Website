<?php
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'Contact Autortist (Auto-R-tist)' ); ?></h1>
		<p class="answer">Call or WhatsApp Autortist (Auto-R-tist) on <a href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo esc_html( AT_SITE['phone'] ); ?></a>, or fill in the form and we will call you back.</p>
	</div>
</section>

<section class="section">
	<div class="wrap contact-grid">
		<div>
			<h2><?php at_e( 'Map and directions' ); ?></h2>
			<?php get_template_part( 'parts/nap' ); ?>
			<div class="btn-row">
				<?php at_whatsapp_button( 'btn btn-ink' ); ?>
				<a class="btn btn-secondary" href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo at_icon( 'phone' ); // phpcs:ignore ?><span>Call us</span></a>
			</div>
			<?php get_template_part( 'parts/map' ); ?>
		</div>
		<div class="form-panel" id="quote">
			<h2 class="h3"><?php at_e( 'Request a callback' ); ?></h2>
			<?php at_enquiry_form(); ?>
		</div>
	</div>
</section>

<?php
at_faqs( 'contact' );
get_footer();
