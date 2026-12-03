<?php
/** Brands we use (static row) and car brands we work on (scrolling strip). Logos: assets/img/brands/. */
$dir = get_theme_file_uri( 'assets/img/brands/' );
// real pixel size on every logo, so the row does not jump while logos load (CLS)
$wh  = function ( $f ) { $s = getimagesize( get_theme_file_path( "assets/img/brands/$f.webp" ) ); return $s ? ' ' . $s[3] : ''; };
?>
<section class="section brands" aria-labelledby="brands-h">
	<div class="wrap">
		<div class="section-head">
			<h2 id="brands-h"><?php at_e( 'Brands we use' ); ?></h2>
			<p><?php at_e( 'Tools, compounds and car care products from names detailers trust.' ); ?></p>
		</div>
		<ul class="logo-row">
			<?php foreach ( AT_BRANDS_USED as $f => $n ) : ?>
				<li><img src="<?php echo esc_url( $dir . $f . '.webp' ); ?>"<?php echo $wh( $f ); // phpcs:ignore ?> loading="lazy" decoding="async" alt="<?php echo esc_attr( $n ); ?>"></li>
			<?php endforeach; ?>
		</ul>
		<h2 class="brands-h2"><?php at_e( 'Car brands we work on' ); ?></h2>
	</div>
	<div class="logo-tape" aria-label="<?php at_a( 'Car brands we work on' ); ?>">
		<?php foreach ( array( false, true ) as $dup ) : ?>
			<ul<?php echo $dup ? ' aria-hidden="true"' : ''; ?>>
				<?php foreach ( AT_CAR_MAKES as $f => $n ) : ?>
					<li><img src="<?php echo esc_url( $dir . $f . '.webp' ); ?>"<?php echo $wh( $f ); // phpcs:ignore ?> loading="lazy" decoding="async" alt="<?php echo esc_attr( $n ); ?>"></li>
				<?php endforeach; ?>
			</ul>
		<?php endforeach; ?>
	</div>
</section>
