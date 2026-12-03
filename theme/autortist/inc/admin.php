<?php
/*
 * WP Admin > Autortist: simple screens for the owner.
 * - Testimonials: add a customer video (upload or YouTube link) with name and car; remove one.
 * - Gallery: add a finished car (after photo, optional before photo, more photos, story); remove one.
 * - Website text: edit the service, FAQ, home and Google title/description text without code.
 * - Business details: phone, WhatsApp, email, opening hours, map pin, review and social links.
 * Text and details are saved as edits over the built-in copy (inc/edits.php); "Restore original"
 * removes them. Testimonials and gallery use the same pages the templates already read.
 */

const AT_EDIT_CONSTS = array( 'AT_SERVICES', 'AT_SERVICE_PAGES', 'AT_FAQS', 'AT_META', 'AT_WHY', 'AT_FINDER', 'AT_PROCESS', 'AT_NANO' );
const AT_EDIT_SKIP   = array( 'anchor', 'photo', 'kw', 'demo', 'brands', 'compare', 'pair' ); // keys tied to links, photos or code
const AT_EDIT_FIXED  = array( 'AT_FAQS' => array( 2 ), 'AT_PROCESS' => array( 0 ), 'AT_FINDER' => array( 2 ) ); // tuple positions kept as is
const AT_FACT_FIELDS = array( 'yearStarted' => 'Year the studio started', 'filmBrands' => 'PPF brands you install', 'sunfilmBrands' => 'Sun film brands you install', 'coatingBrands' => 'Coatings you use (brands)', 'warranty' => 'Warranty (in words)', 'team' => 'Team', 'certifications' => 'Certifications' );
const AT_EDIT_GROW   = array( 'AT_FAQS', 'AT_WHY', 'benefits', 'options', 'surfaces' ); // lists that take new rows
const AT_EDIT_LABELS = array(
	'name'      => 'Service name',
	'short'     => 'Short name (menus and tags)',
	'benefit'   => 'One-line benefit (service cards)',
	'answer'    => 'Opening answer (top of the page; Google and AI assistants quote this)',
	'who'       => 'Who it is for',
	'steps'     => 'Process steps (one per line)',
	'h1'        => 'Main heading',
	'alt'       => 'Photo description (for Google Images and screen readers)',
	'how_h'     => '"How it works" heading',
	'how'       => '"How it works" paragraphs (one per line)',
	'benefits'  => 'Benefits',
	'options_h' => 'Options heading',
	'options'   => 'Options',
	'factors'   => 'What affects the price (one per line)',
	'care'      => 'Aftercare tips (one per line)',
	'ext_h'     => 'Exterior heading',
	'ext'       => 'Exterior text',
	'int_h'     => 'Interior heading',
	'int'       => 'Interior text',
	'surfaces'  => 'Interior surfaces',
);

add_action( 'init', function () { add_post_type_support( 'page', 'excerpt' ); } );

add_action(
	'admin_menu',
	function () {
		add_menu_page( 'Autortist', 'Autortist', 'edit_pages', 'autortist', 'at_admin_testimonials', 'dashicons-car', 3 );
		add_submenu_page( 'autortist', 'Testimonials', 'Testimonials', 'edit_pages', 'autortist', 'at_admin_testimonials' );
		add_submenu_page( 'autortist', 'Gallery', 'Gallery', 'edit_pages', 'autortist-gallery', 'at_admin_gallery' );
		add_submenu_page( 'autortist', 'Service photos', 'Service photos', 'edit_pages', 'autortist-photos', 'at_admin_photos' );
		add_submenu_page( 'autortist', 'Instagram reels', 'Instagram reels', 'edit_pages', 'autortist-reels', 'at_admin_reels' );
		add_submenu_page( 'autortist', 'Website text', 'Website text', 'manage_options', 'autortist-text', 'at_admin_text' );
		add_submenu_page( 'autortist', 'Business details', 'Business details', 'manage_options', 'autortist-details', 'at_admin_details' );
		add_submenu_page( 'autortist', 'Logo and video', 'Logo and video', 'manage_options', 'autortist-media', 'at_admin_media' );
	}
);

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( false === strpos( $hook, 'autortist' ) ) {
			return;
		}
		wp_enqueue_media();
		wp_add_inline_script(
			'media-editor',
			"jQuery(function($){\$('.at-pick').on('click',function(e){e.preventDefault();var b=\$(this),f=wp.media({title:b.text(),multiple:!!b.data('multiple'),library:{type:b.data('type')}});f.on('select',function(){var s=f.state().get('selection').toJSON();\$('#'+b.data('for')).val(s.map(function(a){return a.id}).join(','));b.siblings('.at-picked').text(s.map(function(a){return a.filename}).join(', '))});f.open()})});"
		);
		wp_add_inline_style( 'common', '.at-box{background:#fff;border:1px solid #dcdcde;padding:16px 20px;margin:16px 0;max-width:900px}.at-box h2{margin-top:0}.at-f{margin:0 0 14px}.at-f label{display:block;font-weight:600;margin-bottom:4px}.at-f input[type=text],.at-f input[type=url],.at-f input[type=email],.at-f textarea,.at-f select{width:100%;max-width:820px}.at-picked{margin-left:8px;color:#50575e}.at-row{display:flex;gap:8px;margin-bottom:6px}.at-row>*{flex:1}.at-row textarea{flex:2}.at-chg{color:#b32d2e;font-weight:400}.at-tabs{margin:12px 0}.at-list td{vertical-align:middle}.at-help{color:#50575e;max-width:820px}' );
	}
);

/* ---------- shared bits ---------- */

