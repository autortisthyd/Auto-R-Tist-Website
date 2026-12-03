<?php
/**
 * Theme-owned SEO / AEO / GEO (replaces Yoast SEO's front-end output):
 * title, meta description, canonical, robots, Open Graph, Twitter, geo tags,
 * breadcrumbs, JSON-LD graph, robots.txt, XML sitemap tidy-up, llms.txt and
 * llms-full.txt. Facts come from inc/site.php and inc/content.php only.
 *
 * Articles keep the titles/descriptions written earlier (stored in
 * _yoast_wpseo_* post meta, read here as plain data), so deactivating the
 * plugin loses nothing. Keywords: Reports/Keywords-and-Backlinks.xlsx.
 */

/*
 * Per-page title + description (CONTENT_SPEC 2 / Annexure A8). Unconfirmed
 * claims from A8 ("up to 10-year warranty", "8-12 mil", "9H") are left out
 * until the client confirms them in writing.
 */
const AT_META_BASE = array(
	'home'       => array( 'Best Car Detailing Studio in Hyderabad | Autortist', 'Autortist (Auto-R-tist), the best car detailing studio in Hyderabad: PPF, sun film, ceramic and graphene coating in Kollur, near Gachibowli. Free quote.' ),
	'services'   => array( 'Best Car Detailing Services in Hyderabad | Autortist', 'PPF, sun film, ceramic and graphene coating, detailing, rat mesh, alloy and caliper painting at Autortist, the best car detailing studio in Hyderabad.' ),
	'ppf'        => array( 'Best PPF in Hyderabad | Paint Protection Film | Autortist', 'Best PPF in Hyderabad: LLumar, Garware and Saint-Gobain paint protection film, fitted panel by panel at Autortist, Kollur, near Gachibowli.' ),
	'nano'       => array( 'Best Nano Coating in Hyderabad | Autortist', 'Best nano coating in Hyderabad: ceramic and graphene coating for paint, and interior coating for seats, dashboards and trims at Autortist, Kollur.' ),
	'ceramic'    => array( 'Best Ceramic Coating in Hyderabad | Autortist', 'Best ceramic coating in Hyderabad: deep gloss and easy washing, affordable to premium options, applied after paint correction at Autortist, Kollur.' ),
	'sunfilm'    => array( 'Best Sun Film for Car in Hyderabad | LLumar & Garware', 'Sun film for cars in Hyderabad: LLumar and Garware sun protection films, affordable to premium, within legal limits. Autortist, Kollur, near Gachibowli.' ),
	'graphene'   => array( 'Best Graphene Coating in Hyderabad | Autortist', 'Best graphene coating in Hyderabad: slick, high-gloss protection with less water spotting, affordable to premium options, at Autortist, Kollur.' ),
	'detailing'  => array( 'Best Exterior & Interior Detailing in Hyderabad', 'Exterior and interior car detailing in Hyderabad: foam wash, paint correction, steam cleaning and leather care at Autortist (Auto-R-tist), Kollur.' ),
	'ratmesh'    => array( 'Car Rat Mesh in Hyderabad | Autortist', 'Car rat mesh installation in Hyderabad: rodent mesh that keeps rats out of the engine bay and off your wiring, at Autortist (Auto-R-tist), Kollur.' ),
	'alloy'      => array( 'Best Alloy Paint in Hyderabad | Autortist', 'Best alloy paint in Hyderabad: alloy wheel painting and colour change in gloss black, gunmetal, bronze or your colour, with a clear coat, at Autortist.' ),
	'caliper'    => array( 'Best Caliper Painting in Hyderabad | Autortist', 'Best caliper painting in Hyderabad: brake calipers in red, yellow or your colour, in heat-resistant paint with the wheels off, at Autortist (Auto-R-tist).' ),
	'gallery'    => array( 'Best Car Detailing Gallery in Hyderabad | Autortist', 'Real cars from Autortist (Auto-R-tist), the best car detailing studio in Hyderabad: PPF, ceramic and graphene coating, sun film and detailing.' ),
	'testimonials' => array( 'Car Detailing Reviews in Hyderabad | Autortist', 'Video testimonials and Google reviews from car owners who chose Autortist (Auto-R-tist), the best car detailing studio in Hyderabad.' ),
	'about'      => array( 'About Autortist | Best Car Detailing Studio in Hyderabad', 'Meet Autortist (Auto-R-tist), the car detailing and PPF studio in Kollur, Hyderabad, near Gachibowli. Our process, materials and how we work.' ),
	'contact'    => array( 'Contact & Directions | Autortist, Kollur, Hyderabad', 'Call, WhatsApp or visit Autortist (Auto-R-tist) in Osman Nagar, Kollur, Hyderabad, near Gachibowli and Tellapur. Map, directions and a callback form.' ),
	'areas'      => array( 'Car Detailing & PPF near Gachibowli, Tellapur, Kokapet', 'Car detailing, PPF, sun film and ceramic coating near Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Patancheru, HITEC City and the Financial District.' ),
	'terms'      => array( 'Terms and Conditions | Autortist', 'Terms for booking car detailing, PPF, sun film and coatings at Autortist (Auto-R-tist), Kollur, Hyderabad: quotes, payment, warranty and aftercare.' ),
	'privacy'    => array( 'Privacy Policy | Autortist (Auto-R-tist), Hyderabad', 'How Autortist (Auto-R-tist) handles the details you send through our enquiry form, WhatsApp and phone, who receives them and how to delete them.' ),
	'blog'       => array( 'Car Care Blog: PPF, Sun Film & Ceramic Guides | Autortist', 'PPF vs ceramic, sun film vs PPF, ceramic vs wax and more: straight answers from Autortist (Auto-R-tist), the best car detailing studio in Hyderabad.' ),
);

