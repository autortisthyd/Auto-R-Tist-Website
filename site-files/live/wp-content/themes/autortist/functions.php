<?php
/**
 * Autortist (Auto-R-tist) theme (2026 rebuild). Built from the project pack:
 * PRD.md, DESIGN.md, TRD.md, CONTENT_SPEC.md.
 *
 * Content lives in inc/site.php (facts) and inc/content.php (copy + FAQs).
 * Facts set to null there are unconfirmed by the client and are not printed.
 */

require __DIR__ . '/inc/edits.php'; // owner edits from WP Admin > Autortist
require __DIR__ . '/inc/site.php';
require __DIR__ . '/inc/content.php';
require __DIR__ . '/inc/seo.php'; // titles, meta, schema, robots.txt, sitemap, llms.txt

/*
 * Page IDs on auto-r-tist.com -> theme template. Templates are picked by ID,
 * not slug, so they work before and after the slugs are renamed.
 */
const AT_PAGES = array(
	'home'       => 257,
	'services'   => 30,
	'ppf'        => 784,
	'sunfilm'    => 1916, // draft (was Interior Detailing, reused 2026-11-04)
	'ceramic'    => 786,
	'nano'       => 2200, // Nano Coating hub (ceramic + graphene + interior), 2026-11-09
	'graphene'   => 1922, // draft, 2026-11-04
	'detailing'  => 1917, // draft (was Full Car Detailing, reused 2026-11-04)
	'ratmesh'    => 1923, // draft, 2026-11-04
	'alloy'      => 1924, // draft, 2026-11-04; alloy only since 2026-11-07
	'caliper'    => 2107, // draft, 2026-11-07 (split from alloy)
	// 788 /paint-correction/ is no longer a theme page: 301 it to 'detailing' at activation.
	'gallery'    => 34,
	'testimonials' => 2060, // draft, 2026-11-06 (deploy/create_testimonials_page.py)
	'about'      => 36,
	'contact'    => 40,
	'areas'      => 2400, // Areas we serve (local keywords -> service pages), 2026-11-12
	'privacy'    => 3,
	'terms'      => 1944, // draft, 2026-11-05
);

function at_url( $key, $hash = '' ) {
	return get_permalink( AT_PAGES[ $key ] ) . ( $hash ? '#' . $hash : '' );
}

function at_page_key() {
	return is_page() ? array_search( get_queried_object_id(), AT_PAGES, true ) : false;
}

/** A car case study = a child page of the Gallery page (templates/project.php). */
function at_is_project() {
	return is_page() && wp_get_post_parent_id( get_queried_object_id() ) === AT_PAGES['gallery'];
}

/** Visitors see published case studies; editors also see drafts (to preview samples and new ones). */
/**
 * The "before" photo of a case study: an image uploaded to that page (Add Media while editing it)
 * whose title or file name contains "before". The featured image is the "after". 0 = none.
 */
function at_before_image( $post_id ) {
	$thumb = (int) get_post_thumbnail_id( $post_id );
	foreach ( get_children( array( 'post_parent' => $post_id, 'post_type' => 'attachment', 'post_mime_type' => 'image', 'orderby' => 'menu_order date', 'order' => 'ASC' ) ) as $a ) {
		if ( $a->ID !== $thumb && preg_match( '/before/i', $a->post_title . ' ' . basename( (string) get_attached_file( $a->ID ) ) ) ) {
			return $a->ID;
		}
	}
	return 0;
}

/**
 * Testimonial videos on a page, newest first: uploads attached to it (caption = "Name, car and service"),
 * then YouTube links in its content, one per line ("https://youtu.be/abc123 | Name, car").
 */
