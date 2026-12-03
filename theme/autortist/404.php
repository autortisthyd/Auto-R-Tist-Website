<?php
get_header();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php at_e( 'Page not found' ); ?></h1>
		<p class="answer"><?php at_e( 'This page has moved or no longer exists. We are working on it. Try one of these:' ); ?></p>
		<div class="btn-row">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php at_e( 'Home' ); ?></a>
			<a class="btn btn-secondary" href="<?php echo esc_url( at_url( 'services' ) ); ?>"><?php at_e( 'Our services' ); ?></a>
			<a class="btn btn-secondary" href="<?php echo esc_url( at_url( 'contact' ) ); ?>"><?php at_e( 'Contact us' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
