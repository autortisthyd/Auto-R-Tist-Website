<?php
/**
 * Copies the live enquiry form widget (page 257, widget e7b1b38: same fields
 * as pages 40 and 34) into one Elementor template the new theme embeds on any
 * page. Only functional settings are copied (fields, email/WhatsApp action,
 * messages); the old styling is left behind so the theme's CSS applies.
 * Idempotent: re-running updates the same template.
 */
$find = function ( $els ) use ( &$find ) {
	foreach ( $els as $e ) {
		if ( 'form' === ( $e['widgetType'] ?? '' ) ) {
			return $e;
		}
		if ( ! empty( $e['elements'] ) && ( $r = $find( $e['elements'] ) ) ) {
			return $r;
		}
	}
	return null;
};
$form = $find( json_decode( get_post_meta( 257, '_elementor_data', true ), true ) );
if ( ! $form ) {
	WP_CLI::error( 'Form widget not found on page 257' );
}
$keep = '/^(form_|email_|submit_actions|success_message|error_message|server_message|invalid_message|required_field_message|custom_messages|button_text$|show_labels|mark_required|label_position|step_|redirect_to|webhooks)/';
$form['settings'] = array_filter( $form['settings'], function ( $k ) use ( $keep ) { return preg_match( $keep, $k ); }, ARRAY_FILTER_USE_KEY );
$form['settings']['mark_required'] = '';     // labels already say "*" where required
$form['settings']['button_size']   = 'md';
$data = array(
	array(
		'id'       => 'at0form',
		'elType'   => 'container',
		'isInner'  => false,
		'settings' => array( 'content_width' => 'full', 'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ) ),
		'elements' => array( $form ),
	),
);

// Elementor only saves for a user who can edit; WP-CLI has none by default.
wp_set_current_user( get_users( array( 'role' => 'administrator', 'number' => 1, 'fields' => 'ID' ) )[0] );

$id = (int) get_option( 'autortist_form_template' );
if ( ! $id || ! get_post( $id ) ) {
	$doc = \Elementor\Plugin::$instance->documents->create(
		'section',
		array( 'post_title' => 'Enquiry form (Auto-R-tist theme)', 'post_status' => 'publish' )
	);
	$id = $doc->get_main_id();
	update_option( 'autortist_form_template', $id, false );
}
if ( ! \Elementor\Plugin::$instance->documents->get( $id, false )->save( array( 'elements' => $data ) ) ) {
	WP_CLI::error( "Elementor did not save template $id" );
}
\Elementor\Plugin::$instance->files_manager->clear_cache();
echo "template $id\n";
echo wp_json_encode( array_column( $form['settings']['form_fields'], 'custom_id' ) ) . "\n";
echo $form['settings']['email_content'] . "\n";
