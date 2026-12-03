<?php $t = AT_COMPARE[ $args['table'] ?? 'ppf-ceramic' ]; ?>
<div class="table-scroll" tabindex="0" role="region" aria-labelledby="cmp-cap">
	<table class="compare">
		<caption id="cmp-cap"><?php echo esc_html( $t['caption'] ); ?> <span class="scroll-hint">Swipe to see more</span></caption>
		<thead>
			<tr>
				<?php foreach ( $t['head'] as $i => $h ) : ?>
					<th scope="col"><?php echo $i ? esc_html( $h ) : '<span class="sr">Feature</span>'; // phpcs:ignore ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody>
			<?php foreach ( $t['rows'] as $row ) : ?>
				<tr>
					<th scope="row"><?php echo esc_html( $row[0] ); ?></th>
					<?php
					foreach ( array( $row[1], $row[2] ) as $cell ) {
						echo is_array( $cell )
							? '<td class="' . esc_attr( $cell[0] ) . '">' . at_icon( 'yes' === $cell[0] ? 'check' : 'cross' ) . '<span>' . esc_html( $cell[1] ) . '</span></td>' // phpcs:ignore
							: '<td>' . esc_html( $cell ) . '</td>';
					}
					?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
