<?php
// Articles and any page without its own template.
get_header();
at_breadcrumbs();
while ( have_posts() ) :
	the_post();
	?>
	<article class="section prose">
		<div class="wrap narrow">
			<h1><?php the_title(); ?></h1>
			<?php if ( is_singular( 'post' ) ) : ?>
				<p class="meta"><time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>">Updated <?php echo esc_html( get_the_modified_date() ); ?></time></p>
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large', array( 'class' => 'rounded', 'fetchpriority' => 'high', 'loading' => 'eager' ) );
				}
				?>
			<?php endif; ?>
			<?php the_content(); ?>
			<?php
			// Internal links: the services this article talks about.
			if ( is_singular( 'post' ) ) {
				$text  = strtolower( get_the_title() . ' ' . wp_strip_all_tags( get_the_content() ) );
				$words = array( 'ppf' => array( 'ppf', 'protection film' ), 'sunfilm' => array( 'sun film', 'window film', 'tint' ), 'ceramic' => array( 'ceramic' ), 'graphene' => array( 'graphene' ), 'detailing' => array( 'detailing', 'paint correction', 'swirl', 'interior' ), 'ratmesh' => array( 'rat mesh', 'rodent' ), 'alloy' => array( 'alloy' ), 'caliper' => array( 'caliper' ) );
				$found = array_keys( array_filter( $words, function ( $ws ) use ( $text ) { foreach ( $ws as $w ) { if ( false !== strpos( $text, $w ) ) { return true; } } return false; } ) );
				if ( $found ) {
					echo '<aside class="related"><h2 class="h3">Our services in Hyderabad</h2><ul>';
					foreach ( $found as $k ) {
						echo '<li><a href="' . esc_url( at_url( $k ) ) . '">' . esc_html( ucfirst( AT_SERVICES[ $k ]['kw'] ) ) . '</a></li>';
					}
					echo '</ul></aside>';
				}
				// More guides: the other articles that share the most words with this one's title.
				$mine = array_filter( preg_split( '/\W+/', strtolower( get_the_title() ) ), function ( $w ) { return strlen( $w ) > 3 && ! in_array( $w, array( 'hyderabad', 'autortist', 'with', 'what', 'your', 'from', 'that', 'this', 'before', 'guide', 'best' ), true ); } );
				$best = array();
				foreach ( get_posts( array( 'post_type' => 'post', 'numberposts' => 60, 'exclude' => array( get_the_ID() ), 'fields' => 'ids' ) ) as $rid ) {
					$score = count( array_intersect( $mine, preg_split( '/\W+/', strtolower( get_the_title( $rid ) ) ) ) );
					if ( $score ) {
						$best[ $rid ] = $score;
					}
				}
				arsort( $best );
				if ( $best ) {
					echo '<aside class="related-guides"><h2>More guides</h2><ul>';
					foreach ( array_slice( array_keys( $best ), 0, 3 ) as $rid ) {
						echo '<li><a href="' . esc_url( get_permalink( $rid ) ) . '">' . esc_html( get_the_title( $rid ) ) . '</a></li>';
					}
					echo '</ul></aside>';
				}
			}
			?>
		</div>
	</article>
	<?php
endwhile;
at_cta_band();
get_footer();