function at_testimonials( $page_id ) {
	$videos = array();
	foreach ( get_children( array( 'post_parent' => $page_id, 'post_type' => 'attachment', 'post_mime_type' => 'video', 'orderby' => 'menu_order date', 'order' => 'DESC' ) ) as $v ) {
		$meta     = wp_get_attachment_metadata( $v->ID );
		$videos[] = array(
			'id'   => $v->ID,
			'src'  => wp_get_attachment_url( $v->ID ),
			'cap'  => trim( (string) wp_get_attachment_caption( $v->ID ) ),
			'tall' => ! empty( $meta['height'] ) && $meta['height'] > ( $meta['width'] ?? 0 ), // phone/reel video (9:16)
		);
	}
	$seen = array();
	foreach ( preg_split( '/\R/', wp_strip_all_tags( (string) get_post_field( 'post_content', $page_id ) ) ) as $line ) {
		if ( preg_match( '#(?:youtube\.com/(?:watch\?(?:.*&)?v=|(shorts)/|embed/|live/)|youtu\.be/)([A-Za-z0-9_-]{11})\S*(.*)#i', $line, $m ) && ! isset( $seen[ $m[2] ] ) ) {
			$seen[ $m[2] ] = true;
			$videos[]      = array( 'yt' => $m[2], 'cap' => trim( $m[3], " \t|-" ), 'tall' => '' !== $m[1] ); // Shorts = 9:16
		}
	}
	return $videos;
}

/** Ended Diwali offer article (already hidden from Google): send anyone who still has the link to the home page. */
add_action(
	'template_redirect',
	function () {
		if ( is_singular( 'post' ) && 'best-detailing-studio-in-hyderabad' === get_post_field( 'post_name', get_queried_object_id() ) ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	},
	1
);

/** Blog posts moved to the Gallery as case studies: the old /slug/ URL 301s to /gallery/slug/. */
add_action(
	'template_redirect',
	function () {
		if ( ! is_404() ) {
			return;
		}
		$slug = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		if ( '' === $slug || false !== strpos( $slug, '/' ) ) {
			return;
		}
		$gone = array( 'ppf-plotter-professional-installation' => 'ppf' ); // deleted article => service page key
		if ( isset( $gone[ $slug ] ) ) {
			wp_safe_redirect( at_url( $gone[ $slug ] ), 301 );
			exit;
		}
		$p = get_page_by_path( get_page_uri( AT_PAGES['gallery'] ) . '/' . sanitize_title( $slug ), OBJECT, 'page' );
		if ( $p && 'publish' === $p->post_status ) {
			wp_safe_redirect( get_permalink( $p ), 301 );
			exit;
		}
	},
	1
);

function at_project_status() {
	return current_user_can( 'edit_pages' ) ? array( 'publish', 'draft', 'pending', 'private' ) : 'publish';
}

add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'custom-logo' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_image_size( 'at-card', 800, 600, true );
		add_image_size( 'at-thumb', 900, 600, true );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$v = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'autortist', get_stylesheet_uri(), array(), $v );
		wp_enqueue_script( 'autortist', get_theme_file_uri( 'assets/site.js' ), array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_dequeue_style( 'wp-block-library' ); // no block content in this theme's own pages
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
		if ( is_singular( 'post' ) || at_is_project() ) {
			wp_enqueue_style( 'wp-block-library' ); // articles and case studies are written in the block editor
		}
	},
	20
);

