<?php
/**
 * Areas we serve (page AT_PAGES['areas']): one real, visible page for the localities around the
 * studio. Each area links straight to the service pages, so a visitor who searched
 * "PPF in Gachibowli" lands on the PPF page in one click. Not one page per area: near-identical
 * area pages are doorway pages under Google's spam policy.
 */
get_header();
at_breadcrumbs();

// Service links shown under each area: [service key, link text before the area name].
$links = array(
	array( 'ppf', 'PPF in' ),
	array( 'ceramic', 'Ceramic coating near' ),
	array( 'graphene', 'Graphene coating near' ),
	array( 'sunfilm', 'Sun film for cars in' ),
	array( 'detailing', 'Car detailing in' ),
	array( 'detailing', 'Paint correction in' ),
	array( 'ratmesh', 'Rat mesh for cars in' ),
);
$areas = array(
	'kollur'    => array( at_t( 'Car detailing studio in Kollur' ), 'Kollur', at_t( 'The studio is in Osman Nagar, Kollur, so for car owners in Kollur and Osman Nagar it is just down the road. Drop the car off in the morning and see the work under our studio lights when you collect it.' ) ),
	'tellapur'  => array( at_t( 'Car detailing in Tellapur and Nallagandla' ), 'Tellapur', at_t( 'Tellapur is right next to Kollur, and Nallagandla is just beyond it towards Gachibowli, so these are the closest neighbourhoods to the studio. Cars parked in basements or in the open here are easy targets for rats looking for a warm engine bay, which is what rat mesh is for.' ) ),
	'gachibowli' => array( at_t( 'Car detailing near Gachibowli and the Financial District' ), 'Gachibowli', at_t( 'From Gachibowli, Nanakramguda and the Financial District, the studio is a short drive out along the Outer Ring Road side of Kollur. Cars that do the daily ORR commute pick up stone chips on the bonnet and bumper first, which is what front-end PPF is for.' ) ),
	'west'      => array( at_t( 'Car detailing from Patancheru, Lingampally and HITEC City' ), array( 'Patancheru', 'Lingampally', 'HITEC City' ), at_t( 'Patancheru and Lingampally are on the same western side of Hyderabad as Kollur, and HITEC City owners reach us through Gachibowli and the Outer Ring Road. Send your location and the service you want on WhatsApp, and we confirm a time and tell you how to get here.' ) ),
	'kokapet'   => array( at_t( 'PPF and coatings near Kokapet, Narsingi and Manikonda' ), 'Kokapet', at_t( 'Kokapet, Narsingi and Manikonda are a short drive along the ORR from the studio. If you have just taken delivery of a new car, PPF or a ceramic or graphene coating is best done early, before the paint picks up its first swirl marks.' ) ),
);
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'Car detailing, PPF and sun film near Gachibowli, Tellapur and Kokapet' ); ?></h1>
		<p class="answer"><?php at_e( 'Autortist (Auto-R-tist) is a car detailing studio in Kollur, Hyderabad. Car owners come to us from Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda, Patancheru, Lingampally, HITEC City and the Financial District for PPF, sun film, ceramic and graphene coating, detailing and rat mesh. Every job is done at our studio; pick your area below to go straight to the service you need.' ); ?></p>
		<nav class="chips" aria-label="<?php at_a( 'Jump to an area' ); ?>">
			<?php foreach ( $areas as $id => $a ) : ?>
				<a href="#<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $a[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
</section>

<?php
$i = 0;
foreach ( $areas as $id => $a ) :
	?>
	<section class="section<?php echo ( $i++ % 2 ) ? ' alt' : ''; ?>" id="<?php echo esc_attr( $id ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-h">
		<div class="wrap narrow">
			<h2 id="<?php echo esc_attr( $id ); ?>-h"><?php echo esc_html( $a[0] ); ?></h2>
			<p><?php echo esc_html( $a[2] ); ?></p>
			<nav class="chips" aria-label="<?php echo esc_attr( $a[0] ); ?>">
				<?php foreach ( (array) $a[1] as $name ) : ?>
					<?php foreach ( $links as $k => $l ) : ?>
						<?php if ( is_array( $a[1] ) && ! in_array( $k, array( 0, 4 ), true ) ) { continue; } // several areas in one group: PPF and detailing links only ?>
						<a href="<?php echo esc_url( at_url( $l[0] ) ); ?>"><?php echo esc_html( $l[1] . ' ' . $name ); ?></a>
					<?php endforeach; ?>
				<?php endforeach; ?>
			</nav>
		</div>
	</section>
<?php endforeach; ?>

<section class="section">
	<div class="wrap narrow">
		<h2><?php at_e( 'Films and coatings for every budget' ); ?></h2>
		<p><?php at_e( 'We fit LLumar, Garware and Saint-Gobain paint protection film, and LLumar and Garware sun film. Each brand makes several grades, from affordable to premium, so we can quote you two or three options for your car and your budget, with the exact film or coating named in the quote.' ); ?></p>
	</div>
</section>

<section class="section alt">
	<div class="wrap contact-grid">
		<div>
			<h2><?php at_e( 'Map and directions' ); ?></h2>
			<?php get_template_part( 'parts/nap' ); ?>
			<div class="btn-row">
				<?php at_whatsapp_button( 'btn btn-ink' ); ?>
				<a class="btn btn-secondary" href="<?php echo esc_url( at_url( 'contact' ) ); ?>"><?php at_e( 'Contact and directions' ); ?></a>
			</div>
		</div>
		<div>
			<?php get_template_part( 'parts/map' ); ?>
		</div>
	</div>
</section>

<?php
at_faqs( 'areas' );
at_cta_band();
get_footer();