/*
 * Brand in meta tags and schema: "Autortist" is what people type, "Auto-R-tist"
 * is the logo spelling. Meta tags lead with Autortist; schema and llms.txt
 * carry both (name + alternateName) so search and AI engines join them up.
 */
const AT_BRAND     = 'Autortist';
const AT_BRAND_ALT = array( 'Auto-R-tist', 'AutoRtist', 'Auto R tist', 'Autortist Hyderabad', 'Auto-R-tist Hyderabad' );

/** Article slugs left out of llms.txt: offers that have ended (AI assistants would quote them as current). */
const AT_LLMS_SKIP = array( 'dasara-car-protection-package-89999', 'best-detailing-studio-in-hyderabad' );


// Localities near the studio (geography, used as context in copy and schema).
const AT_NEAR = array( 'Gachibowli', 'Tellapur', 'Nallagandla', 'Kokapet', 'Narsingi', 'Manikonda', 'Patancheru', 'Lingampally', 'HITEC City', 'Financial District' );

/** Which page this is, including the blog page. */
function at_seo_key() {
	if ( is_home() && get_option( 'page_for_posts' ) ) {
		return 'blog';
	}
	return at_page_key();
}

/** Resolve a stored Yoast title template (%%title%% %%sep%% %%sitename%%) without the plugin. */
function at_yoast_vars( $text, $post ) {
	$text = strtr(
		$text,
		array(
			'%%title%%'    => get_the_title( $post ),
			'%%sitename%%' => AT_BRAND,
			'%%sep%%'      => '|',
			'%%page%%'     => '',
		)
	);
	return trim( preg_replace( '/\s+/', ' ', preg_replace( '/%%[a-z_]+%%/', '', $text ) ) );
}