add_action(
	'wp_head',
	function () {
		$f = get_theme_file_uri( 'fonts/' );
		echo '<link rel="preload" href="' . esc_url( $f . 'hanken-grotesk.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<link rel="preload" href="' . esc_url( $f . 'instrument-serif.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
		echo '<link rel="preload" href="' . esc_url( $f . 'instrument-serif-italic.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n"; // the home H1's <em>: without it the headline repaints late (LCP)
		echo '<meta name="theme-color" content="#F6EFE3">' . "\n";
		// Site opening (garage door, #intro in header.php): homepage only, once per load (a refresh or an
		// arrival from outside the site), not when clicking back to it from our own pages; never with reduced motion.
		if ( is_front_page() ) echo "<script data-no-optimize=\"1\" data-no-defer=\"1\">try{var n=performance.getEntriesByType('navigation')[0],r=n&&n.type==='reload',x=!document.referrer||new URL(document.referrer).host!==location.host||document.referrer.indexOf('/wp-admin/')>0;if((r||x)&&!matchMedia('(prefers-reduced-motion: reduce)').matches)document.documentElement.classList.add('intro')}catch(e){}</script>\n";
	},
	1
);

/*
 * Elementor Pro: the old header (#11), footer (#239) and single-post (#1520)
 * templates apply to the whole site. Registering the header/footer locations
 * stops Elementor from swapping in its header/footer, and the last
 * template_include filter puts back this theme's own template wherever
 * Elementor (or its "elementor_header_footer" page template) took over.
 */
add_action(
	'elementor/theme/register_locations',
	function ( $manager ) {
		$manager->register_location( 'header' );
		$manager->register_location( 'footer' );
	}
);

add_filter(
	'template_include',
	function ( $template ) {
		$key = at_page_key();
		if ( $key ) {
			return get_theme_file_path( isset( AT_SERVICES[ $key ] ) ? 'templates/service.php' : "templates/$key.php" );
		}
		if ( at_is_project() ) {
			return get_theme_file_path( 'templates/project.php' );
		}
		if ( 0 === strpos( wp_normalize_path( $template ), wp_normalize_path( get_stylesheet_directory() ) ) ) {
			return $template;
		}
		if ( is_404() ) {
			return get_theme_file_path( '404.php' );
		}
		return get_theme_file_path( is_singular() ? 'singular.php' : 'index.php' );
	},
	PHP_INT_MAX
);

/*
 * On the front end, the pages this theme draws are not Elementor pages any
 * more, so Elementor must not load their old page CSS, kit fonts and widget
 * assets. Their Elementor data stays in the database untouched (switching
 * back to Hello Elementor brings the old pages back) and the editor still
 * opens them.
 */
add_filter(
	'get_post_metadata',
	function ( $value, $post_id, $key ) {
		if ( '_elementor_edit_mode' === $key && ! is_admin() && ! isset( $_GET['elementor-preview'] ) && in_array( (int) $post_id, AT_PAGES, true ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			return array( '' );
		}
		return $value;
	},
	10,
	3
);

/*
 * Elementor Pro still enqueues the assets of the old header/footer/single
 * templates (carousels, animations, kit Google Fonts...) even though this
 * theme never prints them. Drop every Elementor/ElementsKit/Google Fonts
 * asset except what the enquiry form needs, and those only on pages with
 * the form (home, contact). Runs just before each print.
 * ponytail: matched on file paths; if Elementor renames its form assets the
 * form loses styling/JS, so re-check the home form after Elementor updates.
 */
function at_prune_elementor_assets() {
	if ( is_admin() || isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		return;
	}
	$form = in_array( at_page_key(), array( 'home', 'contact' ), true );
	$tid  = (int) get_option( 'autortist_form_template' );
	$drop = '#elementor|pro-elements|elementskit|fonts\.googleapis' . ( AT_SITE['instagramShortcode'] ? '' : '|/instagram-feed/' ) . '#'; // Instagram Feed plugin CSS only when its shortcode is used (inc/site.php)
	$keep = $form ? "#elementor/assets/css/frontend|widget-form|/elementor/css/(post-$tid|base-)|eicons|/assets/js/(webpack(-pro)?\.runtime|frontend-modules|frontend|elements-handlers)\.min\.js#" : '#^$#';
	foreach ( array( wp_styles(), wp_scripts() ) as $deps ) {
		foreach ( $deps->queue as $h ) {
			$src = isset( $deps->registered[ $h ] ) ? (string) $deps->registered[ $h ]->src : '';
			if ( preg_match( $drop, $src ) && ! preg_match( $keep, $src ) ) {
				$deps->dequeue( $h );
			}
		}
	}
}
add_action( 'wp_print_styles', 'at_prune_elementor_assets', 1 );
add_action( 'wp_print_scripts', 'at_prune_elementor_assets', 1 );
add_action( 'wp_print_footer_scripts', 'at_prune_elementor_assets', 1 );

// Home with the hero video: the header floats over the video until you scroll (style.css, site.js).
add_filter(
	'body_class',
	function ( $classes ) {
		if ( 'home' === at_page_key() && AT_SITE['heroVideo'] ) {
			$classes[] = 'video-hero';
		}
		return $classes;
	}
);

// Elementor's Default Kit styles hang off this body class; the theme has its own.
add_filter(
	'body_class',
	function ( $classes ) {
		return array_filter(
			$classes,
			function ( $c ) {
				return 0 !== strpos( $c, 'elementor-kit-' );
			}
		);
	},
	99
);

/**
 * The enquiry form: the site's existing Elementor Pro form (Name, Phone, Car,
 * Service, Note, privacy tick), copied unchanged into one Elementor template by
 * deploy/stage1.php. Submissions still go Elementor -> email action ->
 * mu-plugins/autortist-whatsapp-mail.php -> BeepMate -> WhatsApp, and are kept
 * in WP Admin > Elementor > Submissions. Print it at most once per page.
 */
function at_enquiry_form() {
	$id = (int) get_option( 'autortist_form_template' );
	if ( $id && class_exists( '\Elementor\Plugin' ) && 'publish' === get_post_status( $id ) ) {
		echo '<div class="at-form">' . \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $id, true ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- Elementor output
		return;
	}
	// Fallback if Elementor or the template is missing: straight to WhatsApp.
	echo '<p class="at-form-fallback">Send us your name, car model and the service you need on WhatsApp and we will call you back.</p>';
	at_whatsapp_button( 'btn btn-primary' );
}

function at_wa_link( $text = 'Hi Autortist (Auto-R-tist), I\'d like to know more about your services.' ) {
	return 'https://wa.me/' . AT_SITE['whatsapp'] . '?text=' . rawurlencode( $text );
}

function at_icon( $name ) {
	$paths = array(
		'whatsapp' => 'M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2Zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3a.5.5 0 0 0 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6a2.7 2.7 0 0 0 1.8-1.3 2.2 2.2 0 0 0 .1-1.3c0-.1-.2-.2-.4-.3Z',
		'phone'    => 'M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .6 3.6 1 1 0 0 1-.3 1Z',
		'mail'     => 'M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm9 7.6L4 7.5V17h16V7.5l-8 5.1ZM4.6 7l7.4 4.7L19.4 7H4.6Z',
		'pin'      => 'M12 2a7 7 0 0 1 7 7c0 5.2-7 13-7 13S5 14.2 5 9a7 7 0 0 1 7-7Zm0 4.5A2.5 2.5 0 1 0 12 11.5 2.5 2.5 0 0 0 12 6.5Z',
		'arrow'    => 'M13.2 5.3 19.9 12l-6.7 6.7-1.4-1.4 4.3-4.3H4v-2h12.1l-4.3-4.3 1.4-1.4Z',
		'check'    => 'm9.5 16.2-4.2-4.2-1.4 1.4 5.6 5.6 12-12-1.4-1.4L9.5 16.2Z',
		'cross'    => 'M18.3 7.1 13.4 12l4.9 4.9-1.4 1.4-4.9-4.9-4.9 4.9-1.4-1.4 4.9-4.9-4.9-4.9 1.4-1.4 4.9 4.9 4.9-4.9 1.4 1.4Z',
		'insta'    => 'M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5Zm0 2a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3H7Zm5 3.5a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9Zm0 2a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm5.3-3.6a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4Z',
		'fb'       => 'M14 8.5V6.8c0-.8.2-1.3 1.4-1.3H17V2.3A22 22 0 0 0 14.6 2C12.2 2 10.6 3.5 10.6 6.2v2.3H8V12h2.6v10H14V12h2.7l.4-3.5H14Z',
		'x'        => 'M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.3L5.3 21H2.2l7.2-8.3L1.8 3h6.4l4.4 5.8L17.8 3Zm-1.1 16.2h1.7L7.4 4.7H5.6l11.1 14.5Z',
		'play'     => 'M8 5v14l11-7L8 5Z',
		'yt'       => 'M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8A26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15.2V8.8l5.5 3.2-5.5 3.2Z',
		'star'     => 'm12 17.3-6.2 3.7 1.6-7L2 9.3l7.2-.6L12 2l2.8 6.7 7.2.6-5.4 4.7 1.6 7L12 17.3Z',
	);
	return '<svg class="icon" viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false"><path fill="currentColor"' . ( 'yt' === $name ? ' fill-rule="evenodd"' : '' ) . ' d="' . $paths[ $name ] . '"/></svg>'; // yt: the play triangle is cut out
}

function at_whatsapp_button( $class = 'btn btn-ink', $label = '' ) {
	$label = $label ? $label : at_t( 'WhatsApp us' );
	echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( at_wa_link() ) . '" target="_blank" rel="noopener" data-track="whatsapp">' . at_icon( 'whatsapp' ) . '<span>' . esc_html( $label ) . '</span></a>'; // phpcs:ignore WordPress.Security.EscapeOutput -- static svg
}

/** The studio on Google: the review link once the client gives it, else a Maps search for the listing. */
function at_google_url() {
	if ( AT_SITE['googleReviews'] ) {
		return AT_SITE['googleReviews'];
	}
	$pid = at_place_id();
	return $pid ? 'https://www.google.com/maps/place/?q=place_id:' . rawurlencode( $pid ) : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( AT_SITE['name'] . ', ' . at_address_text() );
}

/** Google place ID of the studio, from the Trustindex connection (empty if not connected). */
function at_place_id() {
	$d = get_option( 'trustindex-google-page-details' );
	$d = is_array( $d ) ? $d : json_decode( (string) $d, true );
	return is_array( $d ) && ! empty( $d['id'] ) ? (string) $d['id'] : '';
}

/**
 * Google reviews kept in sync by the Trustindex plugin (its table
 * {prefix}trustindex_google_reviews), shaped for parts/reviews.php:
 * average, count, a word for the rating, every review with a comment
 * (newest first) and links to read and write reviews.
 * Review text comes from Google users: always escaped on output.
 * ponytail: reads the plugin's table directly; if Trustindex changes its
 * schema the section falls back to the plain "read our reviews" link.
 */
function at_reviews() {
	static $out = null;
	if ( null !== $out ) {
		return $out;
	}
	global $wpdb;
	$t   = $wpdb->prefix . 'trustindex_google_reviews';
	$out = array();
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t ) ) !== $t ) {
		return $out;
	}
	$rows = $wpdb->get_results( "SELECT user, text, rating, date FROM $t WHERE hidden = 0 ORDER BY date DESC", ARRAY_A ); // phpcs:ignore WordPress.DB
	if ( ! $rows ) {
		return $out;
	}
	$avg    = array_sum( array_column( $rows, 'rating' ) ) / count( $rows );
	$all = array();
	foreach ( $rows as $r ) {
		if ( trim( $r['text'] ) !== '' ) {
			$all[] = array(
				'user'   => $r['user'],
				'text'   => trim( $r['text'] ),
				'rating' => (int) round( $r['rating'] ),
				'when'   => sprintf( '%s ago', human_time_diff( strtotime( $r['date'] ), time() ) ),
			);
		}
	}
	$pid = at_place_id();
	$out = array(
		'all'   => $all,
		'avg'   => $avg,
		'count' => count( $rows ),
		'label' => $avg >= 4.5 ? at_t( 'Excellent' ) : ( $avg >= 4 ? at_t( 'Very good' ) : at_t( 'Good' ) ),
		'read'  => at_google_url(),
		'write' => $pid ? 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $pid ) : at_google_url(),
	);
	return $out;
}

