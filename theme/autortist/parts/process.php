<?php
/** "Our process": four steps with photos (AT_PROCESS). Each number sits in a hex nut. */
?>
<section class="section process" aria-labelledby="proc-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="proc-h"><?php at_e( 'Our <em>process</em>' ); ?></h2>
			<p><?php at_e( 'The same four steps for every car, whether it is PPF, sun film, a coating or a full detail.' ); ?></p>
		</div>
		<ol class="proc">
			<?php foreach ( AT_PROCESS as $i => $st ) : ?>
				<li class="reveal">
					<span class="proc-photo"><img src="<?php echo esc_url( get_theme_file_uri( "assets/img/process/{$st[0]}.webp" ) ); ?>" width="670" height="530" loading="lazy" decoding="async" alt="<?php echo esc_attr( $st[1] . ' step at Autortist car detailing studio' ); ?>"></span>
					<h3><span class="nut" aria-hidden="true"><?php echo (int) $i + 1; ?></span><?php echo esc_html( $st[1] ); ?></h3>
					<p><?php echo esc_html( $st[2] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