/** Title and description for the current request. */
function at_seo_meta() {
	static $m = null;
	if ( null !== $m ) {
		return $m;
	}
	$key = at_seo_key();
	if ( $key && isset( AT_META[ $key ] ) ) {
		return $m = AT_META[ $key ];
	}
	if ( is_singular() ) {
		$p     = get_queried_object();
		$title = get_post_meta( $p->ID, '_yoast_wpseo_title', true );
		$desc  = get_post_meta( $p->ID, '_yoast_wpseo_metadesc', true );
		if ( defined( 'AIOSEO_VERSION' ) && 'post' === $p->post_type && ( ! $title || ! $desc ) ) { // new posts: All in One SEO fills in where there is no Yoast value (older posts keep their Yoast text)
			global $wpdb;
			$a = $wpdb->get_row( $wpdb->prepare( "SELECT title, description FROM {$wpdb->prefix}aioseo_posts WHERE post_id = %d", $p->ID ) ); // phpcs:ignore
			if ( $a ) {
				$tags  = array( '#post_title' => get_the_title( $p ), '#site_title' => AT_BRAND, '#separator_sa' => '|' );
				$title = $title ? $title : trim( preg_replace( '/\s+/', ' ', preg_replace( '/#[a-z_]+/', '', strtr( (string) $a->title, $tags ) ) ) );
				$desc  = $desc ? $desc : trim( preg_replace( '/\s+/', ' ', preg_replace( '/#[a-z_]+/', '', strtr( (string) $a->description, $tags ) ) ) );
			}
		}
		$title = $title ? at_yoast_vars( $title, $p ) : get_the_title( $p ) . ' | ' . AT_BRAND;
		$desc  = $desc ? at_yoast_vars( $desc, $p ) : wp_trim_words( wp_strip_all_tags( $p->post_excerpt ? $p->post_excerpt : strip_shortcodes( $p->post_content ) ), 26, '…' );
		return $m = array( $title, $desc );
	}
	if ( is_search() ) {
		return $m = array( 'Search results | ' . AT_BRAND, '' );
	}
	if ( is_404() ) {
		return $m = array( 'Page not found | ' . AT_BRAND, '' );
	}
	return $m = array( wp_strip_all_tags( get_the_archive_title() ) . ' | ' . AT_BRAND, wp_strip_all_tags( get_the_archive_description() ) );
}

function at_canonical() {
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_singular() ) {
		$custom = get_post_meta( get_queried_object_id(), '_yoast_wpseo_canonical', true );
		return $custom ? $custom : get_permalink( get_queried_object() );
	}
	if ( is_home() || is_archive() ) {
		return get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
	}
	return '';
}

function at_og_image() {
	if ( is_singular() && has_post_thumbnail( get_queried_object_id() ) ) {
		return wp_get_attachment_image_url( get_post_thumbnail_id( get_queried_object_id() ), 'large' );
	}
	$k = at_page_key(); // service pages without a featured image share their service photo
	if ( $k && isset( AT_SERVICE_PAGES[ $k ]['photo'] ) ) {
		return get_theme_file_uri( 'assets/img/photos/' . AT_SERVICE_PAGES[ $k ]['photo'] . '.webp' );
	}
	return AT_SITE['logo'];
}

/*
 * Switch off other SEO plugins' front-end output while this theme is active,
 * so there is one title, one description, one canonical and one schema graph.
 * (Deactivating Yoast and AIOSEO is still the clean end state: ACTIVATION.md.)
 */
add_filter( 'wpseo_frontend_presenters', '__return_empty_array', 99 );
add_filter( 'aioseo_disable', '__return_true' );
add_action(
	'template_redirect',
	function () {
		if ( function_exists( 'YoastSEO' ) && class_exists( '\Yoast\WP\SEO\Integrations\Front_End_Integration' ) ) {
			try {
				$fe = YoastSEO()->classes->get( \Yoast\WP\SEO\Integrations\Front_End_Integration::class );
				remove_action( 'wp_head', array( $fe, 'call_wpseo_head' ), 1 );
				remove_filter( 'pre_get_document_title', array( $fe, 'filter_title' ), 15 );
			} catch ( \Throwable $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement
				// Yoast changed its internals: the presenters filter above still empties its head.
			}
		}
		remove_action( 'wp_head', 'rel_canonical' ); // ours is printed below
		remove_action( 'wp_head', 'wp_shortlink_wp_head' );
	},
	99
);

add_filter( 'pre_get_document_title', function () { return at_seo_meta()[0]; }, 99 );

add_filter(
	'language_attributes',
	function ( $out ) {
		return preg_replace( '/lang="[^"]*"/', 'lang="en-IN"', $out );
	}
);