function at_address_text() {
	$a = AT_SITE['address'];
	return "{$a['street']}, {$a['locality']}, {$a['city']}, {$a['region']} {$a['postalCode']}";
}

function at_directions_url() {
	return 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( AT_SITE['name'] . ', ' . at_address_text() );
}

/** FAQ accordion (works without JS) + collects the questions for FAQPage schema. Optional 3rd item: blog post slug, linked as "Read the guide". */
function at_faqs( $key, $heading = '' ) {
	$heading = $heading ? $heading : at_t( 'Frequently asked questions' );
	$GLOBALS['at_faq_key'] = $key;
	echo '<section class="section faq" aria-labelledby="faq-h"><div class="wrap narrow">';
	echo '<h2 id="faq-h">' . esc_html( $heading ) . '</h2><div class="faq-list">';
	foreach ( AT_FAQS[ $key ] as $i => $f ) {
		$more = ! empty( $f[2] ) ? get_page_by_path( $f[2], OBJECT, 'post' ) : null; // blog guide on this question
		if ( ! $more && ! empty( $f[2] ) ) { // or a case study moved to the Gallery
			$more = get_page_by_path( get_page_uri( AT_PAGES['gallery'] ) . '/' . $f[2], OBJECT, 'page' );
		}
		$more = $more && 'publish' === $more->post_status ? ' <a class="faq-more" href="' . esc_url( get_permalink( $more ) ) . '">Read the guide: ' . esc_html( get_the_title( $more ) ) . '</a>' : '';
		echo '<details' . ( 0 === $i ? ' open' : '' ) . '><summary>' . esc_html( $f[0] ) . '</summary><p>' . esc_html( $f[1] ) . $more . '</p></details>';
	}
	echo '</div></div></section>';
}

