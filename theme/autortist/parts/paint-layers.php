<?php
/**
 * Home "What sits on your paint": the paint layers as a static stack of panes.
 */
$layers = array(
	array( 'ppf', at_t( 'PPF' ), at_t( 'Takes stone chips and scratches' ), 'ppf' ),
	array( 'cer', at_t( 'Ceramic or graphene coating' ), at_t( 'Gloss, repels water and dirt' ), 'ceramic' ),
	array( 'clear', at_t( 'Clear coat' ), at_t( 'Factory top layer, polished during exterior detailing' ), 'detailing' ),
	array( 'base', at_t( 'Base coat' ), at_t( 'Your car\'s colour' ), '' ),
	array( 'primer', at_t( 'Primer' ), at_t( 'Grip for the paint' ), '' ),
	array( 'metal', at_t( 'Body panel' ), at_t( 'Steel or aluminium' ), '' ),
);
?>
<section class="section paint-layers" aria-labelledby="layers-h">
	<div class="wrap pl-grid">
		<div>
			<h2 id="layers-h"><?php at_e( 'What sits on your paint' ); ?></h2>
			<p><?php at_e( 'Car paint is a stack of thin layers. PPF and a ceramic or graphene coating add two more on top, and paint correction during detailing works on the clear coat. Each one has a different job.' ); ?></p>
		</div>
		<ol class="pl-stack" aria-label="<?php at_a( 'Layers on a protected panel, outside to inside' ); ?>">
			<?php foreach ( $layers as $l ) : ?>
				<li class="pl-<?php echo esc_attr( $l[0] ); ?>">
					<span class="pane" aria-hidden="true"></span>
					<span class="pl-label">
						<?php if ( $l[3] ) : ?>
							<a href="<?php echo esc_url( at_url( $l[3] ) ); ?>"><?php echo esc_html( $l[1] ); ?></a>
						<?php else : ?>
							<strong><?php echo esc_html( $l[1] ); ?></strong>
						<?php endif; ?>
						<small><?php echo esc_html( $l[2] ); ?></small>
					</span>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