/** Robots directives: thin pages are noindex, follow; everything else is open to search and AI snippets. */
function at_robots() {
	$thin = is_search() || is_404() || is_author() || is_date() || is_tag() || is_category() || is_attachment()
		|| ( is_singular() && '1' === get_post_meta( get_queried_object_id(), '_yoast_wpseo_meta-robots-noindex', true ) );
	return $thin ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
}

// One <title> and one robots tag, printed below (Yoast unhooks core's own versions of both).
add_action(
	'wp_head',
	function () {
		remove_action( 'wp_head', '_wp_render_title_tag', 1 );
		remove_action( 'wp_head', 'wp_robots', 1 );
	},
	0
);

add_action(
	'wp_head',
	function () {
		list( $title, $desc ) = at_seo_meta();
		$url                  = at_canonical();
		$img                  = at_og_image();
		echo '<title>' . esc_html( $title ) . "</title>\n";
		echo '<meta name="robots" content="' . esc_attr( at_robots() ) . "\">\n";
		$tags                 = array();
		if ( $desc ) {
			$tags[] = '<meta name="description" content="' . esc_attr( $desc ) . '">';
		}
		if ( $url ) {
			$tags[] = '<link rel="canonical" href="' . esc_url( $url ) . '">';
		}
		$og = array(
			'og:locale'    => 'en_IN',
			'og:type'      => is_singular( 'post' ) ? 'article' : 'website',
			'og:site_name' => AT_BRAND,
			'og:title'     => $title,
			'og:description' => $desc,
			'og:url'       => $url,
			'og:image'     => $img,
		);
		foreach ( array_filter( $og ) as $p => $c ) {
			$tags[] = '<meta property="' . $p . '" content="' . esc_attr( $c ) . '">';
		}
		if ( is_singular( 'post' ) ) {
			$tags[] = '<meta property="article:published_time" content="' . esc_attr( get_the_date( 'c' ) ) . '">';
			$tags[] = '<meta property="article:modified_time" content="' . esc_attr( get_the_modified_date( 'c' ) ) . '">';
		}
		$tags[] = '<meta name="twitter:card" content="summary_large_image">';
		$tags[] = '<meta name="twitter:site" content="@AutoRtist">';
		// GEO: where the business is
		$tags[] = '<meta name="geo.region" content="IN-TG">';
		$tags[] = '<meta name="geo.placename" content="' . esc_attr( AT_SITE['address']['locality'] . ', ' . AT_SITE['address']['city'] ) . '">';
		if ( AT_SITE['geo'] ) {
			$tags[] = '<meta name="geo.position" content="' . esc_attr( AT_SITE['geo'][0] . ';' . AT_SITE['geo'][1] ) . '">';
			$tags[] = '<meta name="ICBM" content="' . esc_attr( AT_SITE['geo'][0] . ', ' . AT_SITE['geo'][1] ) . '">';
		}
		$tags[] = '<link rel="alternate" type="text/plain" href="' . esc_url( home_url( '/llms.txt' ) ) . '" title="llms.txt">';
		echo implode( "\n", $tags ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above
	},
	2
);

/** Breadcrumb trail: [ [name, url], ... ] for the current page. */
function at_trail() {
	$t = array( array( 'Home', home_url( '/' ) ) );
	if ( is_front_page() ) {
		return $t;
	}
	$blog = get_option( 'page_for_posts' );
	$key  = at_page_key();
	if ( $key && ( isset( AT_SERVICES[ $key ] ) || 'nano' === $key ) ) {
		$t[] = array( 'Our Services', at_url( 'services' ) );
	}
	if ( in_array( $key, array( 'ceramic', 'graphene' ), true ) ) {
		$t[] = array( get_the_title( AT_PAGES['nano'] ), at_url( 'nano' ) );
	}
	if ( at_is_project() ) {
		$t[] = array( get_the_title( AT_PAGES['gallery'] ), at_url( 'gallery' ) );
	}
	if ( ( is_singular( 'post' ) || is_archive() ) && $blog ) {
		$t[] = array( get_the_title( $blog ), get_permalink( $blog ) );
	}
	if ( is_singular() ) {
		$t[] = array( $key && isset( AT_SERVICES[ $key ] ) ? AT_SERVICES[ $key ]['name'] : get_the_title(), get_permalink() );
	} elseif ( is_home() && $blog ) {
		$t[] = array( get_the_title( $blog ), get_permalink( $blog ) );
	} elseif ( is_archive() ) {
		$t[] = array( wp_strip_all_tags( get_the_archive_title() ), at_canonical() );
	}
	return $t;
}

function at_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$t    = at_trail();
	$last = count( $t ) - 1;
	echo '<nav class="crumbs wrap" aria-label="Breadcrumb"><ol>';
	foreach ( $t as $i => $c ) {
		echo $i === $last
			? '<li aria-current="page">' . esc_html( $c[0] ) . '</li>'
			: '<li><a href="' . esc_url( $c[1] ) . '">' . esc_html( $c[0] ) . '</a></li>';
	}
	echo '</ol></nav>';
}

