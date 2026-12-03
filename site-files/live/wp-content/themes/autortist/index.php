<?php
// Blog list, categories, search and any other archive.
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php echo esc_html( is_home() ? 'Car care guides' : wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( is_home() ) : ?>
			<p class="answer"><?php at_e( 'Straight answers on PPF, ceramic coating and detailing from the Autortist (Auto-R-tist) studio in Hyderabad.' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<section class="section">
	<div class="wrap">
		<?php if ( have_posts() ) : ?>
			<ul class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<a href="<?php the_permalink(); ?>">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'large', array( 'class' => 'post-thumb', 'loading' => 'lazy', 'decoding' => 'async', 'alt' => get_the_title() ) ); ?>
							<?php endif; ?>
							<div class="post-text">
								<h2><?php the_title(); ?></h2>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							</div>
						</a>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php the_posts_pagination( array( 'mid_size' => 1 ) ); ?>
		<?php else : ?>
			<p><?php at_e( 'Nothing here yet.' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