function at_cta_band( $title = '', $text = '' ) {
	$title = $title ? $title : at_t( 'Ready to protect your car?' );
	$text  = $text ? $text : at_t( 'Tell us your car model and the service you want. We reply on WhatsApp with a quote.' );
	?>
	<section class="cta-band">
		<div class="wrap cta-inner">
			<div>
				<h2 class="beaded"><?php echo esc_html( $title ); ?><span class="beads" aria-hidden="true"></span></h2>
				<p><?php echo esc_html( $text ); ?></p>
			</div>
			<div class="btn-row">
				<a class="btn btn-primary" href="<?php echo esc_url( at_url( 'contact', 'quote' ) ); ?>">Get free quote</a>
				<?php at_whatsapp_button( 'btn btn-outline-light' ); ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * A theme photo (assets/img/photos/<key>.webp, credits in AT_PHOTOS) in a
 * garage "bay" frame: bolted corners, credit underneath.
 */
function at_photo( $key, $alt, $eager = false ) {
	$file = "assets/img/photos/$key.webp";
	list( $w, $h ) = getimagesize( get_theme_file_path( $file ) );
	list( $by, $lic, $src ) = AT_PHOTOS[ $key ];
	printf(
		'<figure class="bay"><span class="bay-frame"><img src="%s" width="%d" height="%d" alt="%s" decoding="async"%s></span><figcaption>Photo: <a href="%s" target="_blank" rel="noopener">%s</a>, %s</figcaption></figure>',
		esc_url( get_theme_file_uri( $file ) ),
		(int) $w,
		(int) $h,
		esc_attr( $alt ),
		$eager ? ' fetchpriority="high"' : ' loading="lazy"',
		esc_url( $src ),
		esc_html( $by ),
		esc_html( $lic )
	);
}

/** Photo cards linking to service pages. */
function at_service_cards( $keys ) {
	echo '<ul class="svc-cards' . ( count( $keys ) === count( AT_SERVICES ) ? ' all' : '' ) . '">';
	foreach ( $keys as $k ) {
		printf(
			'<li><a href="%s"><span class="svc-photo"><img src="%s" width="600" height="400" loading="lazy" decoding="async" alt="%s"></span><span class="svc-name">%s</span><span class="svc-benefit">%s</span><span class="svc-go">Learn more %s</span></a></li>',
			esc_url( at_url( $k ) ),
			esc_url( get_theme_file_uri( 'assets/img/photos/' . AT_SERVICE_PAGES[ $k ]['photo'] . '-sm.webp' ) ),
			esc_attr( AT_SERVICE_PAGES[ $k ]['alt'] ),
			esc_html( AT_SERVICES[ $k ]['name'] ),
			esc_html( AT_SERVICES[ $k ]['benefit'] ),
			at_icon( 'arrow' ) // phpcs:ignore
		);
	}
	if ( count( $keys ) === count( AT_SERVICES ) && 3 === count( $keys ) % 4 ) { // the tile fills the last row of four; 8 services already make two even rows
		echo '<li class="svc-help">';
		echo '<h3>Not sure which service?</h3><p>Send a few photos of your car and we will tell you what it needs.</p>';
		at_whatsapp_button( 'btn btn-primary btn-sm' );
		echo '</li>';
	}
	echo '</ul>';
}

/** Hero: the page's featured image (real studio/car photo) when one is set. */
function at_hero_image( $post_id, $class = 'hero-img' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( // phpcs:ignore WordPress.Security.EscapeOutput
			$post_id,
			'full',
			array(
				'class'         => $class,
				'fetchpriority' => 'high',
				'loading'       => 'eager',
				'decoding'      => 'async',
				'sizes'         => '100vw',
			)
		);
	}
}

