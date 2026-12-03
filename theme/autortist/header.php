<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( is_front_page() ) : ?><div id="intro" aria-hidden="true"><div class="intro-door"><?php list( $lu, $lw, $lh ) = at_media( 'logo_light', 'assets/img/logo-mark-cream.svg', 1163, 490 ); ?><img class="skip-lazy" data-no-lazy="1" src="<?php echo esc_url( $lu ); ?>" width="<?php echo (int) $lw; ?>" height="<?php echo (int) $lh; ?>" alt="Autortist (Auto-R-tist) logo" fetchpriority="high" decoding="sync"></div></div><?php endif; ?>
<a class="skip" href="#main"><?php at_e( 'Skip to content' ); ?></a>
<header class="site-header">
	<div class="wrap header-inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php list( $lu, $lw, $lh ) = at_media( 'logo_dark', 'assets/img/logo-mark-ink.svg', 1163, 490 ); ?><img class="brand-mark skip-lazy" data-no-lazy="1" decoding="sync" src="<?php echo esc_url( $lu ); ?>" width="<?php echo (int) $lw; ?>" height="<?php echo (int) $lh; ?>" alt="<?php at_a( 'Autortist (Auto-R-tist) home' ); ?>">
		</a>
		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span class="bars" aria-hidden="true"></span><span class="sr">Menu</span></button>
		<nav id="site-nav" class="site-nav" aria-label="<?php at_a( 'Main' ); ?>">
			<ul>
				<?php
				$here  = at_page_key() ? at_page_key() : ( at_is_project() ? 'gallery' : false );
				$items = array(
					'home'     => at_t( 'Home' ),
					'services' => at_t( 'Our Services' ),
					'about'    => at_t( 'About Us' ),
					'gallery'  => at_t( 'Gallery' ),
					'testimonials' => at_t( 'Videos & Reviews' ),
					'contact'  => at_t( 'Contact Us' ),
				);
				$items = array_filter( $items, function ( $k ) { return AT_PAGES[ $k ]; }, ARRAY_FILTER_USE_KEY ); // testimonials hidden until its ID is set
				foreach ( $items as $k => $label ) {
					$cur = ( $here === $k || ( 'services' === $k && ( isset( AT_SERVICES[ $here ] ) || 'nano' === $here ) ) ) ? ' aria-current="page"' : '';
					echo '<li' . ( 'services' === $k ? ' class="has-sub"' : '' ) . '><a href="' . esc_url( at_url( $k ) ) . '"' . $cur . '>' . esc_html( $label ) . '</a>'; // phpcs:ignore
					if ( 'services' === $k ) {
						echo '<ul class="sub">';
						$nano = array( 'ceramic', 'graphene' ); // grouped under Nano Coating (client request 2026-11-09)
						$li   = function ( $sk, $name ) use ( $here ) { return '<li><a href="' . esc_url( at_url( $sk ) ) . '"' . ( $here === $sk ? ' aria-current="page"' : '' ) . '>' . esc_html( $name ) . '</a>'; };
						foreach ( AT_SERVICES as $sk => $s ) {
							if ( 'ceramic' === $sk ) {
								echo $li( 'nano', at_t( 'Nano Coating' ) ) . '<ul class="sub2">'; // phpcs:ignore
								foreach ( $nano as $nk ) {
									echo $li( $nk, AT_SERVICES[ $nk ]['name'] ) . '</li>'; // phpcs:ignore
								}
								echo '</ul></li>';
							} elseif ( ! in_array( $sk, $nano, true ) ) {
								echo $li( $sk, $s['name'] ) . '</li>'; // phpcs:ignore
							}
						}
						echo '</ul>';
					}
					echo '</li>';
				}
				?>
			</ul>
			<a class="btn btn-primary btn-sm" href="<?php echo esc_url( at_url( 'contact', 'quote' ) ); ?>"><?php at_e( 'Get free quote' ); ?></a>
		</nav>
	</div>
</header>
<main id="main">
