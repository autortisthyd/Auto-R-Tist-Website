<?php
/**
 * Plugin Name: Autortist enquiries to WhatsApp (no-mail shim)
 * Description: Lets BeepMate forward form emails to WhatsApp while no SMTP is set up, as a clean message.
 *
 * ponytail: Hostinger has local sendmail disabled and this site has no SMTP,
 * so wp_mail() fails and Elementor shows the visitor an error. The handler
 * below sends each email to WhatsApp through BeepMate; after that this hands
 * the message to /usr/bin/true, so the send reports success and no email
 * goes out. Delete the /usr/bin/true part once SMTP is set up and emails
 * will be delivered as well.
 */

add_action(
	'phpmailer_init',
	function ( $mailer ) {
		$mailer->isSendmail();
		$mailer->Sendmail = '/usr/bin/true';
	},
	99
);

/*
 * Clean WhatsApp message: BeepMate's own handler adds "New Form Submission",
 * "Subject:", "To:" and "Message:" lines. Ours sends only the email body
 * (the enquiry text set in the Elementor form) plus page and time, through
 * BeepMate's own send function and settings. If BeepMate renames that
 * function, its own handler stays in place, so enquiries keep arriving.
 */
add_action(
	'plugins_loaded',
	function () {
		if ( ! function_exists( 'beepmate_whatsapp_forms_send_to_beepmate' ) || ! function_exists( 'beepmate_whatsapp_forms_get_options' ) ) {
			return;
		}
		remove_action( 'phpmailer_init', 'beepmate_whatsapp_forms_phpmailer_init' );
		add_action( 'phpmailer_init', 'autortist_whatsapp_send', 10 );
	}
);

function autortist_whatsapp_send( $mailer ) {
	$o = beepmate_whatsapp_forms_get_options();
	if ( 'yes' !== $o['redirect_all_forms'] ) {
		return;
	}
	$body = $mailer->AltBody ? $mailer->AltBody : $mailer->Body;
	$body = trim( wp_strip_all_tags( str_ireplace( array( '<br>', '<br/>', '<br />' ), "\n", $body ) ) );

	if ( false !== strpos( $mailer->Subject, 'New enquiry' ) ) {
		// fields the visitor left empty, e.g. "*Car:* ", read "Not given"
		$body = preg_replace( '/^(\*[^*\n]+:\*)[ \t]*$/m', '$1 Not given', $body );
		$ref  = isset( $_SERVER['HTTP_REFERER'] ) ? strtok( esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) ), '?' ) : '';
		$msg  = $body . "\n\n" . ( $ref ? 'Page: ' . $ref . "\n" : '' ) . wp_date( 'j M Y, g:i a' );
	} else {
		$msg = $mailer->Subject . "\n\n" . $body; // other site emails (password resets etc.)
	}

	$result = beepmate_whatsapp_forms_send_to_beepmate( $o['beepmate_api_key'], $o['whatsapp_recipient_id'], $msg );
	if ( function_exists( 'beepmate_whatsapp_forms_log_send_result' ) ) {
		beepmate_whatsapp_forms_log_send_result( $result, 'form submission' );
	}
}
