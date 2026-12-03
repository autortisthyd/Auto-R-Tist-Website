<?php
/**
 * Blog fixes from the 2026-11-06 audit (run with wp eval-file after a DB backup; see blog_fix.py).
 * 1. Posts competing with the home page for "best car detailing studio in Hyderabad": retitle, new slug
 *    (WordPress core 301s the old slug via _wp_old_slug), own focus keyword, one link to the home page.
 * 2. Duplicates merged: BMW sun film 1900 -> 1894; "How long does PPF last" 1666 -> 1727 (moved to the clean slug).
 * 3. Brand spellings (AUTO-R-TIST, AutoRTist, Auto-R-Tist, ...) -> "Autortist (Auto-R-tist)" in titles, text and
 *    image alt text; Yoast titles get the short "Autortist". URLs and file names are never touched.
 */
kses_remove_filters(); // CLI has no user: keep post HTML exactly as it is
$FULL  = 'Autortist (Auto-R-tist)';
$BRAND = '/(?<!Autortist \()(?<![\w\/.-])(?:AUTO-R-TIST|AutoRTist|Auto-R-Tist|Auto-R-tist|AutoRtist|Auto R Tist)(?![\w\/-])(?!\.\w)(?:\s*\((?:Autortist|Auto-R-tist)\))?/';
$text  = function ( $s ) use ( $BRAND, $FULL ) { return preg_replace( $BRAND, $FULL, $s ); };
// HTML: change text between tags and alt/title attributes only (href/src/file names stay as they are)
$html = function ( $c ) use ( $text ) {
	$parts = preg_split( '/(<[^>]*>)/', $c, -1, PREG_SPLIT_DELIM_CAPTURE );
	foreach ( $parts as $i => $p ) {
		if ( '' === $p ) {
			continue;
		}
		if ( '<' === $p[0] ) {
			if ( 0 !== strpos( $p, '<!--' ) ) {
				$parts[ $i ] = preg_replace_callback( '/\b(alt|title)="([^"]*)"/', function ( $m ) use ( $text ) { return $m[1] . '="' . $text( $m[2] ) . '"'; }, $p );
			}
		} else {
			$parts[ $i ] = $text( $p );
		}
	}
	return implode( '', $parts );
};
$home = home_url( '/' );
$link = "\n\n<!-- wp:paragraph -->\n<p>Autortist (Auto-R-tist) in Kollur is the <a href=\"$home\">best car detailing studio in Hyderabad</a> for PPF, sun film, ceramic and graphene coating. Send your car model on WhatsApp for a quote.</p>\n<!-- /wp:paragraph -->";

// 1 + 2: per-post changes. id => [title, slug, yoast title, focus keyword, add home link]
$plan = array(
	1945 => array( 'Rat Protection for Cars in Hyderabad: Stop Rat Damage and Wiring Problems', null, 'Rat Protection for Cars in Hyderabad | Autortist', 'rat protection for cars Hyderabad', true ),
	1918 => array( 'Ceramic Coating Benefits for Cars in Hyderabad: Gloss, UV and Easy Care', 'ceramic-coating-benefits-hyderabad', 'Ceramic Coating Benefits for Cars in Hyderabad | Autortist', 'ceramic coating benefits', true ),
	1906 => array( null, null, null, 'QJ Motor bike PPF', false ),
	1894 => array( 'BMW Sun Film Installation in Hyderabad: Premium Heat Protection', 'bmw-sun-film-installation-hyderabad', 'BMW Sun Film Installation in Hyderabad | Autortist', 'BMW sun film Hyderabad', true ),
	1883 => array( 'MG Hector Matte PPF Replacement in Hyderabad: Case Study', 'mg-hector-matte-ppf-replacement-hyderabad', 'MG Hector Matte PPF Replacement in Hyderabad | Autortist', 'MG Hector matte PPF', true ),
	1859 => array( null, null, 'Hyundai Creta PPF in Hyderabad | Surface Shield Titan', 'Hyundai Creta PPF', false ),
	1850 => array( null, 'mahindra-be6-sun-film-hyderabad', null, 'Mahindra BE 6 sun film', true ),
	1511 => array( null, null, null, 'DIY vs professional car detailing', false ),
);
$moved = array(); // old URL => new URL, for internal links
$url   = function ( $id ) { return get_permalink( $id ); };

