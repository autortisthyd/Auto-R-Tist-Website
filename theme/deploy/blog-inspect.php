<?php
// Read-only: list published posts with slug, titles, Yoast fields, word count and brand-spelling counts.
foreach ( get_posts( array( 'numberposts' => -1, 'post_status' => 'publish' ) ) as $p ) {
	$c = $p->post_content;
	preg_match_all( '/AUTO-R-TIST|AutoRTist|Auto-R-Tist|Auto-R-tist|AutoRtist|Auto R Tist/', wp_strip_all_tags( $c ) . ' ' . $p->post_title, $m );
	printf(
		"%d | %s | %s\n   yoast: %s | kw: %s | words %d | brand %d | links home %d\n",
		$p->ID,
		$p->post_name,
		$p->post_title,
		get_post_meta( $p->ID, '_yoast_wpseo_title', true ),
		get_post_meta( $p->ID, '_yoast_wpseo_focuskw', true ),
		str_word_count( wp_strip_all_tags( $c ) ),
		count( $m[0] ),
		substr_count( $c, 'href="https://auto-r-tist.com/"' )
	);
}
