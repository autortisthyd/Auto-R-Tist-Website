<?php
/**
 * Nano Coating hub (client request 2026-11-09): the parent of ceramic and
 * graphene coating in the menu. Exterior (ceramic or graphene, with the
 * comparison table) and interior (seats, dashboard, trims) explained separately.
 * Text: AT_NANO in inc/content.php, editable in WP Admin > Autortist > Website text.
 */
$n = AT_NANO;
get_header();
at_breadcrumbs();
?>
<section class="svc-hero">
	<div class="wrap svc-hero-grid">
		<div>
			<h1><?php echo esc_html( $n['h1'] ); ?></h1>
			<p class="answer"><?php echo esc_html( $n['answer'] ); ?></p>
			<p class="where"><?php at_e( 'Looking for the best nano coating in Hyderabad?' ); ?> Nano coating for paint and interiors at our studio in Kollur, Hyderabad, near <?php echo esc_html( implode( ', ', array_slice( AT_NEAR, 0, -1 ) ) . ' and the ' . AT_NEAR[ count( AT_NEAR ) - 1 ] ); ?>, from Autortist (Auto-R-tist), the <a href="<?php echo esc_url( at_url( 'home' ) ); ?>">best car detailing studio in Hyderabad</a>.</p>
			<div class="btn-row">
				<a class="btn btn-primary" href="<?php echo esc_url( at_url( 'contact', 'quote' ) ); ?>"><?php at_e( 'Get free quote' ); ?></a>
				<?php at_whatsapp_button( 'btn btn-secondary' ); ?>
			</div>
		</div>
		<?php
		ob_start();
		at_photo( 'ceramic', $n['alt'], true );
		at_carousel( 'nano', ob_get_clean() );
		?>
	</div>
</section>

<section class="section" aria-labelledby="ext-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="ext-h"><?php echo esc_html( $n['ext_h'] ); ?></h2>
			<p><?php echo esc_html( $n['ext'] ); ?></p>
		</div>
		<?php at_service_cards( array( 'ceramic', 'graphene' ) ); ?>
	</div>
</section>

<section class="section alt">
	<div class="wrap narrow">
		<h2><?php echo esc_html( AT_COMPARE['ceramic-graphene']['h2'] ); ?></h2>
		<p class="answer"><?php echo esc_html( AT_COMPARE['ceramic-graphene']['lead'] ); ?></p>
		<?php get_template_part( 'parts/compare', null, array( 'table' => 'ceramic-graphene' ) ); ?>
	</div>
</section>

<section class="section" aria-labelledby="int-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="int-h"><?php echo esc_html( $n['int_h'] ); ?></h2>
			<p><?php echo esc_html( $n['int'] ); ?></p>
		</div>
		<ul class="statements">
			<?php foreach ( $n['surfaces'] as $s ) : ?>
				<li class="reveal"><h3><?php echo esc_html( $s[0] ); ?></h3><p><?php echo esc_html( $s[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php
at_cta_band( at_t( 'Coat your car inside and out' ), at_t( 'Tell us your car model and whether you want the paint, the interior or both coated. We reply on WhatsApp with a quote.' ) );
at_faqs( 'nano' );
get_footer();
