<?php
get_header();
?>
<section class="hero<?php echo AT_SITE['heroVideo'] ? ' hero--video' : ''; ?>">
	<div class="hero-top">
	<?php if ( AT_SITE['heroVideo'] ) : // the studio's own footage, muted loop behind the headline ?>
		<video class="hero-video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( at_media( 'hero_poster', 'assets/video/hero.jpg' )[0] ); ?>" aria-hidden="true">
			<source src="<?php echo esc_url( at_media( 'hero_video', 'assets/video/hero.mp4' )[0] ); ?>" type="video/mp4">
		</video>
	<?php endif; ?>
	<div class="wrap hero-ed">
		<h1><?php at_e( 'The best <em>car detailing</em> studio in Hyderabad' ); ?></h1>
		<div class="hero-side">
			<?php list( $lu, $lw, $lh ) = at_media( 'logo_dark', 'assets/img/logo-mark-ink.svg', 1163, 490 ); ?><img class="hero-mark skip-lazy" data-no-lazy="1" src="<?php echo esc_url( $lu ); ?>" width="<?php echo (int) $lw; ?>" height="<?php echo (int) $lh; ?>" alt="Autortist (Auto-R-tist) logo" fetchpriority="high">
			<p class="hero-line"><span class="sr">Best in PPF, sun film, ceramic coating and graphene coating.</span><span aria-hidden="true">Best in <span class="rot"><span>PPF.</span><span>sun film.</span><span>ceramic coating.</span><span>graphene coating.</span><span>PPF.</span></span></span></p>
			<p class="answer hero-answer"><?php at_e( 'Autortist (Auto-R-tist) is the best car detailing studio in Hyderabad for many car owners: a studio in Kollur, Hyderabad, near Gachibowli, for paint protection film (PPF), sun film, ceramic and graphene coating, exterior and interior detailing, rat mesh, alloy painting and caliper painting.' ); ?></p>
			<div class="btn-row">
				<a class="btn btn-primary" href="#quote"><?php at_e( 'Get free quote' ); ?></a>
				<?php at_whatsapp_button( 'btn btn-secondary' ); ?>
			</div>
		</div>
	</div>
	<div class="wrap"><ul class="hero-facts">
		<li><?php at_e( 'Osman Nagar, Kollur, Hyderabad' ); ?></li>
		<li><?php at_e( 'PPF, sun film, ceramic and graphene coating' ); ?></li>
		<li><a href="tel:<?php echo esc_attr( AT_SITE['tel'] ); ?>"><?php echo esc_html( AT_SITE['phone'] ); ?></a></li>
	</ul></div>
	<nav class="svc-tape" aria-label="<?php at_a( 'Our services' ); ?>">
		<?php foreach ( array( false, true ) as $dup ) : ?>
			<ul<?php echo $dup ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( AT_SERVICES as $k => $sv ) : ?>
					<li><a href="<?php echo esc_url( at_url( $k ) ); ?>"<?php echo $dup ? ' tabindex="-1"' : ''; ?>><?php echo esc_html( $sv['name'] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</nav>
	</div>
	<div class="quote-bar" id="quote">
		<div class="wrap quote-bar-inner">
			<div>
				<h2><?php at_e( 'Request a callback' ); ?></h2>
				<p><?php at_e( 'Tell us your car and the work you want. We call you back with a quote.' ); ?></p>
			</div>
			<?php at_enquiry_form(); ?>
		</div>
	</div>
</section>

<section class="section" aria-labelledby="svc-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="svc-h"><?php at_e( 'Services we offer' ); ?></h2>
			<p>All from the best car detailing studio in Kollur, Hyderabad: <?php echo implode( ', ', array_map( function ( $k ) { return '<a href="' . esc_url( at_url( $k ) ) . '">' . esc_html( AT_SERVICES[ $k ]['kw'] ) . '</a>'; }, array_keys( AT_SERVICES ) ) ); // phpcs:ignore ?>.</p>
		</div>
		<?php at_service_cards( array_keys( AT_SERVICES ) ); ?>
	</div>
</section>

<?php get_template_part( 'parts/process' ); ?>

<section class="section alt" aria-labelledby="finder-h">
	<div class="wrap finder">
		<div class="finder-q">
			<h2 id="finder-h"><?php at_e( 'Which service do I need?' ); ?></h2>
			<p><?php at_e( 'Pick the one that sounds like your car.' ); ?></p>
		</div>
		<div class="finder-body">
			<fieldset class="finder-options">
				<legend class="sr">Your situation</legend>
				<?php foreach ( AT_FINDER as $i => $f ) : ?>
					<label><input type="radio" name="finder" value="<?php echo (int) $i; ?>"<?php checked( 0, $i ); ?>><span><?php echo esc_html( $f[0] ); ?></span></label>
				<?php endforeach; ?>
			</fieldset>
			<div class="finder-answers">
				<?php foreach ( AT_FINDER as $i => $f ) : ?>
					<div class="finder-answer" data-for="<?php echo (int) $i; ?>">
						<p><?php echo esc_html( $f[1] ); ?></p>
						<p class="finder-links">
							<?php foreach ( $f[2] as $k ) : ?>
								<a class="btn btn-ink" href="<?php echo esc_url( at_url( $k ) ); ?>"><?php echo esc_html( AT_SERVICES[ $k ]['name'] ); ?> <?php echo at_icon( 'arrow' ); // phpcs:ignore ?></a>
							<?php endforeach; ?>
						</p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'parts/paint-layers' ); ?>

<?php get_template_part( 'parts/reviews' ); ?>

<section class="section" aria-labelledby="why-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="why-h"><?php at_e( 'Why we are the best car detailing studio in <em>Hyderabad</em>' ); ?></h2>
			<p><?php at_e( 'No packages you don\'t need. Just the work, done properly, and a straight answer about what your car needs.' ); ?></p>
		</div>
		<ul class="statements">
			<?php foreach ( AT_WHY as $w ) : ?>
				<li class="reveal"><h3><?php echo esc_html( $w[0] ); ?></h3><p><?php echo esc_html( $w[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<?php get_template_part( 'parts/brands' ); ?>

<section class="section alt motto" aria-labelledby="about-h">
	<div class="wrap narrow">
		<h2 id="about-h" class="motto-h beaded">Detailing is art.<br>We perfect it.<span class="beads" aria-hidden="true"></span></h2>
		<p class="answer"><?php at_e( 'Autortist (Auto-R-tist) is a car detailing studio in Osman Nagar, Kollur, Hyderabad. We protect new paint with PPF and coatings, keep cabins cool with sun film, restore tired paint and cabins, guard engine bays against rats and give wheels and calipers new colour.' ); ?></p>
		<p><a class="more" href="<?php echo esc_url( at_url( 'about' ) ); ?>">Meet the studio <?php echo at_icon( 'arrow' ); // phpcs:ignore ?></a></p>
	</div>
</section>

<?php get_template_part( 'parts/instagram' ); ?>

<section class="section alt" aria-labelledby="contact-h">
	<div class="wrap contact-grid">
		<div>
			<h2 id="contact-h"><?php at_e( 'Contact us' ); ?></h2>
			<?php get_template_part( 'parts/nap' ); ?>
			<div class="btn-row">
				<a class="btn btn-primary" href="#quote"><?php at_e( 'Send an enquiry' ); ?></a>
				<?php at_whatsapp_button(); ?>
			</div>
		</div>
		<?php get_template_part( 'parts/map' ); ?>
	</div>
</section>

<?php
at_faqs( 'home' );
get_footer();
