<?php
$s     = AT_SITE;
$facts = array_filter(
	array(
		at_t( 'Studio name' )      => $s['name'],
		at_t( 'Address' )          => at_address_text(),
		at_t( 'Phone / WhatsApp' ) => $s['phone'],
		at_t( 'Email' )            => $s['email'],
		at_t( 'Year started' )     => $s['yearStarted'],
		at_t( 'Services' )         => implode( ', ', array_column( AT_SERVICES, 'name' ) ),
		at_t( 'Films' )            => $s['filmBrands'],
		at_t( 'Coatings' )         => $s['coatingBrands'],
		at_t( 'Warranty' )         => $s['warranty'],
		at_t( 'Hours' )            => $s['hoursText'],
		at_t( 'Team' )             => $s['team'],
		at_t( 'Certifications' )   => $s['certifications'],
	)
);
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'About Autortist (Auto-R-tist)' ); ?></h1>
		<p class="answer"><?php at_e( 'Autortist (Auto-R-tist) is a car detailing and paint protection studio in Osman Nagar, Kollur, Hyderabad, offering PPF, sun film, ceramic and graphene coating, exterior and interior detailing, rat mesh installation, alloy wheel painting and brake caliper painting.' ); ?></p>
	</div>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="wrap page-hero-img"><?php at_hero_image( get_the_ID(), 'rounded' ); ?></div>
	<?php endif; ?>
</section>

<section class="section">
	<div class="wrap svc-grid">
		<div>
			<h2><?php at_e( 'The art of <em>precision</em>' ); ?></h2>
			<p class="answer"><?php at_e( 'At Autortist (Auto-R-tist) we believe protecting a car is more than a service. It is a careful procedure, and every car gets the attention to detail a surgeon gives a patient.' ); ?></p>
			<ul class="statements about-points">
				<li class="reveal"><h3>A clean, controlled studio</h3><p>Film and coatings are applied indoors in a dust- and humidity-controlled bay, so they bond properly and nothing gets trapped underneath.</p></li>
				<li class="reveal"><h3>Measured, not guessed</h3><p>We inspect paint with a digital paint-depth gauge and inspection lights, so we know how much clear coat there is before we polish or protect it.</p></li>
			</ul>
		</div>
		<figure class="bay">
			<span class="bay-frame"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/process/inspect.webp' ) ); ?>" width="670" height="530" loading="lazy" decoding="async" alt="<?php at_a( 'Detailer checking car paint under an inspection light' ); ?>"></span>
		</figure>
	</div>
</section>

<section class="section alt" aria-labelledby="vm-h">
	<div class="wrap">
		<h2 id="vm-h" class="sr"><?php at_e( 'Our vision and mission' ); ?></h2>
		<div class="vm">
			<div class="vm-card">
				<h3><?php at_e( 'Our vision' ); ?></h3>
				<p><?php at_e( 'To be Hyderabad\'s most trusted car protection studio, known for world-class care, precise work and an honest customer experience, helping every car keep its looks, value and performance for years.' ); ?></p>
			</div>
			<div class="vm-card">
				<h3><?php at_e( 'Our mission' ); ?></h3>
				<p><?php at_e( 'To deliver paint protection film, sun film, ceramic and graphene coating, detailing, rat mesh, alloy painting and caliper painting with premium products, the right tools and skilled hands, with flawless workmanship, transparent pricing and complete customer satisfaction.' ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="wrap about-grid">
		<div>
			<h2><?php at_e( 'How we work' ); ?></h2>
			<p><?php at_e( 'Every job starts with a look at your car, in person or through photos on WhatsApp. We tell you what it needs and what it does not, and we name the product we will use before you book.' ); ?></p>
			<ol class="steps">
				<li><?php at_e( 'Inspect the car and agree the work and the price.' ); ?></li>
				<li><?php at_e( 'Prepare the paint or cabin properly: wash, decontaminate, polish where needed.' ); ?></li>
				<li><?php at_e( 'Do the work in the studio, panel by panel.' ); ?></li>
				<li><?php at_e( 'Inspect under studio lights and hand over with care instructions.' ); ?></li>
			</ol>
			<p>See our <a href="<?php echo esc_url( at_url( 'services' ) ); ?>">services</a> or finished cars in the <a href="<?php echo esc_url( at_url( 'gallery' ) ); ?>">gallery</a>.</p>
		</div>
		<aside class="factbox" aria-labelledby="facts-h">
			<h2 id="facts-h" class="h3"><?php at_e( 'Studio facts' ); ?></h2>
			<dl>
				<?php foreach ( $facts as $k => $v ) : ?>
					<dt><?php echo esc_html( $k ); ?></dt>
					<dd><?php echo esc_html( $v ); ?></dd>
				<?php endforeach; ?>
			</dl>
		</aside>
	</div>
</section>

<section class="section alt" aria-labelledby="best-h">
	<div class="wrap split">
		<div>
			<h2 id="best-h"><?php at_e( 'Your car deserves the best. We make it last.' ); ?></h2>
			<p><?php at_e( 'From paint protection film and ceramic coating to detailing, we combine the right technology with careful craftsmanship to keep your car looking new for years.' ); ?></p>
		</div>
		<ul class="ticks">
			<?php foreach ( array( at_t( 'Advanced paint protection' ), at_t( 'Premium international products' ), at_t( 'Precise installation by trained hands' ), at_t( 'Long-lasting gloss and durability' ), at_t( 'Customer satisfaction first' ) ) as $t ) : ?>
				<li><?php echo at_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $t ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php get_template_part( 'parts/brands' ); ?>

<?php
at_cta_band( at_t( 'Come and see the studio' ), at_t( 'Book a visit or send us your car model on WhatsApp.' ) );
at_faqs( 'about' );
get_footer();