if ( is_admin() ) {
	require __DIR__ . '/inc/admin.php'; // WP Admin > Autortist: testimonials, gallery, website text, business details
}

/** Favicon: the client's SVG logo (assets/img/favicon.svg) ahead of the WordPress site icon PNGs, which stay as the fallback. */
add_action(
	'wp_head',
	function () {
		if ( file_exists( get_theme_file_path( 'assets/img/favicon.svg' ) ) ) {
			echo '<link rel="icon" href="' . esc_url( get_theme_file_uri( 'assets/img/favicon.svg' ) ) . '" type="image/svg+xml">' . "\n";
		}
	},
	1
);

/** Carousel photos for a service (or 'nano'): owner picks (WP Admin > Autortist > Service photos), then gallery cars of that service. */
function at_slide_ids( $key ) {
	$ids  = array_map( 'intval', (array) ( get_option( 'at_slides', array() )[ $key ] ?? array() ) );
	$cars = get_posts(
		array(
			'post_type'   => 'page',
			'post_parent' => AT_PAGES['gallery'],
			'post_status' => 'publish',
			'numberposts' => 8,
			'fields'      => 'ids',
			'meta_query'  => array( array( 'key' => 'at_service', 'value' => 'nano' === $key ? array( 'ceramic', 'graphene' ) : array( $key ), 'compare' => 'IN' ) ), // phpcs:ignore
		)
	);
	foreach ( $cars as $c ) {
		$ids[] = (int) get_post_thumbnail_id( $c );
	}
	return array_values( array_unique( array_filter( $ids, 'wp_attachment_is_image' ) ) );
}