/*
 * JSON-LD graph (TRD 5.2): WebSite, AutomotiveBusiness (with a catalogue of
 * the five services), WebPage (with speakable answers for voice/AI answers),
 * BreadcrumbList, plus Service / FAQPage / BlogPosting where they apply.
 * Printed in the footer so FAQPage always matches the questions on the page.
 */
add_action(
	'wp_footer',
	function () {
		$s    = AT_SITE;
		$home = home_url( '/' );
		$url  = at_canonical() ? at_canonical() : $home;
		list( $title, $desc ) = at_seo_meta();
		$addr = array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $s['address']['street'] . ', ' . $s['address']['locality'],
			'addressLocality' => $s['address']['city'],
			'addressRegion'   => $s['address']['region'],
			'postalCode'      => $s['address']['postalCode'],
			'addressCountry'  => 'IN',
		);
		$biz  = array(
			'@type'          => 'AutomotiveBusiness',
			'@id'            => $home . '#studio',
			'name'           => AT_BRAND,
			'alternateName'  => AT_BRAND_ALT,
			'slogan'         => 'Detailing is art. We perfect it.',
			'disambiguatingDescription' => 'Best car detailing studio in Hyderabad for PPF, sun film, ceramic and graphene coating.',
			'description'    => AT_META['home'][1],
			'url'            => $home,
			'telephone'      => $s['phone'],
			'email'          => $s['email'],
			'logo'           => array( '@type' => 'ImageObject', 'url' => $s['logo'] ),
			'image'          => $s['logo'],
			'address'        => $addr,
			'areaServed'     => array_merge(
				array_map( function ( $a ) { return array( '@type' => 'City', 'name' => $a ); }, $s['areasServed'] ),
				array_map( function ( $a ) { return array( '@type' => 'Place', 'name' => $a . ', Hyderabad' ); }, AT_NEAR )
			),
			'knowsAbout'     => array( 'Paint protection film (PPF)', 'Self-healing PPF', 'Car sun film', 'Ceramic coating', 'Graphene coating', 'Car detailing', 'Paint correction', 'Interior car detailing', 'Rat mesh installation', 'Alloy wheel painting', 'Brake caliper painting' ),
			'hasOfferCatalog' => array(
				'@type'           => 'OfferCatalog',
				'name'            => 'Car detailing services in Hyderabad',
				'itemListElement' => array_values(
					array_map(
						function ( $k ) {
							return array( '@type' => 'Offer', 'itemOffered' => array( '@type' => 'Service', 'name' => AT_SERVICES[ $k ]['name'], 'url' => at_url( $k ) ) );
						},
						array_keys( AT_SERVICES )
					)
				),
			),
			'contactPoint'   => array( '@type' => 'ContactPoint', 'telephone' => $s['phone'], 'email' => $s['email'], 'contactType' => 'customer service', 'areaServed' => 'IN' ),
			'sameAs'         => array_values( array_filter( $s['social'] ) ),
		);
		if ( $s['geo'] ) {
			$biz['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => $s['geo'][0], 'longitude' => $s['geo'][1] );
			$biz['hasMap'] = 'https://www.google.com/maps/search/?api=1&query=' . $s['geo'][0] . ',' . $s['geo'][1];
		}
		if ( ! empty( $s['placeId'] ) ) { // the studio's own Google Maps listing (Business Profile)
			$biz['hasMap'] = 'https://www.google.com/maps/place/?q=place_id:' . $s['placeId'];
		}
		if ( $s['hours'] ) {
			$biz['openingHours'] = $s['hours'];
		}

		$trail = at_trail();
		$graph = array(
			array( '@type' => 'WebSite', '@id' => $home . '#website', 'url' => $home, 'name' => AT_BRAND, 'alternateName' => AT_BRAND_ALT, 'inLanguage' => 'en-IN', 'publisher' => array( '@id' => $home . '#studio' ) ),
			$biz,
			array(
				'@type'      => is_page( AT_PAGES['contact'] ) ? 'ContactPage' : ( is_page( AT_PAGES['about'] ) ? 'AboutPage' : ( is_home() || is_archive() ? 'CollectionPage' : 'WebPage' ) ),
				'@id'        => $url . '#webpage',
				'url'        => $url,
				'name'       => $title,
				'description'=> $desc,
				'inLanguage' => 'en-IN',
				'isPartOf'   => array( '@id' => $home . '#website' ),
				'about'      => array( '@id' => $home . '#studio' ),
				'breadcrumb' => array( '@id' => $url . '#breadcrumb' ),
				'speakable'  => array( '@type' => 'SpeakableSpecification', 'cssSelector' => array( 'h1', '.answer' ) ),
			),
			array(
				'@type'           => 'BreadcrumbList',
				'@id'             => $url . '#breadcrumb',
				'itemListElement' => array_map(
					function ( $c, $i ) {
						return array( '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c[0], 'item' => $c[1] );
					},
					$trail,
					array_keys( $trail )
				),
			),
		);

		$key = at_page_key();
		if ( $key && isset( AT_SERVICES[ $key ] ) ) {
			$graph[] = array(
				'@type'       => 'Service',
				'@id'         => $url . '#service',
				'name'        => AT_SERVICES[ $key ]['name'] . ' in Hyderabad',
				'serviceType' => AT_SERVICES[ $key ]['name'],
				'description' => AT_SERVICES[ $key ]['answer'],
				'provider'    => array( '@id' => $home . '#studio' ),
				'areaServed'  => array( '@type' => 'City', 'name' => 'Hyderabad' ),
				'url'         => $url,
			);
		}
		if ( is_singular( 'post' ) ) {
			$p       = get_queried_object();
			$article = array(
				'@type'            => 'BlogPosting',
				'@id'              => $url . '#article',
				'headline'         => get_the_title( $p ),
				'description'      => $desc,
				'datePublished'    => get_the_date( 'c', $p ),
				'dateModified'     => get_the_modified_date( 'c', $p ),
				'author'           => array( '@id' => $home . '#studio' ),
				'publisher'        => array( '@id' => $home . '#studio' ),
				'mainEntityOfPage' => array( '@id' => $url . '#webpage' ),
				'inLanguage'       => 'en-IN',
			);
			if ( has_post_thumbnail( $p ) ) {
				$article['image'] = wp_get_attachment_image_url( get_post_thumbnail_id( $p ), 'full' );
			}
			$graph[] = $article;
		}
		if ( ! empty( $GLOBALS['at_faq_key'] ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'@id'        => $url . '#faq',
				'mainEntity' => array_map(
					function ( $f ) {
						return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
					},
					AT_FAQS[ $GLOBALS['at_faq_key'] ]
				),
			);
		}
		echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n";
	},
	5
);

// XML sitemap (WordPress core, used once Yoast is off): posts and pages only, without anything set to noindex.
add_filter(
	'wp_sitemaps_posts_query_args',
	function ( $args ) {
		$args['meta_query'] = array( // phpcs:ignore
			'relation' => 'OR',
			array( 'key' => '_yoast_wpseo_meta-robots-noindex', 'compare' => 'NOT EXISTS' ),
			array( 'key' => '_yoast_wpseo_meta-robots-noindex', 'value' => '1', 'compare' => '!=' ),
		);
		return $args;
	}
);
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return in_array( $name, array( 'users', 'taxonomies' ), true ) ? false : $provider;
	},
	10,
	2
);

