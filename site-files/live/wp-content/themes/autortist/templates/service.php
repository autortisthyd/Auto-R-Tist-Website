<?php
/**
 * One page per service (AT_SERVICES). CONTENT_SPEC 3: direct answer -> how it
 * works -> benefits -> options -> brands (if confirmed) -> process -> price ->
 * warranty (if confirmed) -> care -> comparison -> CTA -> FAQs.
 */
$key = at_page_key();
$s   = AT_SERVICES[ $key ];
$p   = AT_SERVICE_PAGES[ $key ];
get_header();
at_breadcrumbs();
?>
<section class="svc-hero">
	<div class="wrap svc-hero-grid">
		<div>
			<h1><?php echo esc_html( $p['h1'] ); ?></h1>
			<p class="answer"><?php echo esc_html( $s['answer'] ); ?></p>
			<p class="where">Looking for <?php echo esc_html( ( 0 === strpos( $s['kw'], 'best ' ) ? 'the ' : '' ) . $s['kw'] ); ?>? <?php echo esc_html( $s['name'] ); ?> at our studio in Kollur, Hyderabad, near <?php echo esc_html( implode( ', ', array_slice( AT_NEAR, 0, -1 ) ) . ' and the ' . AT_NEAR[ count( AT_NEAR ) - 1 ] ); ?>, from Autortist (Auto-R-tist), the <a href="<?php echo esc_url( at_url( 'home' ) ); ?>">best car detailing studio in Hyderabad</a>.</p>
			<div class="btn-row">
				<a class="btn btn-primary" href="<?php echo esc_url( at_url( 'contact', 'quote' ) ); ?>"><?php at_e( 'Get free quote' ); ?></a>
				<?php at_whatsapp_button( 'btn btn-secondary' ); ?>
			</div>
		</div>
		<?php
		ob_start();
		if ( has_post_thumbnail() ) { // the studio's own photo, once the client sets one
			echo '<div class="svc-hero-img">';
			at_hero_image( get_the_ID(), '' );
			echo '</div>';
		} else {
			at_photo( $p['photo'], $p['alt'], true );
		}
		at_carousel( $key, ob_get_clean() ); // more photos slide in when there are any
		?>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div>
			<h2><?php echo esc_html( $p['how_h'] ); ?></h2>
			<?php foreach ( $p['how'] as $para ) : ?>
				<p><?php echo esc_html( $para ); ?></p>
			<?php endforeach; ?>
			<?php if ( $p['brands'] && AT_SITE[ $p['brands'] ] ) : ?>
				<p><strong><?php echo 'coatingBrands' !== $p['brands'] ? 'Films we install:' : 'Coatings we use:'; ?></strong> <?php echo esc_html( AT_SITE[ $p['brands'] ] ); ?></p>
			<?php endif; ?>
		</div>
		<aside class="who">
			<h3><?php at_e( 'Who it\'s for' ); ?></h3>
			<p><?php echo esc_html( $s['who'] ); ?></p>
		</aside>
	</div>
</section>

