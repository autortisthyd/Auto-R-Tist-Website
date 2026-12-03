<?php
/**
 * Drag-to-compare illustration (CSS drawing, no photos). Clearly captioned as
 * an illustration so it is never mistaken for our own before/after work.
 * The range input drives --pos (assets/site.js); keyboard arrows work too.
 */
$labels = array(
	'ppf'        => array( at_t( 'Without PPF' ), at_t( 'With PPF' ), at_t( 'stone chips and scratches on bare paint vs paint under film' ) ),
	'ceramic'    => array( at_t( 'Uncoated' ), at_t( 'Ceramic coated' ), at_t( 'water sheeting on dull paint vs beading on coated paint' ) ),
	'detailing'  => array( at_t( 'Before' ), at_t( 'After detailing' ), at_t( 'tired, swirled paint vs detailed paint' ) ),
);
list( $before, $after, $what ) = $labels[ $args['type'] ];
?>
<figure class="demo demo-<?php echo esc_attr( $args['type'] ); ?>">
	<div class="demo-stage" style="--pos: 50%">
		<div class="demo-layer demo-before" aria-hidden="true"><span class="demo-tag"><?php echo esc_html( $before ); ?></span></div>
		<div class="demo-layer demo-after" aria-hidden="true"><span class="demo-tag right"><?php echo esc_html( $after ); ?></span></div>
		<span class="demo-handle" aria-hidden="true"></span>
		<input class="demo-range" type="range" min="0" max="100" value="50" aria-label="<?php echo esc_attr( "Compare $before and $after" ); ?>">
	</div>
	<figcaption>Illustration: drag to compare <?php echo esc_html( $what ); ?>.</figcaption>
</figure>