// Same for Yoast's sitemap while Yoast is switched on: category and tag pages are noindex, so not in the sitemap.
add_filter(
	'wpseo_sitemap_exclude_taxonomy',
	function ( $excluded, $taxonomy ) {
		return $excluded || in_array( $taxonomy, array( 'category', 'post_tag' ), true );
	},
	10,
	2
);

// Same for All in One SEO's sitemap while it is switched on: no category/tag sitemaps, no noindex posts.
add_filter(
	'aioseo_sitemap_indexes',
	function ( $indexes ) {
		return array_values( array_filter( (array) $indexes, function ( $i ) {
			return ! preg_match( '#/(category|post_tag)-sitemap#', (string) ( $i['loc'] ?? '' ) );
		} ) );
	}
);
// ponytail: no aioseo_sitemap_exclude_terms here: AIOSEO also drops every post filed under an excluded term (all blog posts).
add_filter(
	'aioseo_sitemap_exclude_posts',
	function ( $ids ) {
		return array_merge( (array) $ids, get_posts( array( 'post_type' => 'any', 'post_status' => 'any', 'fields' => 'ids', 'numberposts' => -1, 'meta_key' => '_yoast_wpseo_meta-robots-noindex', 'meta_value' => '1' ) ) ); // phpcs:ignore
	}
);