<section class="section alt" aria-labelledby="ben-h">
	<div class="wrap">
		<h2 id="ben-h">Benefits of <?php echo esc_html( lcfirst( $s['name'] ) ); ?></h2>
		<ul class="statements">
			<?php foreach ( $p['benefits'] as $b ) : ?>
				<li class="reveal"><h3><?php echo esc_html( $b[0] ); ?></h3><p><?php echo esc_html( $b[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>

<section class="section" aria-labelledby="opt-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="opt-h"><?php echo esc_html( $p['options_h'] ); ?></h2>
			<p><?php at_e( 'Not sure which suits your car? Send us your car model on WhatsApp and we will tell you.' ); ?></p>
		</div>
		<ul class="options">
			<?php foreach ( $p['options'] as $o ) : ?>
				<li><h3><?php echo esc_html( $o[0] ); ?></h3><p><?php echo esc_html( $o[1] ); ?></p></li>
			<?php endforeach; ?>
		</ul>
		<?php if ( $p['demo'] ) : ?>
			<div class="demo-wrap"><?php get_template_part( 'parts/demo', null, array( 'type' => $p['demo'] ) ); ?></div>
		<?php endif; ?>
	</div>
</section>

<section class="section dark">
	<div class="wrap">
		<h2><?php at_e( 'Our process' ); ?></h2>
		<ol class="timeline">
			<?php foreach ( $s['steps'] as $step ) : ?>
				<li class="reveal"><?php echo esc_html( $step ); ?></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<section class="section">
	<div class="wrap split">
		<div>
			<h2><?php echo esc_html( $s['name'] ); ?> price in Hyderabad</h2>
			<?php if ( ! empty( AT_PRICES[ $key ] ) ) : ?>
				<div class="table-scroll" tabindex="0" role="region" aria-labelledby="price-cap">
					<table class="compare">
						<caption id="price-cap"><?php echo esc_html( $s['name'] ); ?> price by car size</caption>
						<thead><tr><th scope="col"><?php at_e( 'Car size' ); ?></th><th scope="col"><?php at_e( 'Price' ); ?></th></tr></thead>
						<tbody>
							<?php foreach ( AT_PRICES[ $key ] as $size => $price ) : ?>
								<tr><th scope="row"><?php echo esc_html( $size ); ?></th><td><?php echo esc_html( $price ); ?></td></tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php else : ?>
				<p class="answer"><?php at_e( 'The price is set by your car, not a fixed list. Send us your car model and we will give you an exact figure.' ); ?></p>
				<ul class="ticks">
					<?php foreach ( $p['factors'] as $f ) : ?>
						<li><?php echo at_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $f ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( AT_SITE['warranty'] && in_array( $key, array( 'ppf', 'sunfilm', 'ceramic', 'graphene' ), true ) ) : ?>
				<h3><?php at_e( 'Warranty' ); ?></h3>
				<p><?php echo esc_html( AT_SITE['warranty'] ); ?></p>
			<?php endif; ?>
		</div>
		<aside class="quote-card">
			<h3><?php at_e( 'Get your price' ); ?></h3>
			<p><?php at_e( 'Send your car model and a few photos. We reply on WhatsApp.' ); ?></p>
			<?php at_whatsapp_button( 'btn btn-ink' ); ?>
			<a class="more" href="<?php echo esc_url( at_url( 'contact', 'quote' ) ); ?>">Or request a callback <?php echo at_icon( 'arrow' ); // phpcs:ignore ?></a>
		</aside>
	</div>
</section>

<section class="section alt">
	<div class="wrap split rev">
		<h2><?php at_e( 'Aftercare' ); ?></h2>
		<ol class="steps">
			<?php foreach ( $p['care'] as $c ) : ?>
				<li><?php echo esc_html( $c ); ?></li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<?php if ( $p['compare'] ) : ?>
<section class="section">
	<div class="wrap narrow">
		<h2><?php echo esc_html( AT_COMPARE[ $p['compare'] ]['h2'] ); ?></h2>
		<p class="answer"><?php echo esc_html( AT_COMPARE[ $p['compare'] ]['lead'] ); ?></p>
		<?php get_template_part( 'parts/compare', null, array( 'table' => $p['compare'] ) ); ?>
	</div>
</section>
<?php endif; ?>

<?php if ( 'ppf' === $key ) : ?>
<section class="section">
	<div class="wrap narrow">
		<h2><?php at_e( 'PPF questions answered' ); ?></h2>
		<ul class="ticks">
			<li><?php echo at_icon( 'check' ); // phpcs:ignore ?><a href="<?php echo esc_url( home_url( '/how-long-does-ppf-installation-take/' ) ); ?>">How long does PPF installation take?</a></li>
			<li><?php echo at_icon( 'check' ); // phpcs:ignore ?><a href="<?php echo esc_url( home_url( '/ppf-thickness-explained-more-micron-better-protection/' ) ); ?>">PPF thickness explained: does more micron mean better protection?</a></li>
			<li><?php echo at_icon( 'check' ); // phpcs:ignore ?><a href="<?php echo esc_url( home_url( '/how-long-does-ppf-last-2/' ) ); ?>">How long does PPF last?</a></li>
			<li><?php echo at_icon( 'check' ); // phpcs:ignore ?><a href="<?php echo esc_url( home_url( '/best-ppf-vs-ceramic-coating-hyderabad/' ) ); ?>">PPF or ceramic coating: which is better for your car?</a></li>
		</ul>
	</div>
</section>
<?php endif; ?>

<section class="section<?php echo $p['compare'] ? ' alt' : ''; ?>" aria-labelledby="pair-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="pair-h"><?php at_e( 'Pairs well with' ); ?></h2>
			<p>See finished cars in our <a href="<?php echo esc_url( at_url( 'gallery' ) ); ?>">gallery</a> or compare <a href="<?php echo esc_url( at_url( 'services' ) ); ?>">all our car detailing services</a>.</p>
		</div>
		<?php at_service_cards( $p['pair'] ); ?>
	</div>
</section>

<?php get_template_part( 'parts/brands' ); ?>

<?php
at_cta_band();
at_faqs( $key );
get_footer();
