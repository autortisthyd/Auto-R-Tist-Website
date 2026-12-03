<?php
/**
 * Plugin Name: Autortist enquiry phone check
 * Description: Enquiry forms: the phone number takes digits only, at most 10 (owner's request, 2026-10-31).
 */

// ponytail: the rule is hard-coded to the one phone field the three forms share.
const AUTORTIST_PHONE_FIELD = 'field_d691feb';

// Browser: anything but a digit is dropped as it is typed or pasted, and the
// number stops at 10 digits.
add_action(
	'wp_footer',
	function () {
		?>
<script>
document.addEventListener('input', function (e) {
	if (e.target.name === 'form_fields[<?php echo AUTORTIST_PHONE_FIELD; ?>]') {
		e.target.value = e.target.value.replace(/\D/g, '').slice(0, 10);
	}
});
</script>
		<?php
	},
	99
);

// Server: the same rule, so an old cached page or a bot cannot get round it.
add_action(
	'elementor_pro/forms/validation/tel',
	function ( $field, $record, $ajax_handler ) {
		if ( AUTORTIST_PHONE_FIELD === $field['id'] && '' !== $field['value'] && ! preg_match( '/^[0-9]{1,10}$/', $field['value'] ) ) {
			$ajax_handler->add_error( $field['id'], 'Enter the phone number as digits only, up to 10.' );
		}
	},
	20,
	3
);
