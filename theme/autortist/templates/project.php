<?php
/*
 * One car case study (a child page of the Gallery page, see templates/gallery.php).
 * Before and after photos side by side on top (at_before_image(); otherwise the featured image), the story and photos from the block editor below,
 * then the previous/next case studies. Linked photos open in the lightbox.
 */
the_post();
$siblings = get_posts(
	array(
		'post_type'   => 'page',
		'post_parent' => AT_PAGES['gallery'],
		'post_status' => at_project_status(),
		'numberposts' => -1,
		'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'fields'      => 'ids',
	)
);
$pos  = array_search( get_the_ID(), $siblings, true );
$prev = false !== $pos && $pos > 0 ? $siblings[ $pos - 1 ] : 0;
$next = false !== $pos && isset( $siblings[ $pos + 1 ] ) ? $siblings[ $pos + 1 ] : 0;
get_header();
at_breadcrumbs();
?>
<section class="page-hero">
	<div class="wrap narrow">
		<h1><?php the_title(); ?></h1>
		<?php if ( has_excerpt() ) : ?>
			<p class="answer"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>
	</div>
	<?php $before = at_before_image( get_the_ID() ); ?>
	<?php if ( $before && has_post_thumbnail() ) : ?>
		<div class="wrap ba-pair">
			<figure><?php echo wp_get_attachment_image( $before, 'large', false, array( 'loading' => 'eager', 'alt' => 'Before: ' . get_the_title() ) ); // phpcs:ignore ?><figcaption><span class="ba-tag">Before</span></figcaption></figure>
			<figure><?php echo get_the_post_thumbnail( null, 'large', array( 'loading' => 'eager', 'alt' => 'After: ' . get_the_title() ) ); // phpcs:ignore ?><figcaption><span class="ba-tag ba-after">After</span></figcaption></figure>
		</div>
	<?php elseif ( has_post_thumbnail() ) : ?>
		<div class="wrap page-hero-img"><?php at_hero_image( get_the_ID(), 'case-hero' ); ?></div>
	<?php endif; ?>
</section>

<article class="section prose case-body">
	<div class="wrap narrow">
<?php
$at_body = apply_filters( 'the_content', get_the_content() );
$at_tid  = (int) get_post_thumbnail_id();
if ( $at_tid ) { // the featured photo already shows above: drop its first repeat in the text
	$at_body = preg_replace( '#<figure[^>]*>(?:(?!</figure>).)*?wp-image-' . $at_tid . '\b(?:(?!</figure>).)*</figure>#s', '', $at_body, 1, $at_n );
	if ( ! $at_n ) {
		$at_body = preg_replace( '#<figure[^>]*wp-block-post-featured-image[^>]*>.*?</figure>#s', '', $at_body, 1, $at_n );
	}
	if ( ! $at_n ) {
		$at_body = preg_replace( '#<p>\s*(?:<a[^>]*>)?\s*<img[^>]*wp-image-' . $at_tid . '\b[^>]*>\s*(?:</a>)?\s*</p>#s', '', $at_body, 1 );
	}
}
echo $at_body; // phpcs:ignore WordPress.Security.EscapeOutput
?>
</div>
</article>

<?php if ( $prev || $next ) : ?>
	<nav class="wrap case-nav" aria-label="<?php at_a( 'More case studies' ); ?>">
		<?php if ( $prev ) : ?>
			<a class="case-prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>"><span>Previous car</span><?php echo esc_html( get_the_title( $prev ) ); ?></a>
		<?php endif; ?>
		<?php if ( $next ) : ?>
			<a class="case-next" href="<?php echo esc_url( get_permalink( $next ) ); ?>"><span>Next car</span><?php echo esc_html( get_the_title( $next ) ); ?></a>
		<?php endif; ?>
	</nav>
<?php endif; ?>
<p class="wrap case-back"><a class="more" href="<?php echo esc_url( at_url( 'gallery' ) ); ?>">All case studies <?php echo at_icon( 'arrow' ); // phpcs:ignore ?></a></p>

<dialog class="lightbox" aria-label="<?php at_a( 'Photo viewer' ); ?>">
	<img alt="<?php at_a( 'Enlarged photo' ); ?>">
	<p class="lb-cap"></p>
	<button type="button" class="lb-prev" aria-label="<?php at_a( 'Previous photo' ); ?>">&#8249;</button>
	<button type="button" class="lb-next" aria-label="<?php at_a( 'Next photo' ); ?>">&#8250;</button>
	<button type="button" class="lb-close" aria-label="<?php at_a( 'Close' ); ?>"><?php at_e( '&times;' ); ?></button>
</dialog>
<?php
at_cta_band( at_t( 'Want your car to look like this?' ) );
get_footer();