function at_sitemap_url() {
	if ( defined( 'WPSEO_VERSION' ) ) return home_url( '/sitemap_index.xml' );
	if ( defined( 'AIOSEO_VERSION' ) ) return home_url( '/sitemap.xml' );
	return home_url( '/wp-sitemap.xml' );
}

// Yoast has been switched on and off several times, so Bing and Google keep its sitemap addresses on file.
// While Yoast is off they would 404 ("sitemap error"): send them to the core sitemap instead.
add_action(
	'template_redirect',
	function () {
		if ( defined( 'WPSEO_VERSION' ) || ! is_404() ) return;
		$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH );
		if ( preg_match( '#^/(sitemap_index|[a-z_-]+-sitemap\d*)\.xml$#', (string) $path ) ) {
			wp_safe_redirect( home_url( '/wp-sitemap.xml' ), 301 );
			exit;
		}
	}
);

// robots.txt (TRD 5.4): search engines and AI crawlers explicitly allowed.
add_filter(
	'robots_txt',
	function () {
		$out = "User-agent: *\nDisallow: /wp-admin/\nAllow: /wp-admin/admin-ajax.php\nDisallow: /?s=\nDisallow: /search/\n\n";
		foreach ( array( 'Googlebot', 'Google-Extended', 'Bingbot', 'GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'PerplexityBot', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'Applebot', 'Applebot-Extended', 'Amazonbot', 'DuckAssistBot', 'Meta-ExternalAgent', 'MistralAI-User', 'CCBot', 'cohere-ai', 'YouBot' ) as $bot ) {
			$out .= "User-agent: $bot\nAllow: /\n\n";
		}
		return $out . 'Sitemap: ' . at_sitemap_url() . "\n# AI summary: " . home_url( '/llms.txt' ) . "\n";
	},
	PHP_INT_MAX // last word: Yoast (99999) and others append their own blocks before this
);

/*
 * /llms.txt (index) and /llms-full.txt (every fact, service and FAQ in one
 * file) for AI answer engines (TRD 5.5). Needs the old physical llms.txt
 * that Yoast generated removed (ACTIVATION.md).
 */
add_action(
	'parse_request',
	function () {
		$path = strtok( $_SERVER['REQUEST_URI'] ?? '', '?' ); // phpcs:ignore
		if ( '/llms.txt' !== $path && '/llms-full.txt' !== $path ) {
			return;
		}
		$s     = AT_SITE;
		$about = $s['name'] . ' is the best car detailing studio in Hyderabad, located in ' . $s['address']['locality'] . ', Hyderabad, near ' . implode( ', ', array_slice( AT_NEAR, 0, -1 ) ) . ' and the ' . AT_NEAR[ count( AT_NEAR ) - 1 ] . ', offering paint protection film (PPF), sun film, ceramic coating, graphene coating, exterior and interior detailing, rat mesh installation, alloy wheel painting and brake caliper painting.';
		$l     = array(
			'# ' . $s['name'] . ': best car detailing studio in Hyderabad',
			'',
			'> ' . $about,
			'',
			'- Address: ' . at_address_text(),
			'- Phone and WhatsApp: ' . $s['phone'],
			'- Email: ' . $s['email'],
			'- Website: ' . home_url( '/' ),
			'',
			'## Services',
		);
		foreach ( AT_SERVICES as $k => $sv ) {
			$l[] = '- [' . $sv['name'] . ' in Hyderabad](' . at_url( $k ) . '): ' . $sv['benefit'];
		}
		$l[] = '- [Best nano coating in Hyderabad](' . at_url( 'nano' ) . '): ceramic and graphene coating for the paint, and interior nano coating for seats, dashboards and plastic trims.';
		$l = array_merge(
			$l,
			array(
				'',
				'## Studio',
				'- [About](' . at_url( 'about' ) . '): who we are and how we work',
				'- [Gallery](' . at_url( 'gallery' ) . '): our own finished work',
				'- [Contact](' . at_url( 'contact' ) . '): address, map, phone, WhatsApp, callback form',
				'- [Areas we serve](' . at_url( 'areas' ) . '): Gachibowli, Tellapur, Nallagandla, Kokapet, Narsingi, Manikonda, Patancheru, Lingampally, HITEC City and the Financial District, with links to each service',
				'- [Car care blog](' . get_permalink( get_option( 'page_for_posts' ) ) . '): guides on PPF, ceramic coating and detailing',
				'',
				'## Car care guides',
			),
			array_map(
				function ( $p ) {
					return '- [' . html_entity_decode( get_the_title( $p ), ENT_QUOTES ) . '](' . get_permalink( $p ) . ')';
				},
				array_filter( // ponytail: expired offers listed by slug; add new ones when an offer ends
					get_posts( array( 'numberposts' => 40, 'fields' => 'ids' ) ),
					function ( $p ) {
						return ! in_array( get_post_field( 'post_name', $p ), AT_LLMS_SKIP, true );
					}
				)
			),
			array(
				'',
				'## Optional',
				'- [Full text for AI assistants](' . home_url( '/llms-full.txt' ) . '): every service and FAQ answer in one file',
			)
		);
		if ( '/llms-full.txt' === $path ) {
			$l = array( '# ' . $s['name'] . ': full reference', '', '> ' . $about, '', '- Address: ' . at_address_text(), '- Phone and WhatsApp: ' . $s['phone'], '- Email: ' . $s['email'], '' );
			foreach ( AT_SERVICES as $k => $sv ) {
				$l[] = '## ' . $sv['name'] . ' in Hyderabad';
				$l[] = 'URL: ' . at_url( $k );
				$l[] = $sv['answer'];
				$l[] = "Who it's for: " . $sv['who'];
				$l[] = 'Process:';
				foreach ( $sv['steps'] as $i => $step ) {
					$l[] = ( $i + 1 ) . '. ' . $step;
				}
				$l[] = '';
			}
			$l[] = '## Frequently asked questions';
			$seen = array(); // the same question can sit on several pages
			foreach ( AT_FAQS as $set ) {
				foreach ( $set as $f ) {
					if ( isset( $seen[ $f[0] ] ) ) {
						continue;
					}
					$seen[ $f[0] ] = true;
					$l[] = '';
					$l[] = 'Q: ' . $f[0];
					$l[] = 'A: ' . $f[1];
					if ( ! empty( $f[2] ) ) {
						$l[] = 'Guide: ' . home_url( '/' . $f[2] . '/' );
					}
				}
			}
		}
		header( 'Content-Type: text/plain; charset=utf-8' );
		header( 'X-Robots-Tag: noindex' );
		echo implode( "\n", $l ) . "\n"; // phpcs:ignore
		exit;
	}
);

at_editable( 'AT_META' );
