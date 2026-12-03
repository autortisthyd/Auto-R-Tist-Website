<?php
/**
 * Renders each page through the (inactive) Auto-R-tist theme inside this one
 * WP-CLI process: run with
 *   wp --exec="WP_CLI::add_wp_hook('pre_option_stylesheet',function(){return 'autortist';});WP_CLI::add_wp_hook('pre_option_template',function(){return 'autortist';});" eval-file render-test.php <outdir>
 * Writes one HTML file per page and prints size + any PHP warnings.
 */
$out = $args[0];
$only = $args[1] ?? '';
// CLI-only: draft pages (new service pages) are only returned to a user who can read them.
wp_set_current_user( get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) )[0] );
add_filter( 'show_admin_bar', '__return_false' );
wp_mkdir_p( $out );
if ( 'autortist' !== get_stylesheet() ) {
	WP_CLI::error( 'Theme override not applied: ' . get_stylesheet() );
}
$targets = array( 'home' => array( 'page_id' => 257 ), 'services' => array( 'page_id' => 30 ), 'ppf' => array( 'page_id' => 784 ), 'ceramic' => array( 'page_id' => 786 ), 'gallery' => array( 'page_id' => 34 ), 'about' => array( 'page_id' => 36 ), 'contact' => array( 'page_id' => 40 ), 'privacy' => array( 'page_id' => 3, 'post_status' => 'any' ), 'post' => array( 'p' => 1842 ), 'sunfilm' => array( 'page_id' => 1916, 'post_status' => 'any' ), 'detailing' => array( 'page_id' => 1917, 'post_status' => 'any' ), 'graphene' => array( 'page_id' => 1922, 'post_status' => 'any' ), 'ratmesh' => array( 'page_id' => 1923, 'post_status' => 'any' ), 'alloy' => array( 'page_id' => 1924, 'post_status' => 'any' ), 'caliper' => array( 'page_id' => 2107, 'post_status' => 'any' ), 'terms' => array( 'page_id' => 1944, 'post_status' => 'any' ), 'testimonials' => array( 'page_id' => 2060, 'post_status' => 'any' ), 'blog' => array( 'post_type' => 'post', 'posts_per_page' => 6 ) );
set_error_handler(
	function ( $no, $str, $file, $line ) {
		if ( false !== strpos( $file, 'themes/autortist' ) ) {
			echo "  PHP: $str ($file:$line)\n";
		}
		return false;
	}
);
if ( getenv( 'AT_DEBUG_QUEUE' ) ) {
	add_action( 'wp_print_styles', function () {
		foreach ( array( wp_styles(), wp_scripts() ) as $d ) {
			foreach ( $d->queue as $h ) {
				$r = $d->registered[ $h ] ?? null;
				fwrite( STDERR, "  Q $h | " . ( $r ? var_export( $r->src, true ) . ' deps=' . implode( ',', $r->deps ) : 'UNREGISTERED' ) . "\n" );
			}
		}
	}, 2 );
}
if ( ctype_digit( (string) $only ) ) { // any page by ID, e.g. a draft case study
	$targets[ $only ] = array( 'page_id' => (int) $only, 'post_status' => 'any' );
}
foreach ( $targets as $name => $q ) {
	if ( $only && $only !== (string) $name ) {
		continue;
	}
	unset( $GLOBALS['at_faq_key'] );
	$GLOBALS['wp_query'] = new WP_Query( $q );
	$GLOBALS['wp_the_query'] = $GLOBALS['wp_query'];
	$GLOBALS['post'] = $GLOBALS['wp_query']->post;
	$template = apply_filters( 'template_include', get_page_template() );
	ob_start();
	try {
		include $template;
	} catch ( Throwable $e ) {
		echo 'FATAL ' . $e->getMessage() . ' ' . $e->getFile() . ':' . $e->getLine();
	}
	$html = ob_get_clean();
	file_put_contents( "$out/$name.html", $html );
	printf( "%-9s %-28s %6d bytes  h1=%d faq=%d form=%d\n", $name, basename( $template ), strlen( $html ), substr_count( $html, '<h1' ), substr_count( $html, '<details' ), substr_count( $html, 'elementor-form' ) );
	// do_action('wp_footer') ran inside; reset enqueue state for the next page
	$GLOBALS['wp_scripts'] = null;
	$GLOBALS['wp_styles']  = null;
}