/** The main photo ($first, HTML) followed by the service's other photos, auto-sliding with arrows and dots (site.js). One photo = no carousel. */
function at_carousel( $key, $first ) {
	$ids = at_slide_ids( $key );
	if ( ! $ids ) {
		echo $first; // phpcs:ignore WordPress.Security.EscapeOutput -- built by at_photo()/at_hero_image()
		return;
	}
	$n = count( $ids ) + 1;
	echo '<div class="carousel" data-carousel aria-roledescription="carousel" aria-label="Photos"><div class="car-track">';
	echo '<div class="car-slide" role="group" aria-roledescription="slide" aria-label="1 of ' . (int) $n . '">' . $first . '</div>'; // phpcs:ignore
	foreach ( $ids as $i => $id ) {
		$cap = wp_get_attachment_caption( $id );
		echo '<div class="car-slide" role="group" aria-roledescription="slide" aria-label="' . (int) ( $i + 2 ) . ' of ' . (int) $n . '"><figure class="bay"><span class="bay-frame">' . wp_get_attachment_image( $id, 'large', false, array( 'loading' => 'lazy', 'sizes' => '(min-width: 1024px) 50vw, 100vw', 'alt' => trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ?: ( isset( AT_SERVICES[ $key ] ) ? AT_SERVICES[ $key ]['name'] . ' at Autortist, Hyderabad' : 'Autortist car detailing, Hyderabad' ) ) ) . '</span>' . ( $cap ? '<figcaption>' . esc_html( $cap ) . '</figcaption>' : '' ) . '</figure></div>'; // phpcs:ignore
	}
	echo '</div><div class="car-ctrl"><button type="button" class="car-prev" aria-label="Previous photo">&#8249;</button><span class="car-dots"></span><button type="button" class="car-next" aria-label="Next photo">&#8250;</button></div></div>';
}

/** Logo or hero media: the owner's upload (WP Admin > Autortist > Logo & video) or the theme's own file. Returns array( url, width, height ). */
function at_media( $key, $file, $w = 0, $h = 0 ) {
	$id = (int) ( get_option( 'at_media', array() )[ $key ] ?? 0 );
	$url = $id ? wp_get_attachment_url( $id ) : '';
	if ( $url ) {
		$m = wp_get_attachment_metadata( $id );
		return array( $url, (int) ( $m['width'] ?? $w ), (int) ( $m['height'] ?? $h ) );
	}
	return array( get_theme_file_uri( $file ), $w, $h );
}

/** Logos are the first thing on screen (opening door, header): fetch them before anything else. */
add_action(
	'wp_head',
	function () {
		foreach ( array( at_media( 'logo_light', 'assets/img/logo-mark-cream.svg' )[0], at_media( 'logo_dark', 'assets/img/logo-mark-ink.svg' )[0] ) as $u ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $u ) . '" fetchpriority="high">' . "\n";
		}
	},
	2
);
