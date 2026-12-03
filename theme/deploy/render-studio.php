<?php
/**
 * Renders pages through the INACTIVE autortist-studio theme inside one WP-CLI
 * process (theme forced by --exec hooks). Writes <out>/<page>.html and prints
 * size + PHP warnings from the theme. With "fixtures", one sample gallery
 * project and two testimonials are inserted inside a DB transaction and
 * rolled back at the end, so nothing stays in the database.
 * One page per process (get_header() is require_once):
 *   wp --exec=... eval-file render-studio.php <out> <page> [fixtures]
 */
$out      = $args[0];
$only     = $args[1] ?? '';
$fixtures = in_array( 'fixtures', $args, true );
wp_set_current_user( get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) )[0] ); // drafts (CLI only)
add_filter( 'show_admin_bar', '__return_false' );
wp_mkdir_p( $out );
if ( 'autortist-studio' !== get_stylesheet() ) {
	WP_CLI::error( 'Theme override not applied: ' . get_stylesheet() );
}
if ( $fixtures && wp_using_ext_object_cache() ) {
	WP_CLI::warning( 'Persistent object cache in use: skipping fixtures.' );
	$fixtures = false;
}
global $wpdb;
$proj = 0;
if ( $fixtures ) { // ROLLBACK only undoes InnoDB tables
	$engines = $wpdb->get_col( $wpdb->prepare( 'SELECT DISTINCT ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN (%s,%s,%s,%s,%s)', $wpdb->posts, $wpdb->postmeta, $wpdb->terms, $wpdb->term_taxonomy, $wpdb->term_relationships ) );
	if ( array( 'InnoDB' ) !== $engines ) {
		WP_CLI::warning( 'Not all InnoDB (' . implode( ',', $engines ) . '): skipping fixtures.' );
		$fixtures = false;
	}
}
if ( $fixtures ) {
	$wpdb->query( 'START TRANSACTION' );
	foreach ( AT_SERVICES as $s ) {
		if ( ! term_exists( $s['anchor'], 'at_service' ) ) {
			wp_insert_term( $s['name'], 'at_service', array( 'slug' => $s['anchor'] ) );
		}
	}
	$imgs = get_posts( array( 'post_type' => 'attachment', 'post_mime_type' => 'image', 'posts_per_page' => 3, 'post_parent' => 34, 'fields' => 'ids' ) );
	$proj = wp_insert_post( array( 'post_type' => 'gallery_project', 'post_status' => 'publish', 'post_title' => 'SAMPLE Creta full-body PPF', 'post_excerpt' => 'Sample excerpt for the render test.', 'post_content' => '<!-- wp:paragraph --><p>Sample story paragraph.</p><!-- /wp:paragraph -->' ) );
	wp_set_object_terms( $proj, array( 'ppf', 'ceramic' ), 'at_service' );
	if ( $imgs ) {
		set_post_thumbnail( $proj, $imgs[0] );
		update_post_meta( $proj, '_at_before', $imgs[1] ?? $imgs[0] );
		update_post_meta( $proj, '_at_after', $imgs[2] ?? $imgs[0] );
	}
	update_post_meta( $proj, '_at_car', 'Hyundai Creta' );
	update_post_meta( $proj, '_at_product', 'Sample film' );
	update_post_meta( $proj, '_at_duration', '3 days' );
	$t1 = wp_insert_post( array( 'post_type' => 'testimonial', 'post_status' => 'publish', 'post_title' => 'SAMPLE Ravi', 'post_content' => 'Sample written testimonial text.' ) );
	update_post_meta( $t1, '_at_consent', '1' );
	update_post_meta( $t1, '_at_rating', '5' );
	update_post_meta( $t1, '_at_role', 'Gachibowli' );
	$t2 = wp_insert_post( array( 'post_type' => 'testimonial', 'post_status' => 'publish', 'post_title' => 'SAMPLE Video', 'post_content' => 'Sample video quote.' ) );
	update_post_meta( $t2, '_at_consent', '1' );
	update_post_meta( $t2, '_at_video', 'https://www.youtube.com/watch?v=aqz-KE-bpKQ' );
	$t3 = wp_insert_post( array( 'post_type' => 'testimonial', 'post_status' => 'publish', 'post_title' => 'SAMPLE No consent', 'post_content' => 'MUST NOT APPEAR' ) );
}
$targets = array(
	'home'         => array( 'page_id' => 257 ),
	'services'     => array( 'page_id' => 30 ),
	'ppf'          => array( 'page_id' => 784 ),
	'detailing'    => array( 'page_id' => 1917, 'post_status' => 'any' ),
	'gallery'      => array( 'post_type' => 'gallery_project' ),
	'gallery-ppf'  => array( 'at_service' => 'ppf' ),
	'testimonials' => array( 'post_type' => 'testimonial' ),
	'about'        => array( 'page_id' => 36 ),
	'contact'      => array( 'page_id' => 40 ),
	'terms'        => array( 'page_id' => 1944, 'post_status' => 'any' ),
	'blog'         => array( 'post_type' => 'post', 'posts_per_page' => 6 ),
	'post'         => array( 'p' => 1842 ),
);
if ( $proj ) {
	$targets['project'] = array( 'p' => $proj, 'post_type' => 'gallery_project' );
}
set_error_handler(
	function ( $no, $str, $file, $line ) {
		if ( false !== strpos( $file, 'themes/autortist-studio' ) ) {
			echo "  PHP: $str ($file:$line)\n";
		}
		return false;
	}
);
foreach ( $targets as $page => $q ) {
	if ( $only && $only !== $page ) {
		continue;
	}
	unset( $GLOBALS['at_faq_key'] );
	$GLOBALS['wp_the_query'] = new WP_Query();
	$GLOBALS['wp_query']     = $GLOBALS['wp_the_query'];
	$GLOBALS['wp_query']->query( $q ); // main query, so pre_get_posts applies
	$GLOBALS['post'] = $GLOBALS['wp_query']->post;
	$template        = apply_filters( 'template_include', get_page_template() );
	ob_start();
	try {
		include $template;
	} catch ( Throwable $e ) {
		echo 'FATAL ' . $e->getMessage() . ' ' . $e->getFile() . ':' . $e->getLine();
	}
	$html = ob_get_clean();
	file_put_contents( "$out/$page.html", $html );
	printf( "%-13s %-18s %7d bytes h1=%d faq=%d form=%d fatal=%d\n", $page, basename( $template ), strlen( $html ), substr_count( $html, '<h1' ), substr_count( $html, '<details' ), substr_count( $html, 'elementor-form' ), substr_count( $html, 'FATAL' ) );
	$GLOBALS['wp_scripts'] = null;
	$GLOBALS['wp_styles']  = null;
}
if ( $fixtures ) {
	$wpdb->query( 'ROLLBACK' );
	echo 'fixtures rolled back; sample left: ' . (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_title LIKE 'SAMPLE %'" ) . "\n";
}