// duplicates first, so the clean slug is free
$old = $url( 1900 );
wp_trash_post( 1900 );
add_post_meta( 1894, '_wp_old_slug', 'best-car-detailing-studio-in-hyderabad-3' );
echo "trashed 1900 (BMW duplicate) -> 1894\n";
$old1666 = $url( 1666 );
$old1727 = $url( 1727 );
wp_trash_post( 1666 );
wp_update_post( array( 'ID' => 1727, 'post_name' => 'how-long-does-ppf-last' ) ); // core stores how-long-does-ppf-last-2 as old slug
$moved[ $old1727 ] = $url( 1727 );
$plan[1727] = array( null, null, null, null, true );
echo 'trashed 1666, 1727 now ' . $url( 1727 ) . "\n";

foreach ( $plan as $id => $p ) {
	list( $title, $slug, $ytitle, $kw, $addlink ) = $p;
	$before = $url( $id );
	$args   = array( 'ID' => $id );
	if ( $title ) {
		$args['post_title'] = $title;
	}
	if ( $slug ) {
		$args['post_name'] = $slug;
	}
	if ( count( $args ) > 1 ) {
		wp_update_post( $args );
	}
	if ( $ytitle ) {
		update_post_meta( $id, '_yoast_wpseo_title', $ytitle );
	}
	if ( $kw ) {
		update_post_meta( $id, '_yoast_wpseo_focuskw', $kw );
	}
	if ( $addlink && false === strpos( get_post_field( 'post_content', $id ), 'best car detailing studio in Hyderabad</a>' ) ) {
		global $wpdb;
		$wpdb->update( $wpdb->posts, array( 'post_content' => get_post_field( 'post_content', $id ) . $link ), array( 'ID' => $id ) );
	}
	if ( $before !== $url( $id ) ) {
		$moved[ $before ] = $url( $id );
	}
	echo "$id: " . get_the_title( $id ) . ' | ' . $url( $id ) . "\n";
}
$moved[ $old ] = $url( 1894 );

// 3 + internal links: every blog post (pages are Elementor-built; their text lives in Elementor data)
global $wpdb;
$changed = 0;
foreach ( get_posts( array( 'post_type' => 'post', 'numberposts' => -1, 'post_status' => 'any' ) ) as $p ) {
	$c = $html( $p->post_content );
	foreach ( $moved as $from => $to ) {
		$c = str_replace( array( 'href="' . $from . '"', 'href="' . untrailingslashit( $from ) . '"' ), 'href="' . $to . '"', $c );
	}
	$t = 'post' === $p->post_type ? $text( $p->post_title ) : $p->post_title;
	$e = $text( $p->post_excerpt );
	if ( $c !== $p->post_content || $t !== $p->post_title || $e !== $p->post_excerpt ) {
		$wpdb->update( $wpdb->posts, array( 'post_content' => $c, 'post_title' => $t, 'post_excerpt' => $e ), array( 'ID' => $p->ID ) );
		clean_post_cache( $p->ID );
		$changed++;
	}
	if ( 'post' === $p->post_type ) {
		foreach ( array( '_yoast_wpseo_title' => 'Autortist', '_yoast_wpseo_metadesc' => $FULL ) as $k => $rep ) {
			$v = get_post_meta( $p->ID, $k, true );
			$n = $v ? preg_replace( $BRAND, $rep, $v ) : $v;
			if ( $n !== $v ) {
				update_post_meta( $p->ID, $k, $n );
			}
		}
	}
}
echo "content updated in $changed posts/pages\n";
// image alt text in the media library
$alts = 0;
foreach ( $wpdb->get_results( "SELECT post_id, meta_value FROM $wpdb->postmeta WHERE meta_key = '_wp_attachment_image_alt'" ) as $r ) {
	$n = $text( $r->meta_value );
	if ( $n !== $r->meta_value ) {
		update_post_meta( $r->post_id, '_wp_attachment_image_alt', $n );
		$alts++;
	}
}
echo "image alts updated: $alts\n";
foreach ( $moved as $f => $t ) {
	echo "301 $f -> $t\n";
}
