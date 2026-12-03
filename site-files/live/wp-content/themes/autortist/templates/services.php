<?php
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'Car Detailing Services in Hyderabad' ); ?></h1>
		<p class="answer"><?php at_e( 'Autortist (Auto-R-tist) offers eight car care services from its studio in Kollur, Hyderabad: paint protection film (PPF), sun film, ceramic coating, graphene coating, exterior and interior detailing, rat mesh installation, alloy wheel painting and brake caliper painting. Pick one, or combine them.' ); ?></p>
		<nav class="chips" aria-label="<?php at_a( 'Jump to a service' ); ?>">
			<?php foreach ( AT_SERVICES as $s ) : ?>
				<a href="#<?php echo esc_attr( $s['anchor'] ); ?>"><?php echo esc_html( $s['short'] ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</section>

<?php
$i = 0;
foreach ( AT_SERVICES as $k => $s ) :
	$page = at_url( $k );
	?>
	<section class="section<?php echo ( $i++ % 2 ) ? ' alt' : ''; ?>" id="<?php echo esc_attr( $s['anchor'] ); ?>" aria-labelledby="<?php echo esc_attr( $s['anchor'] ); ?>-h">
		<div class="wrap svc-grid">
			<div>
				<h2 id="<?php echo esc_attr( $s['anchor'] ); ?>-h"><?php echo esc_html( $s['name'] ); ?></h2>
				<p class="answer"><?php echo esc_html( $s['answer'] ); ?></p>
				<p><strong>Who it's for:</strong> <?php echo esc_html( $s['who'] ); ?></p>
				<div class="btn-row">
					<a class="btn btn-ink" href="<?php echo esc_url( $page ); ?>">More about <?php echo esc_html( $s['short'] ); ?></a>
					<a class="btn btn-secondary" href="<?php echo esc_url( at_url( 'contact', 'quote' ) ); ?>"><?php at_e( 'Get a quote' ); ?></a>
				</div>
			</div>
			<div>
				<?php at_photo( AT_SERVICE_PAGES[ $k ]['photo'], AT_SERVICE_PAGES[ $k ]['alt'], 1 === $i ); // first photo: no lazy-load (LCP) ?>
				<h3 class="svc-how-h"><?php at_e( 'How it works' ); ?></h3>
				<ol class="steps">
					<?php foreach ( $s['steps'] as $step ) : ?>
						<li><?php echo esc_html( $step ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</div>
	</section>
<?php endforeach; ?>

<?php get_template_part( 'parts/process' ); ?>

<section class="section">
	<div class="wrap narrow">
		<h2><?php at_e( 'Ceramic coating vs PPF' ); ?></h2>
		<p class="answer"><?php at_e( 'Choose PPF if you want protection from chips and scratches, ceramic coating if you want gloss and easy washing, and both if you want everything.' ); ?></p>
		<?php get_template_part( 'parts/compare' ); ?>
	</div>
</section>

<?php get_template_part( 'parts/brands' ); ?>

<?php
at_cta_band( at_t( 'Not sure which service you need?' ), at_t( 'Send us a few photos of your car on WhatsApp and we will tell you what it needs.' ) );
at_faqs( 'services' );
get_footer();