function at_admin_open( $title, $intro ) {
	echo '<div class="wrap"><h1>' . esc_html( $title ) . '</h1><p class="at-help">' . wp_kses_post( $intro ) . '</p>';
	if ( isset( $_GET['at_msg'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		echo '<div class="notice notice-info is-dismissible"><p>' . esc_html( wp_unslash( $_GET['at_msg'] ) ) . '</p></div>'; // phpcs:ignore
	}
}

function at_form_open( $do, $class = 'at-box' ) {
	echo '<form method="post" action="' . esc_url( admin_url( 'admin-post.php' ) ) . '" class="' . esc_attr( $class ) . '"><input type="hidden" name="action" value="at_save"><input type="hidden" name="do" value="' . esc_attr( $do ) . '">';
	wp_nonce_field( 'at_' . $do );
}

function at_pick( $id, $label, $type, $multiple = false ) {
	echo '<input type="hidden" name="' . esc_attr( $id ) . '" id="' . esc_attr( $id ) . '"><button type="button" class="button at-pick" data-for="' . esc_attr( $id ) . '" data-type="' . esc_attr( $type ) . '"' . ( $multiple ? ' data-multiple="1"' : '' ) . '>' . esc_html( $label ) . '</button><span class="at-picked"></span>';
}

function at_post( $k ) {
	return sanitize_text_field( wp_unslash( $_POST[ $k ] ?? '' ) ); // phpcs:ignore WordPress.Security.NonceVerification
}

add_action(
	'admin_post_at_save',
	function () {
		$do      = sanitize_key( $_POST['do'] ?? '' ); // phpcs:ignore
		$actions = array( 'testimonial_add', 'testimonial_remove', 'project_add', 'project_remove', 'slides', 'reel_add', 'reel_remove', 'text', 'copy', 'details', 'media' );
		if ( ! in_array( $do, $actions, true ) ) {
			wp_die( 'Unknown action.' );
		}
		check_admin_referer( 'at_' . $do );
		if ( ! current_user_can( in_array( $do, array( 'text', 'copy', 'details', 'media' ), true ) ? 'manage_options' : 'edit_pages' ) ) {
			wp_die( 'You are not allowed to do this.' );
		}
		$msg = call_user_func( 'at_save_' . $do );
		do_action( 'litespeed_purge_all' ); // show the change to visitors straight away
		wp_safe_redirect( add_query_arg( 'at_msg', rawurlencode( $msg ), wp_get_referer() ?: admin_url( 'admin.php?page=autortist' ) ) );
		exit;
	}
);

/* ---------- Testimonials ---------- */

function at_admin_testimonials() {
	$pid = AT_PAGES['testimonials'];
	at_admin_open( 'Testimonials', 'Customer videos on the <a href="' . esc_url( get_permalink( $pid ) ) . '" target="_blank">Testimonials page</a>, newest first. Upload an MP4 from your phone, or paste a YouTube link (normal videos and Shorts both work). Upright phone videos show as reels.' );
	at_form_open( 'testimonial_add' );
	echo '<h2>Add a testimonial</h2>';
	echo '<p class="at-f"><label for="at-n">Customer name</label><input type="text" id="at-n" name="name" required placeholder="Ravi"></p>';
	echo '<p class="at-f"><label for="at-d">Car and service</label><input type="text" id="at-d" name="detail" placeholder="Kia Seltos, full-body PPF"></p>';
	echo '<p class="at-f"><label>Video</label>';
	at_pick( 'video_id', 'Upload or choose a video', 'video' );
	echo '</p><p class="at-f"><label for="at-y">or YouTube link</label><input type="url" id="at-y" name="yt" placeholder="https://youtu.be/..."></p>';
	submit_button( 'Add testimonial' );
	echo '</form>';

	$videos = at_testimonials( $pid );
	echo '<div class="at-box"><h2>On the page now (' . count( $videos ) . ')</h2>';
	if ( ! $videos ) {
		echo '<p>No videos yet. The page shows your Google reviews until you add some.</p>';
	} else {
		echo '<table class="widefat striped at-list"><tbody>';
		foreach ( $videos as $v ) {
			$url = isset( $v['yt'] ) ? 'https://youtu.be/' . $v['yt'] : $v['src'];
			echo '<tr><td>' . esc_html( $v['cap'] ?: '(no name)' ) . '</td><td>' . ( isset( $v['yt'] ) ? 'YouTube' : 'Uploaded video' ) . ( $v['tall'] ? ', reel' : '' ) . '</td><td><a href="' . esc_url( $url ) . '" target="_blank">Watch</a></td><td>';
			at_form_open( 'testimonial_remove', '' );
			echo isset( $v['yt'] ) ? '<input type="hidden" name="yt" value="' . esc_attr( $v['yt'] ) . '">' : '<input type="hidden" name="id" value="' . (int) $v['id'] . '">';
			echo '<button class="button-link-delete" onclick="return confirm(\'Remove this video from the page?\')">Remove</button></form></td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div></div>';
}

function at_save_testimonial_add() {
	$pid  = AT_PAGES['testimonials'];
	$name = at_post( 'name' );
	if ( '' === $name ) {
		return 'Please type the customer name.';
	}
	$cap = $name . ( at_post( 'detail' ) ? ', ' . at_post( 'detail' ) : '' );
	$vid = absint( $_POST['video_id'] ?? 0 ); // phpcs:ignore
	$yt  = esc_url_raw( trim( wp_unslash( $_POST['yt'] ?? '' ) ) ); // phpcs:ignore
	if ( $vid ) {
		if ( 0 !== strpos( (string) get_post_mime_type( $vid ), 'video/' ) ) {
			return 'That file is not a video. Please choose an MP4.';
		}
		wp_update_post( wp_slash( array( 'ID' => $vid, 'post_parent' => $pid, 'post_excerpt' => $cap ) ) );
		return 'Video added: ' . $cap;
	}
	if ( $yt && preg_match( '#(?:youtube\.com/(?:watch\?(?:.*&)?v=|shorts/|embed/|live/)|youtu\.be/)[A-Za-z0-9_-]{11}#i', $yt ) ) {
		$content = trim( (string) get_post_field( 'post_content', $pid ) );
		wp_update_post( wp_slash( array( 'ID' => $pid, 'post_content' => ltrim( $content . "\n" . $yt . ' | ' . $cap ) ) ) );
		return 'YouTube video added: ' . $cap;
	}
	return 'Please upload or choose a video, or paste a YouTube link.';
}

function at_save_testimonial_remove() {
	$pid = AT_PAGES['testimonials'];
	$id  = absint( $_POST['id'] ?? 0 ); // phpcs:ignore
	$yt  = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) ( $_POST['yt'] ?? '' ) ); // phpcs:ignore
	if ( $id && wp_get_post_parent_id( $id ) === $pid ) {
		wp_update_post( array( 'ID' => $id, 'post_parent' => 0 ) );
		return 'Removed from the page. The file is still in the Media Library.';
	}
	if ( 11 === strlen( $yt ) ) {
		$lines = preg_split( '/\R/', (string) get_post_field( 'post_content', $pid ) );
		$keep  = array_filter( $lines, function ( $l ) use ( $yt ) { return false === strpos( $l, $yt ); } );
		wp_update_post( wp_slash( array( 'ID' => $pid, 'post_content' => implode( "\n", $keep ) ) ) );
		return 'YouTube video removed from the page.';
	}
	return 'Nothing was removed.';
}

/* ---------- Gallery ---------- */

function at_admin_gallery() {
	$gid = AT_PAGES['gallery'];
	at_admin_open( 'Gallery', 'Finished cars on the <a href="' . esc_url( get_permalink( $gid ) ) . '" target="_blank">Gallery page</a>. Each car gets its own page with the before and after photos side by side. Use your own photos only.' );
	at_form_open( 'project_add' );
	echo '<h2>Add a car</h2>';
	echo '<p class="at-f"><label for="at-t">Car and job</label><input type="text" id="at-t" name="title" required placeholder="Hyundai Creta, full-body PPF"></p>';
	echo '<p class="at-f"><label for="at-s">Service</label><select id="at-s" name="service">';
	foreach ( AT_SERVICES as $k => $sv ) {
		echo '<option value="' . esc_attr( $k ) . '">' . esc_html( $sv['name'] ) . '</option>';
	}
	echo '</select></p>';
	echo '<p class="at-f"><label for="at-e">One line about the job (shown under the photo)</label><input type="text" id="at-e" name="excerpt" placeholder="Gloss PPF on every painted panel, edges wrapped."></p>';
	echo '<p class="at-f"><label>After photo (required)</label>';
	at_pick( 'after', 'Upload or choose the after photo', 'image' );
	echo '</p><p class="at-f"><label>Before photo (optional)</label>';
	at_pick( 'before', 'Upload or choose the before photo', 'image' );
	echo '</p><p class="at-f"><label>More photos (optional, pick several)</label>';
	at_pick( 'more', 'Upload or choose photos', 'image', true );
	echo '</p><p class="at-f"><label for="at-st">The story (optional): what the car needed, what you did, how long it took</label><textarea id="at-st" name="story" rows="5"></textarea></p>';
	echo '<p class="at-f"><label><input type="checkbox" name="publish" value="1" checked> Show on the website now (untick to save as a draft and preview first)</label></p>';
	submit_button( 'Add car to the gallery' );
	echo '</form>';

	$cars = get_posts( array( 'post_type' => 'page', 'post_parent' => $gid, 'post_status' => array( 'publish', 'draft', 'pending', 'private' ), 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
	echo '<div class="at-box"><h2>In the gallery now (' . count( $cars ) . ')</h2>';
	if ( ! $cars ) {
		echo '<p>No cars yet.</p>';
	} else {
		echo '<table class="widefat striped at-list"><tbody>';
		foreach ( $cars as $c ) {
			echo '<tr><td>' . get_the_post_thumbnail( $c, array( 80, 60 ) ) . '</td><td>' . esc_html( $c->post_title ) . ( 'publish' !== $c->post_status ? ' <em>(draft)</em>' : '' ) . '</td><td><a href="' . esc_url( get_permalink( $c ) ) . '" target="_blank">View</a> | <a href="' . esc_url( get_edit_post_link( $c->ID ) ) . '">Edit text and photos</a></td><td>';
			at_form_open( 'project_remove', '' );
			echo '<input type="hidden" name="id" value="' . (int) $c->ID . '"><button class="button-link-delete" onclick="return confirm(\'Move this car to the bin?\')">Remove</button></form></td></tr>';
		}
		echo '</tbody></table>';
	}
	echo '</div></div>';
}

function at_save_project_add() {
	$title = at_post( 'title' );
	$after = absint( $_POST['after'] ?? 0 ); // phpcs:ignore
	if ( '' === $title ) {
		return 'Please type the car and job.';
	}
	if ( ! $after || ! wp_attachment_is_image( $after ) ) {
		return 'Please choose the after photo.';
	}
	$before = absint( $_POST['before'] ?? 0 ); // phpcs:ignore
	$more   = array_filter( array_map( 'absint', explode( ',', (string) ( $_POST['more'] ?? '' ) ) ), 'wp_attachment_is_image' ); // phpcs:ignore
	$html   = '';
	foreach ( preg_split( '/\R+/', sanitize_textarea_field( wp_unslash( $_POST['story'] ?? '' ) ) ) as $para ) { // phpcs:ignore
		if ( '' !== trim( $para ) ) {
			$html .= '<p>' . esc_html( trim( $para ) ) . "</p>\n";
		}
	}
	foreach ( $more as $m ) { // linked photos open in the site lightbox
		$html .= '<figure class="wp-block-image size-large"><a href="' . esc_url( wp_get_attachment_url( $m ) ) . '">' . wp_get_attachment_image( $m, 'large', false, array( 'alt' => $title ) ) . "</a></figure>\n";
	}
	$id = wp_insert_post(
		wp_slash(
			array(
				'post_type'    => 'page',
				'post_parent'  => AT_PAGES['gallery'],
				'post_status'  => empty( $_POST['publish'] ) ? 'draft' : 'publish', // phpcs:ignore
				'post_title'   => $title,
				'post_excerpt' => at_post( 'excerpt' ),
				'post_content' => $html,
			)
		),
		true
	);
	if ( is_wp_error( $id ) ) {
		return 'Could not save: ' . $id->get_error_message();
	}
	set_post_thumbnail( $id, $after );
	$sv = sanitize_key( $_POST['service'] ?? '' ); // phpcs:ignore
	if ( isset( AT_SERVICES[ $sv ] ) ) {
		update_post_meta( $id, 'at_service', $sv );
	}
	if ( $before && $before !== $after && wp_attachment_is_image( $before ) ) { // at_before_image() finds it by "Before" in the title
		wp_update_post( wp_slash( array( 'ID' => $before, 'post_parent' => $id, 'post_title' => 'Before: ' . $title ) ) );
	}
	wp_update_post( wp_slash( array( 'ID' => $after, 'post_title' => 'After: ' . $title ) ) );
	return 'Added to the gallery: ' . $title;
}

function at_save_project_remove() {
	$id = absint( $_POST['id'] ?? 0 ); // phpcs:ignore
	if ( $id && wp_get_post_parent_id( $id ) === AT_PAGES['gallery'] ) {
		wp_trash_post( $id );
		return 'Moved to the bin (Pages > Bin to undo).';
	}
	return 'Nothing was removed.';
}

/* ---------- Website text ---------- */

function at_label( $key ) {
	if ( isset( AT_SERVICES[ $key ] ) ) {
		return AT_SERVICES[ $key ]['name'];
	}
	return AT_EDIT_LABELS[ $key ] ?? ucfirst( str_replace( '_', ' ', (string) $key ) );
}

function at_is_list( $v ) {
	return is_array( $v ) && array_keys( $v ) === range( 0, count( $v ) - 1 );
}

/** One form field (or group) for the node at $path in constant $const. */
function at_text_field( $const, $path, $label ) {
	$val  = '' === $path ? constant( $const ) : at_path_get( constant( $const ), $path );
	$key  = substr( strrchr( '/' . $path, '/' ), 1 );
	$name = 'e[' . $const . '|' . $path . ']';
	$chg  = isset( get_option( 'at_edits', array() )[ $const ][ $path ] ) ? ' <span class="at-chg">(changed)</span>' : '';
	if ( in_array( $key, AT_EDIT_SKIP, true ) ) {
		return;
	}
	$type = function ( $t ) use ( $const, $path ) { echo '<input type="hidden" name="t[' . esc_attr( $const . '|' . $path ) . ']" value="' . esc_attr( $t ) . '">'; };
	if ( is_string( $val ) ) {
		$type( 's' );
		echo '<p class="at-f"><label>' . esc_html( $label ) . $chg . '</label><textarea name="' . esc_attr( $name ) . '" rows="' . ( strlen( $val ) > 120 ? 4 : 1 ) . '">' . esc_textarea( $val ) . '</textarea></p>';
	} elseif ( at_is_list( $val ) && $val && ! array_filter( $val, 'is_array' ) ) {
		if ( 'AT_META' === $const ) { // [title, description]
			$type( 'f' );
			echo '<p class="at-f"><label>' . esc_html( $label ) . $chg . '</label>';
			foreach ( array( 'Google title (50-60 characters)', 'Google description (120-160 characters)' ) as $i => $l ) {
				echo '<span class="description">' . esc_html( $l ) . '</span><input type="text" name="' . esc_attr( $name . '[' . $i . ']' ) . '" value="' . esc_attr( $val[ $i ] ) . '" maxlength="200">';
			}
			echo '</p>';
		} else {
			$type( 'l' );
			echo '<p class="at-f"><label>' . esc_html( $label ) . $chg . '</label><textarea name="' . esc_attr( $name ) . '" rows="' . ( count( $val ) + 1 ) . '">' . esc_textarea( implode( "\n", $val ) ) . '</textarea></p>';
		}
	} elseif ( at_is_list( $val ) && $val && ! array_filter( $val, function ( $r ) { return ! is_array( $r ); } ) ) {
		$type( 't' );
		$fixed = AT_EDIT_FIXED[ $const ] ?? array();
		$grow  = in_array( $const, AT_EDIT_GROW, true ) || in_array( $key, AT_EDIT_GROW, true );
		$cols  = 'AT_FAQS' === $const ? array( 'Question', 'Answer' ) : array( 'Title', 'Text' );
		echo '<div class="at-f"><label>' . esc_html( $label ) . $chg . '</label>' . ( $grow ? '<p class="description">Empty a row to delete it; fill in a blank row to add one.</p>' : '' );
		$rows = $val;
		if ( $grow ) {
			$blank = array_map( function ( $c ) { return is_string( $c ) ? '' : $c; }, $val[0] );
			$rows  = array_merge( $rows, array( $blank, $blank ) );
		}
		foreach ( $rows as $i => $row ) {
			echo '<div class="at-row">';
			$n = 0;
			foreach ( $row as $j => $cell ) {
				if ( ! is_string( $cell ) || in_array( $j, $fixed, true ) ) {
					continue;
				}
				$f = $name . '[' . $i . '][' . $j . ']';
				echo strlen( $cell ) > 80 || $n ? '<textarea name="' . esc_attr( $f ) . '" rows="3" placeholder="' . esc_attr( $cols[ min( $n, 1 ) ] ) . '">' . esc_textarea( $cell ) . '</textarea>' : '<input type="text" name="' . esc_attr( $f ) . '" value="' . esc_attr( $cell ) . '" placeholder="' . esc_attr( $cols[0] ) . '">';
				++$n;
			}
			echo '</div>';
		}
		echo '</div>';
	} elseif ( is_array( $val ) && ! at_is_list( $val ) ) {
		foreach ( array_keys( $val ) as $k ) {
			at_text_field( $const, '' === $path ? (string) $k : $path . '/' . $k, at_label( $k ) );
		}
	}
}

function at_admin_text() {
	$tabs = array( 'services' => 'Services', 'nano' => 'Nano Coating', 'faqs' => 'Questions and answers', 'meta' => 'Google titles and descriptions', 'home' => 'Home page lists', 'copy' => 'All other page text' );
	$tab  = isset( $tabs[ $_GET['tab'] ?? '' ] ) ? $_GET['tab'] : 'services'; // phpcs:ignore
	$svc  = isset( AT_SERVICES[ $_GET['svc'] ?? '' ] ) ? $_GET['svc'] : array_key_first( AT_SERVICES ); // phpcs:ignore
	at_admin_open( 'Website text', 'Change the words on the website. Save, then open the page to check it. "Restore original" brings back the text the site launched with. Keep the main search phrase (for example "best PPF in Hyderabad") in titles, headings and opening answers.' );
	echo '<nav class="nav-tab-wrapper at-tabs">';
	foreach ( $tabs as $k => $l ) {
		echo '<a class="nav-tab' . ( $k === $tab ? ' nav-tab-active' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=autortist-text&tab=' . $k ) ) . '">' . esc_html( $l ) . '</a>';
	}
	echo '</nav>';
	if ( 'services' === $tab ) {
		echo '<p>';
		foreach ( AT_SERVICES as $k => $sv ) {
			echo '<a class="button' . ( $k === $svc ? ' button-primary' : '' ) . '" href="' . esc_url( admin_url( 'admin.php?page=autortist-text&tab=services&svc=' . $k ) ) . '">' . esc_html( $sv['short'] ) . '</a> ';
		}
		echo '</p>';
	}
	if ( 'copy' === $tab ) {
		at_admin_copy();
		echo '</div>';
		return;
	}
	at_form_open( 'text' );
	if ( 'services' === $tab ) {
		echo '<h2>' . esc_html( AT_SERVICES[ $svc ]['name'] ) . ' <a class="page-title-action" href="' . esc_url( at_url( $svc ) ) . '" target="_blank">View page</a></h2>';
		at_text_field( 'AT_SERVICES', $svc, '' );
		at_text_field( 'AT_SERVICE_PAGES', $svc, '' );
	} elseif ( 'nano' === $tab ) {
		echo '<h2>Nano Coating <a class="page-title-action" href="' . esc_url( at_url( 'nano' ) ) . '" target="_blank">View page</a></h2>';
		at_text_field( 'AT_NANO', '', '' );
	} elseif ( 'faqs' === $tab ) {
		foreach ( array_keys( AT_FAQS ) as $k ) {
			echo '<details><summary><strong>' . esc_html( isset( AT_PAGES[ $k ] ) && ! isset( AT_SERVICES[ $k ] ) ? ucfirst( $k ) . ' page' : at_label( $k ) ) . '</strong></summary>';
			at_text_field( 'AT_FAQS', $k, '' );
			echo '</details>';
		}
	} elseif ( 'meta' === $tab ) {
		foreach ( array_keys( AT_META ) as $k ) {
			at_text_field( 'AT_META', $k, isset( AT_SERVICES[ $k ] ) ? at_label( $k ) : ucfirst( $k ) . ' page' );
		}
	} else {
		at_text_field( 'AT_WHY', '', 'Why choose us' );
		at_text_field( 'AT_FINDER', '', '"Which service do I need?" answers' );
		at_text_field( 'AT_PROCESS', '', 'Our process' );
	}
	submit_button( 'Save changes', 'primary', 'save', false );
	echo ' <button class="button" name="reset" value="1" onclick="return confirm(\'Bring back the original text for everything on this screen?\')">Restore original</button></form></div>';
}

function at_save_text() {
	$edits = get_option( 'at_edits', array() );
	$in    = wp_unslash( (array) ( $_POST['e'] ?? array() ) ); // phpcs:ignore
	foreach ( (array) ( $_POST['t'] ?? array() ) as $key => $type ) { // phpcs:ignore
		list( $const, $path ) = array_pad( explode( '|', (string) $key, 2 ), 2, '' );
		if ( ! in_array( $const, AT_EDIT_CONSTS, true ) ) {
			continue;
		}
		$base = '' === $path ? constant( $const . '_BASE' ) : at_path_get( constant( $const . '_BASE' ), $path );
		if ( null === $base ) {
			continue;
		}
		if ( ! empty( $_POST['reset'] ) ) { // phpcs:ignore
			unset( $edits[ $const ][ $path ] );
			continue;
		}
		$raw = $in[ $key ] ?? '';
		if ( 's' === $type ) {
			$new = trim( sanitize_textarea_field( (string) $raw ) );
		} elseif ( 'l' === $type ) {
			$new = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', sanitize_textarea_field( (string) $raw ) ) ), 'strlen' ) );
		} elseif ( 'f' === $type ) {
			$new = $base;
			foreach ( $base as $i => $v ) {
				$new[ $i ] = trim( sanitize_text_field( (string) ( $raw[ $i ] ?? $v ) ) );
			}
		} else { // 't': rows of [text, text, fixed...]
			$cur  = '' === $path ? constant( $const ) : at_path_get( constant( $const ), $path );
			$grow = in_array( $const, AT_EDIT_GROW, true ) || in_array( substr( strrchr( '/' . $path, '/' ), 1 ), AT_EDIT_GROW, true );
			$new  = array();
			foreach ( (array) $raw as $i => $row ) {
				$tpl = $cur[ $i ] ?? array_map( function ( $c ) { return is_string( $c ) ? '' : $c; }, $base[0] );
				$any = false;
				foreach ( (array) $row as $j => $v ) {
					if ( array_key_exists( $j, $tpl ) && is_string( $tpl[ $j ] ) ) {
						$tpl[ $j ] = trim( sanitize_textarea_field( (string) $v ) );
						$any       = $any || '' !== $tpl[ $j ];
					}
				}
				if ( $any || ! $grow ) {
					$new[] = $tpl;
				}
			}
		}
		if ( $new === $base ) {
			unset( $edits[ $const ][ $path ] );
		} else {
			$edits[ $const ][ $path ] = $new;
		}
	}
	update_option( 'at_edits', array_filter( $edits ) );
	return ! empty( $_POST['reset'] ) ? 'Original text restored.' : 'Saved. The website shows the new text now.'; // phpcs:ignore
}

/* ---------- Business details ---------- */

function at_admin_details() {
	$s    = AT_SITE;
	$h    = $s['hours'][0] ?? '';
	$days = preg_match( '/^([A-Za-z,]+) (\d\d:\d\d)-(\d\d:\d\d)$/', $h, $m ) ? explode( ',', $m[1] ) : array();
	at_admin_open( 'Business details', 'Shown on the contact page, in the footer, and in the hidden business data that Google Maps and AI assistants read. Leave a box empty to hide it. Enquiry-form messages still go to the WhatsApp number set in the enquiry add-on.' );
	at_form_open( 'details' );
	$field = function ( $n, $l, $v, $t = 'text', $ph = '' ) {
		echo '<p class="at-f"><label for="at-' . esc_attr( $n ) . '">' . esc_html( $l ) . '</label><input type="' . esc_attr( $t ) . '" id="at-' . esc_attr( $n ) . '" name="' . esc_attr( $n ) . '" value="' . esc_attr( (string) $v ) . '" placeholder="' . esc_attr( $ph ) . '"></p>';
	};
	$field( 'phone', 'Phone (as shown on the site)', $s['phone'], 'text', '+91 99122 99883' );
	$field( 'whatsapp', 'WhatsApp number (for the WhatsApp buttons)', $s['whatsapp'], 'text', '919912299883' );
	$field( 'email', 'Email', $s['email'], 'email' );
	echo '<div class="at-f"><label>Opening days and times</label>';
	foreach ( array( 'Mo' => 'Mon', 'Tu' => 'Tue', 'We' => 'Wed', 'Th' => 'Thu', 'Fr' => 'Fri', 'Sa' => 'Sat', 'Su' => 'Sun' ) as $k => $l ) {
		echo '<label style="display:inline;font-weight:400;margin-right:10px"><input type="checkbox" name="days[]" value="' . esc_attr( $k ) . '"' . checked( in_array( $k, $days, true ), true, false ) . '> ' . esc_html( $l ) . '</label>';
	}
	echo '<br>Open <input type="time" name="open" value="' . esc_attr( $m[2] ?? '' ) . '"> Close <input type="time" name="close" value="' . esc_attr( $m[3] ?? '' ) . '"></div>';
	$field( 'hoursText', 'Opening hours in words (optional; made from the days and times if empty)', $s['hoursText'], 'text', 'Monday to Saturday, 10 am to 7 pm' );
	$field( 'geo', 'Map pin: paste the Google Maps link of the studio, or "latitude, longitude"', $s['geo'] ? implode( ', ', $s['geo'] ) : '', 'text', '17.4.., 78.2..' );
	$field( 'googleReviews', 'Google reviews link (from your Business Profile: "Ask for reviews")', $s['googleReviews'], 'url' );
	echo '<h2>Studio facts (About page; leave empty to hide)</h2>';
	foreach ( AT_FACT_FIELDS as $k => $l ) {
		$field( 'fact_' . $k, $l, $s[ $k ] );
	}
	foreach ( array( 'instagram' => 'Instagram', 'facebook' => 'Facebook', 'x' => 'X (Twitter)', 'youtube' => 'YouTube' ) as $k => $l ) {
		$field( 'social_' . $k, $l . ' page', $s['social'][ $k ] ?? '', 'url' );
	}
	submit_button( 'Save details' );
	echo '</form></div>';
}

function at_save_details() {
	$set   = array();
	$phone = at_post( 'phone' );
	$digits = function ( $v ) { $d = preg_replace( '/\D/', '', $v ); return 10 === strlen( $d ) ? '91' . $d : $d; };
	if ( '' !== $phone ) {
		$set['phone'] = $phone;
		$set['tel']   = '+' . $digits( $phone );
	}
	if ( '' !== at_post( 'whatsapp' ) ) {
		$set['whatsapp'] = $digits( at_post( 'whatsapp' ) );
	}
	if ( is_email( at_post( 'email' ) ) ) {
		$set['email'] = sanitize_email( at_post( 'email' ) );
	}
	$days  = array_values( array_intersect( array( 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa', 'Su' ), (array) ( $_POST['days'] ?? array() ) ) ); // phpcs:ignore
	$open  = preg_match( '/^\d\d:\d\d$/', at_post( 'open' ) ) ? at_post( 'open' ) : '';
	$close = preg_match( '/^\d\d:\d\d$/', at_post( 'close' ) ) ? at_post( 'close' ) : '';
	$set['hours'] = $days && $open && $close ? array( implode( ',', $days ) . ' ' . $open . '-' . $close ) : null;
	$text = at_post( 'hoursText' );
	if ( '' === $text && $set['hours'] ) {
		$names = array( 'Mo' => 'Mon', 'Tu' => 'Tue', 'We' => 'Wed', 'Th' => 'Thu', 'Fr' => 'Fri', 'Sa' => 'Sat', 'Su' => 'Sun' );
		$text  = implode( ', ', array_map( function ( $d ) use ( $names ) { return $names[ $d ]; }, $days ) ) . ', ' . gmdate( 'g:i a', strtotime( $open ) ) . ' to ' . gmdate( 'g:i a', strtotime( $close ) );
	}
	$set['hoursText'] = '' === $text ? null : $text;
	$geo = at_post( 'geo' );
	$msg = '';
	if ( preg_match( '/!3d(-?\d+\.\d+)!4d(-?\d+\.\d+)/', $geo, $g ) || preg_match( '/(-?\d{1,2}\.\d{3,})\s*,\s*(-?\d{1,3}\.\d{3,})/', rawurldecode( $geo ), $g ) ) { // exact pin first, then @lat,lng or typed numbers
		$set['geo'] = array( (float) $g[1], (float) $g[2] );
	} elseif ( '' === $geo ) {
		$set['geo'] = null;
	} else {
		$msg = ' The map pin was not changed: that link has no position in it. In Google Maps, right-click the studio pin and click the numbers to copy them, then paste them here.';
	}
	$set['googleReviews'] = esc_url_raw( at_post( 'googleReviews' ) ) ?: null;
	foreach ( array_keys( AT_FACT_FIELDS ) as $k ) {
		$set[ $k ] = '' === at_post( 'fact_' . $k ) ? null : at_post( 'fact_' . $k );
	}
	foreach ( array( 'instagram', 'facebook', 'x', 'youtube' ) as $k ) {
		$set[ 'social/' . $k ] = esc_url_raw( at_post( 'social_' . $k ) );
	}
	$edits = get_option( 'at_edits', array() );
	foreach ( $set as $path => $v ) {
		if ( at_path_get( AT_SITE_BASE, $path ) === $v ) {
			unset( $edits['AT_SITE'][ $path ] );
		} else {
			$edits['AT_SITE'][ $path ] = $v;
		}
	}
	update_option( 'at_edits', array_filter( $edits ) );
	return 'Business details saved.' . $msg;
}

/* ---------- Service photos (carousels) ---------- */

function at_admin_photos() {
	$slides = get_option( 'at_slides', array() );
	at_admin_open( 'Service photos', 'Extra photos for the photo carousel at the top of each service page. The page\'s main photo stays first; the photos you add here slide after it, followed automatically by the after photos of gallery cars for that service. Use your own work photos, landscape (wider than tall) looks best.' );
	at_form_open( 'slides' );
	$keys = array_merge( array_keys( AT_SERVICES ), array( 'nano' ) );
	foreach ( $keys as $k ) {
		$name = 'nano' === $k ? 'Nano Coating' : AT_SERVICES[ $k ]['name'];
		$ids  = array_filter( array_map( 'intval', (array) ( $slides[ $k ] ?? array() ) ), 'wp_attachment_is_image' );
		echo '<h2>' . esc_html( $name ) . ' <a class="page-title-action" href="' . esc_url( at_url( $k ) ) . '" target="_blank">View page</a></h2><div class="at-f">';
		foreach ( $ids as $id ) {
			echo '<label style="display:inline-block;margin:0 8px 8px 0;text-align:center;font-weight:400">' . wp_get_attachment_image( $id, array( 120, 90 ) ) . '<br><input type="checkbox" name="drop[' . esc_attr( $k ) . '][]" value="' . (int) $id . '"> remove</label>'; // phpcs:ignore
		}
		echo '<p>';
		at_pick( 'add_' . $k, 'Add photos', 'image', true );
		echo '</p></div>';
	}
	submit_button( 'Save photos' );
	echo '</form></div>';
}

function at_save_slides() {
	$slides = get_option( 'at_slides', array() );
	foreach ( array_merge( array_keys( AT_SERVICES ), array( 'nano' ) ) as $k ) {
		$drop = array_map( 'intval', (array) ( $_POST['drop'][ $k ] ?? array() ) ); // phpcs:ignore
		$add  = array_map( 'absint', explode( ',', (string) ( $_POST[ 'add_' . $k ] ?? '' ) ) ); // phpcs:ignore
		$ids  = array_values( array_unique( array_filter( array_merge( (array) ( $slides[ $k ] ?? array() ), $add ), function ( $id ) use ( $drop ) { return $id && ! in_array( (int) $id, $drop, true ) && wp_attachment_is_image( $id ); } ) ) );
		if ( $ids ) {
			$slides[ $k ] = array_map( 'intval', $ids );
		} else {
			unset( $slides[ $k ] );
		}
	}
	update_option( 'at_slides', $slides );
	return 'Photos saved. The service pages show them now.';
}

/* ---------- All other page text (at_e / at_a / at_t in the templates) ---------- */

/** Every wrapped text in the theme templates, grouped by page: array( group => array( md5 => default ) ). */
function at_copy_strings() {
	$dir    = get_template_directory();
	$names  = array( 'header' => 'Header and menu', 'footer' => 'Footer', 'home' => 'Home page', 'about' => 'About page', 'contact' => 'Contact page', 'services' => 'Services page', 'service' => 'Every service page', 'nano' => 'Nano Coating page', 'gallery' => 'Gallery', 'project' => 'Gallery car pages', 'testimonials' => 'Videos and reviews page', 'privacy' => 'Privacy policy', 'terms' => 'Terms and conditions', '404' => 'Page not found', 'index' => 'Blog list', 'functions' => 'Buttons and bands used on many pages' );
	$files  = array_merge( array( "$dir/header.php", "$dir/footer.php", "$dir/functions.php", "$dir/404.php", "$dir/index.php" ), glob( "$dir/templates/*.php" ), glob( "$dir/parts/*.php" ) );
	$out    = array();
	$seen   = array();
	foreach ( $files as $f ) {
		$base  = basename( $f, '.php' );
		$group = $names[ $base ] ?? ( false !== strpos( $f, '/parts/' ) ? 'Shared sections' : ucfirst( $base ) );
		preg_match_all( "/at_[eat]\\(\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*\\)/", (string) file_get_contents( $f ), $m );
		foreach ( $m[1] as $raw ) {
			$s = str_replace( array( "\\'", '\\\\' ), array( "'", '\\' ), $raw );
			$h = md5( $s );
			if ( ! isset( $seen[ $h ] ) ) {
				$seen[ $h ]          = true;
				$out[ $group ][ $h ] = $s;
			}
		}
	}
	return $out;
}

function at_admin_copy() {
	$all   = at_copy_strings();
	$edits = (array) ( get_option( 'at_edits', array() )['AT_COPY'] ?? array() );
	$group = isset( $all[ wp_unslash( $_GET['grp'] ?? '' ) ] ) ? wp_unslash( $_GET['grp'] ) : array_key_first( $all ); // phpcs:ignore
	echo '<p class="at-help">Headings, paragraphs, buttons and labels written into the page layouts. A text used in several places (such as "Get free quote") changes everywhere. You can use &lt;em&gt; for the red italic words and &lt;strong&gt; for bold.</p><p>';
	foreach ( array_keys( $all ) as $g ) {
		echo '<a class="button' . ( $g === $group ? ' button-primary' : '' ) . '" style="margin:0 4px 4px 0" href="' . esc_url( admin_url( 'admin.php?page=autortist-text&tab=copy&grp=' . rawurlencode( $g ) ) ) . '">' . esc_html( $g ) . '</a>';
	}
	echo '</p>';
	at_form_open( 'copy' );
	echo '<h2>' . esc_html( $group ) . '</h2>';
	foreach ( $all[ $group ] as $h => $def ) {
		$val = $edits[ $h ] ?? $def;
		echo '<p class="at-f"><label>' . esc_html( wp_html_excerpt( wp_strip_all_tags( $def ), 70, '...' ) ) . ( isset( $edits[ $h ] ) ? ' <span class="at-chg">(changed)</span>' : '' ) . '</label><textarea name="copy[' . esc_attr( $h ) . ']" rows="' . ( strlen( $def ) > 110 ? 4 : 1 ) . '">' . esc_textarea( $val ) . '</textarea></p>';
	}
	submit_button( 'Save changes', 'primary', 'save', false );
	echo ' <button class="button" name="reset" value="1" onclick="return confirm(\'Bring back the original text for everything on this screen?\')">Restore original</button></form>';
}

function at_save_copy() {
	$defaults = array();
	foreach ( at_copy_strings() as $g ) {
		$defaults += $g;
	}
	$edits = get_option( 'at_edits', array() );
	foreach ( (array) wp_unslash( $_POST['copy'] ?? array() ) as $h => $v ) { // phpcs:ignore
		if ( ! isset( $defaults[ $h ] ) ) {
			continue;
		}
		$v = trim( wp_kses_post( (string) $v ) );
		if ( ! empty( $_POST['reset'] ) || '' === $v || $v === $defaults[ $h ] ) { // phpcs:ignore
			unset( $edits['AT_COPY'][ $h ] );
		} else {
			$edits['AT_COPY'][ $h ] = $v;
		}
	}
	update_option( 'at_edits', array_filter( $edits ) );
	return ! empty( $_POST['reset'] ) ? 'Original text restored.' : 'Saved. The website shows the new text now.'; // phpcs:ignore
}

/* ---------- Logo and video ---------- */

const AT_MEDIA_FIELDS = array(
	'logo_dark'   => array( 'Logo for light backgrounds (header and home page)', 'image', 'assets/img/logo-mark-ink.svg' ),
	'logo_light'  => array( 'Logo for dark backgrounds (opening door)', 'image', 'assets/img/logo-mark-cream.svg' ),
	'logo_footer' => array( 'Footer logo (with the tagline, on dark)', 'image', 'assets/img/logo-full-cream.webp' ),
	'hero_video'  => array( 'Home page video (MP4, 10 to 20 seconds, no sound needed, under about 4 MB)', 'video', 'assets/video/hero.mp4' ),
	'hero_poster' => array( 'Home page video still (shown while the video loads)', 'image', 'assets/video/hero.jpg' ),
);

function at_admin_media() {
	$m = get_option( 'at_media', array() );
	at_admin_open( 'Logo and video', 'Replace the logos and the home page video. Leave a box as it is to keep the current one. The browser-tab icon is the "Site Icon" under Appearance > Customize > Site Identity.' );
	at_form_open( 'media' );
	foreach ( AT_MEDIA_FIELDS as $k => $f ) {
		$id  = (int) ( $m[ $k ] ?? 0 );
		$url = $id ? wp_get_attachment_url( $id ) : get_theme_file_uri( $f[2] );
		echo '<div class="at-f"><label>' . esc_html( $f[0] ) . '</label>';
		echo 'video' === $f[1] ? '<video src="' . esc_url( $url ) . '" muted width="240" style="display:block;margin-bottom:6px"></video>' : '<img src="' . esc_url( $url ) . '" style="display:block;max-width:240px;max-height:90px;background:' . ( 'logo_dark' === $k ? '#F6EFE3' : '#111' ) . ';padding:8px;margin-bottom:6px" alt="">';
		at_pick( $k, $id ? 'Replace' : 'Upload or choose', $f[1] );
		if ( $id ) {
			echo ' <label style="display:inline;font-weight:400"><input type="checkbox" name="reset_' . esc_attr( $k ) . '" value="1"> go back to the original</label>';
		}
		echo '</div>';
	}
	submit_button( 'Save' );
	echo '</form></div>';
}

function at_save_media() {
	$m = get_option( 'at_media', array() );
	foreach ( AT_MEDIA_FIELDS as $k => $f ) {
		$id = absint( $_POST[ $k ] ?? 0 ); // phpcs:ignore
		if ( ! empty( $_POST[ 'reset_' . $k ] ) ) { // phpcs:ignore
			unset( $m[ $k ] );
		} elseif ( $id && 0 === strpos( (string) get_post_mime_type( $id ), $f[1] . '/' ) ) {
			$m[ $k ] = $id;
		}
	}
	update_option( 'at_media', $m );
	return 'Saved.';
}

/* ---------- Instagram reels ---------- */

function at_admin_reels() {
	at_admin_open( 'Instagram reels', 'Reels shown under "Our work on Instagram" on the home page and gallery. Paste the reel link. A cover picture is optional (an upright screenshot of the reel looks best); without one the card shows an Instagram play tile. Tapping a card opens the reel on Instagram.' );
	at_form_open( 'reel_add' );
	echo '<h2>Add a reel</h2><p class="at-f"><label for="at-r">Reel link</label><input type="url" id="at-r" name="url" required placeholder="https://www.instagram.com/reel/..."></p><p class="at-f"><label>Cover picture (optional)</label>';
	at_pick( 'cover', 'Upload or choose the cover', 'image' );
	echo '</p>';
	submit_button( 'Add reel' );
	echo '</form><div class="at-box"><h2>On the site now</h2>';
	$reels = (array) get_option( 'at_reels', array() );
	if ( ! $reels ) {
		echo '<p>None added yet.</p>';
	}
	foreach ( $reels as $i => $r ) {
		echo '<div style="display:inline-block;margin:0 10px 10px 0;text-align:center">' . ( $r[1] ? wp_get_attachment_image( (int) $r[1], array( 90, 160 ) ) : '<span class="dashicons dashicons-instagram" style="font-size:48px;width:48px;height:48px"></span>' ) . '<br><a href="' . esc_url( $r[0] ) . '" target="_blank">Open</a> ';
		at_form_open( 'reel_remove', '' );
		echo '<input type="hidden" name="i" value="' . (int) $i . '"><button class="button-link-delete">Remove</button></form></div>';
	}
	echo '</div></div>';
}

function at_save_reel_add() {
	$url   = esc_url_raw( trim( wp_unslash( $_POST['url'] ?? '' ) ) ); // phpcs:ignore
	$cover = absint( $_POST['cover'] ?? 0 ); // phpcs:ignore
	if ( ! preg_match( '#instagram\.com/(?:reel|p)/[A-Za-z0-9_-]+#', $url ) ) {
		return 'Please paste an Instagram reel or post link.';
	}
	if ( $cover && ! wp_attachment_is_image( $cover ) ) {
		$cover = 0; // not a picture: add the reel without a cover
	}
	$reels   = (array) get_option( 'at_reels', array() );
	array_unshift( $reels, array( $url, $cover ) ); // newest first
	update_option( 'at_reels', $reels );
	return 'Reel added.';
}

function at_save_reel_remove() {
	$reels = (array) get_option( 'at_reels', array() );
	unset( $reels[ absint( $_POST['i'] ?? -1 ) ] ); // phpcs:ignore
	update_option( 'at_reels', array_values( $reels ) );
	return 'Reel removed.';
}
