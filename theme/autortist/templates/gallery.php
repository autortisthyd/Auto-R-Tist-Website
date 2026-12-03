<?php
/*
 * Gallery = an even grid of car case studies: the before and after photos side
 * by side (or the after photo alone), the car and job under it; tap opens the case study. A case study is a
 * child page of the Gallery page (Pages > Add New > Page Attributes > Parent =
 * Gallery): title = the car and job ("Hyundai Creta, full-body PPF"), featured
 * image = the wall photo, excerpt = the line under the title, content = the
 * story and photos (templates/project.php). Order: Page Attributes > Order,
 * then newest first. Drafts show only to logged-in editors, for previewing.
 * The service filter chips come from words in the title/excerpt; without JS
 * every photo shows.
 */
$groups = array(
	'ppf'       => array( at_t( 'PPF' ), '/ppf|protection film/i' ),
	'sunfilm'   => array( at_t( 'Sun control films' ), '/sun ?(film|control|protect)|tint|window film/i' ),
	'ceramic'   => array( at_t( 'Ceramic' ), '/ceramic/i' ),
	'graphene'  => array( at_t( 'Graphene' ), '/graphene/i' ),
	'detailing' => array( at_t( 'Detailing' ), '/detail|correction|polish|interior|leather/i' ),
	'ratmesh'   => array( at_t( 'Rat mesh' ), '/rat mesh|rodent/i' ),
	'alloy'     => array( at_t( 'Alloy painting' ), '/alloy|wheel/i' ),
	'caliper'   => array( at_t( 'Caliper painting' ), '/caliper/i' ),
);
$projects = get_posts(
	array(
		'post_type'   => 'page',
		'post_parent' => get_the_ID(),
		'post_status' => at_project_status(),
		'numberposts' => -1,
		'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
	)
);
$used = array();
foreach ( $projects as $p ) {
	$text     = $p->post_title . ' ' . $p->post_excerpt;
	$sv       = get_post_meta( $p->ID, 'at_service', true ); // chosen in WP Admin > Autortist > Gallery
	$p->at_sv = isset( $groups[ $sv ] ) ? array( $sv ) : array_keys( array_filter( $groups, function ( $g ) use ( $text ) { return preg_match( $g[1], $text ); } ) );
	$used     = array_merge( $used, $p->at_sv );
}
$used = array_intersect( array_keys( $groups ), $used ); // in menu order
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'Cars We Have Worked On' ); ?></h1>
		<p class="answer"><?php at_e( 'PPF, ceramic and graphene coating, sun film and detailing from our studio in Kollur, Hyderabad. Tap a car to see the full job.' ); ?></p>
		<?php if ( count( $used ) > 1 ) : ?>
			<div class="chips gal-filter" role="group" aria-label="<?php at_a( 'Filter by service' ); ?>" hidden>
				<button type="button" data-f="" aria-pressed="true"><?php at_e( 'All' ); ?></button>
				<?php foreach ( $used as $g ) : ?>
					<button type="button" data-f="<?php echo esc_attr( $g ); ?>" aria-pressed="false"><?php echo esc_html( $groups[ $g ][0] ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section gal-section">
	<div class="wrap">
		<?php if ( ! $projects ) : ?>
			<p>New case studies are on the way. Meanwhile, see our latest jobs on <a href="<?php echo esc_url( AT_SITE['social']['instagram'] ); ?>" target="_blank" rel="noopener">Instagram</a>.</p>
		<?php else : ?>
			<ul class="gal-wall">
				<?php foreach ( $projects as $p ) : ?>
					<li data-sv="<?php echo esc_attr( implode( ' ', $p->at_sv ) ); ?>">
						<a href="<?php echo esc_url( get_permalink( $p ) ); ?>">
							<?php $before = at_before_image( $p->ID ); ?>
							<span class="gal-img<?php echo $before ? ' ba' : ''; ?>">
								<?php
								$alt = get_the_title( $p ) . ', Autortist (Auto-R-tist) car detailing studio in Hyderabad';
								if ( $before ) {
									echo '<span class="ba-half">' . wp_get_attachment_image( $before, 'large', false, array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => 'Before: ' . $alt, 'sizes' => '(min-width: 1024px) 17vw, (min-width: 600px) 25vw, 50vw' ) ) . '<span class="ba-tag">Before</span></span>'; // phpcs:ignore
								}
								if ( has_post_thumbnail( $p ) ) {
									$img = get_the_post_thumbnail( $p, 'large', array( 'loading' => 'lazy', 'decoding' => 'async', 'alt' => ( $before ? 'After: ' : '' ) . $alt, 'sizes' => $before ? '(min-width: 1024px) 17vw, (min-width: 600px) 25vw, 50vw' : '(min-width: 1024px) 33vw, (min-width: 600px) 50vw, 100vw' ) );
									echo $before ? '<span class="ba-half">' . $img . '<span class="ba-tag ba-after">After</span></span>' : $img; // phpcs:ignore
								}
								?>
								<span class="gal-go" aria-hidden="true"><?php echo at_icon( 'arrow' ); // phpcs:ignore ?></span>
							</span>
							<span class="gal-title"><?php echo esc_html( get_the_title( $p ) ); ?></span>
							<?php if ( has_excerpt( $p ) ) : ?>
								<span class="gal-line"><?php echo esc_html( wp_trim_words( get_the_excerpt( $p ), 18 ) ); ?></span>
							<?php endif; ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</section>
<?php
at_cta_band( at_t( 'Want your car to look like this?' ) );
at_faqs( 'gallery' );
get_footer();
