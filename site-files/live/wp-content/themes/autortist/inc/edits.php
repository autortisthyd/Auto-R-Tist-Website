<?php
/*
 * Owner edits from WP Admin > Autortist (inc/admin.php). The built-in copy stays
 * in the *_BASE constants; edits are stored in the option 'at_edits' as
 * array( 'AT_SERVICES' => array( 'ppf/answer' => 'new text', ... ) ) and
 * replace whole nodes at those paths. at_editable() then defines the constant
 * the templates use (AT_SERVICES, AT_FAQS, ...), so templates need no changes.
 */

function at_path_get( $arr, $path ) {
	foreach ( explode( '/', $path ) as $k ) {
		if ( ! is_array( $arr ) || ! array_key_exists( $k, $arr ) ) {
			return null;
		}
		$arr = $arr[ $k ];
	}
	return $arr;
}

function at_path_set( array $arr, $path, $val ) {
	$keys = explode( '/', $path );
	$k    = array_shift( $keys );
	if ( ! array_key_exists( $k, $arr ) ) {
		return $arr; // node gone from the theme: ignore the stale edit
	}
	$arr[ $k ] = $keys ? ( is_array( $arr[ $k ] ) ? at_path_set( $arr[ $k ], implode( '/', $keys ), $val ) : $arr[ $k ] ) : $val;
	return $arr;
}

function at_editable( $name ) {
	$base  = constant( $name . '_BASE' );
	$edits = get_option( 'at_edits', array() );
	foreach ( (array) ( $edits[ $name ] ?? array() ) as $path => $val ) {
		$base = '' === (string) $path ? $val : at_path_set( $base, (string) $path, $val ); // '' = the whole list
	}
	define( $name, $base );
}

/*
 * Page text: every fixed piece of text in the templates is wrapped in at_e() (HTML)
 * or at_a() (attributes) or at_t() (code). WP Admin > Autortist > Website text >
 * Page text lists them; an edit is stored under the md5 of the original text.
 */
function at_t( $s ) {
	static $e = null;
	if ( null === $e ) {
		$e = (array) ( get_option( 'at_edits', array() )['AT_COPY'] ?? array() );
	}
	return $e[ md5( $s ) ] ?? $s;
}

function at_e( $s ) {
	echo wp_kses_post( at_t( $s ) );
}

function at_a( $s ) {
	echo esc_attr( wp_strip_all_tags( at_t( $s ) ) );
}
